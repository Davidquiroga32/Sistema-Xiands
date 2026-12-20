

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

function applyThemeColor() {
    const isLight = document.documentElement.getAttribute('data-theme') === 'light';
    let meta = document.querySelector('meta[name="theme-color"]');
    if (!meta) {
        meta = document.createElement('meta');
        meta.name = 'theme-color';
        document.head.appendChild(meta);
    }
    meta.setAttribute('content', isLight ? '#ffffff' : '#080808');
}

window.toggleTheme = function () {
    const html = document.documentElement;
    const isLight = html.getAttribute('data-theme') === 'light';

    if (isLight) {
        html.removeAttribute('data-theme');
    } else {
        html.setAttribute('data-theme', 'light');
    }

    try {
        localStorage.setItem('xiands-theme', isLight ? 'dark' : 'light');
    } catch (e) {
        // Almacenamiento no disponible (modo privado, etc.) — el tema no persiste entre visitas.
    }

    applyThemeColor();
};

applyThemeColor();

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
