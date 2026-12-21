// Alpine lo carga Livewire (@livewireScripts); importarlo aquí lo iniciaría dos veces.

window.toggleTheme = function () {
    const html = document.documentElement;
    const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';

    html.setAttribute('data-theme', next);

    try {
        localStorage.setItem('xiands-theme', next);
    } catch (e) {
        // Almacenamiento no disponible (modo privado, etc.) — el tema no persiste entre visitas.
    }
};

// Evita envíos dobles: bloquea el botón mientras el servidor responde.
document.addEventListener('submit', (event) => {
    const form = event.target;

    if (event.defaultPrevented || form.method.toLowerCase() === 'get') {
        return;
    }

    if (form.dataset.sending) {
        event.preventDefault();
        return;
    }

    form.dataset.sending = '1';
    event.submitter?.setAttribute('aria-busy', 'true');
});

// Al volver con el botón "atrás" la página puede salir de la caché con el formulario bloqueado.
window.addEventListener('pageshow', () => {
    document.querySelectorAll('form[data-sending]').forEach((form) => {
        delete form.dataset.sending;
        form.querySelectorAll('[aria-busy]').forEach((el) => el.removeAttribute('aria-busy'));
    });
});

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
