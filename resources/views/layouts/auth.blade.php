<!DOCTYPE html>
<html lang="es">
<head>
    <x-head-common title="Acceso" />
</head>
<body>
    <div class="auth">
        {{-- Las tres franjas de la X del logo, ampliadas hasta salirse de la pantalla --}}
        <svg class="auth-x" viewBox="0 0 458 328" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            <defs>
                <linearGradient id="franja-larga" x1="1" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#3f7c9b" />
                    <stop offset="0.45" stop-color="#1f4a61" />
                    <stop offset="1" stop-color="#142c3b" />
                </linearGradient>
                <linearGradient id="franja-corta" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#1c3f53" />
                    <stop offset="1" stop-color="#152f3f" />
                </linearGradient>
            </defs>
            <path class="auth-x-a" fill="url(#franja-corta)" d="M-60-60H73L219 87l-67 65z" />
            <path class="auth-x-c" fill="url(#franja-corta)" d="M305 178l210 210H387L239 242z" />
            <path class="auth-x-b" fill="url(#franja-larga)" d="M398-60h121L62 388H-61z" />
        </svg>

        <div class="auth-brand">
            <img src="/images/logo.png" alt="XIANDS" width="640" height="480">
            <p>Cada consignación, con su comprobante y su interés al día.</p>
        </div>

        <main class="auth-main">
            <div class="auth-box">
                @yield('content')
            </div>
        </main>
    </div>

    <div class="auth-theme"><x-theme-toggle /></div>

    @livewireScripts
</body>
</html>
