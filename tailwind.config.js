import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: ['./resources/views/**/*.blade.php'],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                headings: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            // Los colores de los temas viven en resources/css/app.css como variables.
            colors: {
                muted: 'var(--text-2)',
                faint: 'var(--text-3)',
                ok: 'var(--ok)',
                danger: 'var(--danger)',
                primary: 'var(--primary)',
                line: 'var(--line)',
            },
        },
    },

    plugins: [forms],
};
