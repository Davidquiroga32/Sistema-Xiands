<!DOCTYPE html>
<html lang="es">
<head>
    <x-head-common :title="html_entity_decode($__env->yieldContent('title'))" />
</head>
<body>
    <header class="topbar">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center min-h-[48px]" aria-label="Ir al inicio"><x-logo-lockup /></a>
        <div class="flex items-center">
            <x-theme-toggle />
            <a href="{{ route('profile.edit') }}" class="brand-icon-btn" aria-label="Mi cuenta" title="Mi cuenta"><x-icon name="user" /></a>
        </div>
    </header>

    <div class="shell">
        <x-sidebar />

        <main class="min-w-0">
            <div class="content @yield('content_class')">
                @yield('content')
            </div>
        </main>
    </div>

    <x-bottom-nav />
    <x-toast />

    @livewireScripts
</body>
</html>
