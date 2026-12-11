<?php

namespace App\Services\MikroTik;

use App\Models\NetworkDevice;
use Illuminate\Support\Facades\Cache;

/**
 * Modo "push" para servidores que no pueden abrir conexiones salientes al MikroTik
 * (típico en hosting compartido / cPanel). El MikroTik ejecuta un script programado que:
 *  1) envía telemetría a  POST /mikrotik/push/{token}/report
 *  2) descarga comandos de GET  /mikrotik/push/{token}/commands  (script .rsc) y los importa.
 * Las escrituras se encolan como líneas de script; las lecturas devuelven la última telemetría.
 */
class PushTransport implements Transport
{
    public function __construct(protected NetworkDevice $device) {}

    public static function queueKey(int $deviceId): string
    {
        return "mikrotik:push:{$deviceId}:queue";
    }

    public static function reportKey(int $deviceId): string
    {
        return "mikrotik:push:{$deviceId}:report";
    }

    /** Mapeo de menú -> clave en el reporte enviado por el script. */
    protected const REPORT_PATHS = [
        '/system/resource' => 'resource',
        '/system/identity' => 'identity',
        '/interface' => 'interfaces',
        '/ppp/active' => 'ppp_active',
        '/ppp/secret' => 'ppp_secrets',
        '/ip/hotspot/active' => 'hotspot_active',
        '/ip/dhcp-server/lease' => 'dhcp_leases',
        '/ip/address' => 'addresses',
        '/interface/wireless/registration-table' => 'registrations',
        '/interface/wifi/registration-table' => 'wifi_registrations',
        '/interface/wifiwave2/registration-table' => 'wifiwave2_registrations',
        '/queue/simple' => 'queues',
    ];

    /** Destinos (IPs) que el agente debe pingear en su siguiente ejecución. */
    public static function targetsKey(int $deviceId): string
    {
        return "mikrotik:push:{$deviceId}:targets";
    }

    public function print(string $path, array $where = []): array
    {
        $report = Cache::get(static::reportKey($this->device->id), []);
        $key = self::REPORT_PATHS[$path] ?? null;
        $rows = $key ? ($report[$key] ?? []) : [];
        // El agente envía la identidad como texto plano ([/system identity get name]).
        if ($key === 'identity' && is_scalar($rows) && $rows !== '') {
            $rows = [['name' => (string) $rows]];
        }
        // Un "print as-value" vacío puede serializarse como "" y uno de un solo registro como objeto.
        if (! is_array($rows)) {
            $rows = [];
        } elseif ($rows && ! array_is_list($rows)) {
            $rows = [$rows];
        }
        $rows = array_filter($rows, 'is_array');

        return array_values(array_filter($rows, function ($row) use ($where) {
            foreach ($where as $k => $v) {
                if ((string) ($row[$k] ?? '') !== (string) (is_bool($v) ? ($v ? 'true' : 'false') : $v)) {
                    return false;
                }
            }

            return true;
        }));
    }

    public function add(string $path, array $attributes): void
    {
        $this->enqueue($this->menu($path).' add '.$this->attrs($attributes));
    }

    public function update(string $path, array $where, array $attributes): int
    {
        $this->enqueue($this->menu($path).' set '.$this->find($where).' '.$this->attrs($attributes));

        return -1;
    }

    public function delete(string $path, array $where): int
    {
        $this->enqueue($this->menu($path).' remove '.$this->find($where));

        return -1;
    }

    public function command(string $path, array $attributes = []): array
    {
        $this->enqueue($this->menu($path).' '.$this->attrs($attributes));

        return [];
    }

    public function close(): void {}

    /** Devuelve y vacía la cola de comandos pendientes como script RouterOS. */
    public static function pullScript(NetworkDevice $device): string
    {
        $lines = Cache::pull(static::queueKey($device->id), []);
        $script = "# ID-Hub ".now()->format('Y-m-d H:i:s')." - {$device->name}\n";
        // IPs que el agente pingea en su siguiente reporte (equipos y repetidores asignados a este MikroTik)
        $targets = array_values(array_filter((array) Cache::get(static::targetsKey($device->id), []), fn ($ip) => filter_var($ip, FILTER_VALIDATE_IP)));
        $script .= ':global idhubPingTargets {'.implode(';', array_map(fn ($ip) => '"'.$ip.'"', $targets))."}\n";
        foreach ($lines as $line) {
            $script .= ":do { {$line} } on-error={}\n";
        }

        return $script;
    }

    public static function pendingCount(NetworkDevice $device): int
    {
        return count(Cache::get(static::queueKey($device->id), []));
    }

    protected function enqueue(string $line): void
    {
        $key = static::queueKey($this->device->id);
        $queue = Cache::get($key, []);
        $queue[] = $line;
        Cache::forever($key, $queue);
    }

    protected function menu(string $path): string
    {
        $parts = explode('/', trim($path, '/'));

        return '/'.implode(' ', $parts);
    }

    protected function find(array $where): string
    {
        if (! $where) {
            return '[find]';
        }
        $cond = collect($where)->map(fn ($v, $k) => $k.'='.$this->quote($v))->implode(' and ');

        return "[find where {$cond}]";
    }

    protected function attrs(array $attributes): string
    {
        return collect($attributes)->map(fn ($v, $k) => $k.'='.$this->quote($v))->implode(' ');
    }

    protected function quote(mixed $v): string
    {
        if (is_bool($v)) {
            return $v ? 'yes' : 'no';
        }

        // Cada comando ocupa una sola línea del script: los saltos de línea se escapan y otros caracteres de control se quitan
        $s = str_replace(['\\', '"', '$', "\r", "\n", "\t"], ['\\\\', '\\"', '\\$', '\\r', '\\n', '\\t'], (string) $v);

        return '"'.preg_replace('/[\x00-\x1F\x7F]/', '', $s).'"';
    }
}
