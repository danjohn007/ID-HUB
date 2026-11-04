@php
    $brand = config('wisp.brand.name', 'ID-Hub');
    $contact = config('wisp.brand.sales_email');
    $updated = '4 de noviembre de 2026';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aviso de privacidad · {{ $brand }}</title>
    <meta name="description" content="Aviso de privacidad de la plataforma {{ $brand }} y de la app {{ $brand }} Campo.">
    <meta name="theme-color" content="#071330">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-slate-50 text-slate-700 antialiased">

<header class="bg-navy-950">
    <div class="mx-auto flex h-16 max-w-3xl items-center justify-between px-4 sm:px-6">
        <a href="{{ url('/') }}" aria-label="{{ $brand }}"><x-brand.logo size="sm" /></a>
    </div>
</header>

<main class="mx-auto max-w-3xl px-4 py-10 sm:px-6 sm:py-14">
    <h1 class="text-3xl font-extrabold tracking-tight text-navy-900">Aviso de privacidad</h1>
    <p class="mt-2 text-sm text-slate-500">Última actualización: {{ $updated }}</p>

    <div class="mt-8 space-y-8 rounded-2xl bg-white p-6 leading-relaxed shadow-sm ring-1 ring-slate-200 sm:p-8
                [&_h2]:text-lg [&_h2]:font-bold [&_h2]:text-navy-900 [&_p]:mt-3 [&_ul]:mt-3 [&_ul]:list-disc [&_ul]:space-y-1.5 [&_ul]:pl-5">

        <section>
            <h2>1. Quiénes somos</h2>
            <p>{{ $brand }} es una plataforma de software de Impactos Digitales (México) para proveedores de internet
                inalámbrico (en adelante, “el proveedor”). Incluye el panel web y la app <strong>{{ $brand }} Campo</strong>,
                que usan los técnicos y cobradores del proveedor.</p>
            <p>Cada proveedor decide qué datos de sus clientes y empleados registra y para qué los usa. Por eso, el
                <strong>responsable</strong> de esos datos es el proveedor, e Impactos Digitales los trata como
                <strong>encargado</strong>, sólo para prestarle el servicio. Impactos Digitales es responsable de los datos de
                las personas que piden una demo o contratan {{ $brand }}.</p>
        </section>

        <section>
            <h2>2. Datos que tratamos</h2>
            <ul>
                <li><strong>Cuenta de usuario:</strong> nombre, correo o usuario, teléfono, rol y contraseña (se guarda cifrada).</li>
                <li><strong>Clientes del proveedor:</strong> nombre, teléfono, domicilio, ubicación del servicio, plan, pagos y adeudos, y los datos que el proveedor capture.</li>
                <li><strong>Trabajo en campo (app {{ $brand }} Campo):</strong>
                    <ul>
                        <li>Ubicación del teléfono (GPS), <strong>sólo</strong> en el momento en que el técnico o cobrador registra una llegada, una salida, una evidencia o un cobro. La app no rastrea la ubicación en segundo plano.</li>
                        <li>Fotografías que el usuario toma o elige como evidencia del servicio o del cobro.</li>
                        <li>Firmas de conformidad de los clientes.</li>
                        <li>Notas, materiales usados y estados de las órdenes de trabajo.</li>
                    </ul>
                </li>
                <li><strong>Notificaciones:</strong> un identificador del teléfono para enviar avisos (token de notificaciones) y su sistema operativo.</li>
                <li><strong>Datos técnicos:</strong> dirección IP y registros de acceso y de errores, para seguridad y soporte.</li>
            </ul>
            <p>No vendemos datos personales ni los usamos para publicidad.</p>
        </section>

        <section>
            <h2>3. Para qué los usamos</h2>
            <ul>
                <li>Prestar el servicio: administrar clientes, cobranza, órdenes de trabajo, inventario y la red del proveedor.</li>
                <li>Comprobar el trabajo en campo (dónde y cuándo se instaló, se reparó o se cobró).</li>
                <li>Enviar avisos a los usuarios y a los clientes del proveedor (notificaciones, correo, SMS o WhatsApp), según lo que configure el proveedor.</li>
                <li>Seguridad, prevención de fraude, respaldos y soporte técnico.</li>
            </ul>
        </section>

        <section>
            <h2>4. Con quién se comparten</h2>
            <p>Sólo con proveedores de servicios que necesitamos para operar, y únicamente con los datos indispensables:</p>
            <ul>
                <li>Hospedaje del servidor y respaldos.</li>
                <li>Google Firebase, para entregar notificaciones a los teléfonos.</li>
                <li>Servicios de mensajería (correo, SMS, WhatsApp de Meta) y pasarelas de pago que el proveedor active.</li>
                <li>OpenStreetMap, para mostrar mapas y convertir coordenadas en direcciones.</li>
            </ul>
            <p>También podemos entregar datos cuando lo exija una autoridad competente conforme a la ley.</p>
        </section>

        <section>
            <h2>5. Permisos de la app {{ $brand }} Campo</h2>
            <ul>
                <li><strong>Ubicación:</strong> para registrar llegadas, salidas, evidencias y cobros.</li>
                <li><strong>Cámara y fotos:</strong> para tomar o elegir fotografías de evidencia.</li>
                <li><strong>Notificaciones:</strong> para avisar de nuevas órdenes o cambios.</li>
            </ul>
            <p>Puedes negar o retirar estos permisos en la configuración del teléfono; algunas funciones dejarán de estar disponibles.</p>
        </section>

        <section>
            <h2>6. Cuánto tiempo los conservamos</h2>
            <p>Mientras el proveedor tenga contratado {{ $brand }} y durante el tiempo que exijan las obligaciones legales y fiscales.
                Al terminar el servicio, el proveedor puede pedir una copia y la eliminación de su información.</p>
        </section>

        <section>
            <h2>7. Tus derechos y cómo eliminar tu cuenta</h2>
            <p>Puedes pedir acceso, rectificación, cancelación u oposición al tratamiento de tus datos (derechos ARCO), y retirar tu consentimiento.</p>
            <ul>
                <li><strong>Si eres cliente, técnico o cobrador de un proveedor</strong>, tu cuenta la crea y la administra ese proveedor: pídele a él la eliminación o corrección de tus datos.</li>
                <li>También puedes escribirnos @if ($contact) a <a href="mailto:{{ $contact }}" class="font-semibold text-brand-600 hover:underline">{{ $contact }}</a> @endif con tu nombre, el proveedor al que perteneces y tu solicitud. Respondemos en un máximo de 20 días hábiles y, si la cuenta pertenece a un proveedor, coordinamos con él la eliminación.</li>
            </ul>
        </section>

        <section>
            <h2>8. Seguridad</h2>
            <p>La información viaja cifrada (HTTPS), las contraseñas se guardan cifradas, cada proveedor sólo ve su propia información y
                el acceso se limita según el rol de cada usuario.</p>
        </section>

        <section>
            <h2>9. Menores de edad</h2>
            <p>{{ $brand }} es una herramienta de trabajo y no está dirigida a menores de edad.</p>
        </section>

        <section>
            <h2>10. Cambios a este aviso</h2>
            <p>Publicaremos cualquier cambio en esta misma página, con su fecha de actualización.</p>
        </section>

        @if ($contact)
            <section>
                <h2>Contacto</h2>
                <p>Impactos Digitales · <a href="mailto:{{ $contact }}" class="font-semibold text-brand-600 hover:underline">{{ $contact }}</a></p>
            </section>
        @endif
    </div>
</main>

<footer class="pb-10 text-center text-xs text-slate-500">© {{ now()->year }} {{ $brand }}</footer>
</body>
</html>
