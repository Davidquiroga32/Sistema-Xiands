<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <script>
        try {
            if (localStorage.getItem('xiands-theme') === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        } catch (e) {}
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'XIANDS') }} — Acceso</title>

    <x-pwa-meta />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@200;300;400;600;700;900&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        .logo-block {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 2.5rem;
            animation: fadeDown 0.8s ease both;
        }

        .logo-tagline {
            font-size: 0.65rem;
            letter-spacing: 0.3em;
            color: var(--silver-dark);
            text-transform: uppercase;
            font-weight: 300;
        }

        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card-animated {
            animation: fadeUp 0.8s 0.2s ease both;
        }

        .version-badge-animated {
            animation: fadeUp 0.8s 0.4s ease both;
        }

        .card-shimmer-line {
            position: absolute;
            top: 0; left: 10%; right: 10%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(200,200,200,0.3), transparent);
            border-radius: 1px;
        }

        @media (min-width: 480px) {
            .logo-block img { height: 84px; }
        }

        .auth-theme-toggle {
            position: fixed; top: calc(1rem + env(safe-area-inset-top, 0px)); right: 1rem;
            z-index: 20;
        }
    </style>
</head>
<body>
    <div class="ambient-bg"></div>
    <div class="grid-bg"></div>

    <div class="auth-theme-toggle">
        <x-theme-toggle />
    </div>

    <div class="relative z-10 min-h-screen flex flex-col items-center justify-center px-6 py-8">
        <div class="logo-block">
            <img src="/images/logo.png" alt="XIANDS" class="brand-logo" style="height:64px;width:auto;">
            <div class="logo-tagline">Sistema de Gesti&oacute;n</div>
        </div>

        <div class="w-full max-w-[400px] glass-card p-8 sm:p-10 relative mx-auto login-card-animated">
            <div class="card-shimmer-line"></div>
            @yield('content')
        </div>

        <div class="version-badge-animated mt-8 text-[0.6rem] text-[--border-lit] tracking-[0.2em] text-center">
            XIANDS v2.4 &nbsp;&middot;&nbsp; SISTEMA SEGURO
        </div>
    </div>

    @livewireScripts
</body>
</html>
