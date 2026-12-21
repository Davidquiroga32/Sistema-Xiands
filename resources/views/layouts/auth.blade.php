<!DOCTYPE html>
<html lang="es">
<head>
    <x-head-common title="Acceso" />
</head>
<body>
    <div class="auth">
        <div class="auth-brand">
            <img src="/images/logo.png" alt="XIANDS" width="640" height="480">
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
