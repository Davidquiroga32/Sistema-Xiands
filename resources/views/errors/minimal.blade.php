<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — XIANDS</title>
    {{-- Estilos en línea: esta página debe verse aunque el resto de la aplicación falle. --}}
    <style>
        body { margin: 0; min-height: 100vh; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1.5rem; padding: 1.5rem; box-sizing: border-box; background: #0f1e29; color: #e6eef3; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; text-align: center; line-height: 1.5; }
        img { width: 180px; height: auto; }
        h1 { font-size: 1.6rem; margin: 0 0 .4rem; }
        p { margin: 0 auto; max-width: 26rem; color: #b4c4cf; }
        a { display: inline-flex; align-items: center; min-height: 48px; padding: 0 1.4rem; border-radius: 10px; background: #7cbfe0; color: #08202d; font-weight: 600; text-decoration: none; }
        small { color: #9db1bf; }
    </style>
</head>
<body>
    <img src="/images/logo.png" alt="XIANDS">
    <main>
        <h1>@yield('title')</h1>
        <p>@yield('message')</p>
    </main>
    <a href="/">Ir al inicio</a>
    <small>Código @yield('code')</small>
</body>
</html>
