import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],

    darkMode: 'class',

    safelist: [
        // Agent colors – generated dynamically in PHP/Blade
        { pattern: /border-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-500/ },
        { pattern: /border-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-500\/(20|30|40|60)/ },
        { pattern: /bg-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-400/ },
        { pattern: /bg-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-500/ },
        { pattern: /bg-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-500\/(10|20)/ },
        { pattern: /text-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-(300|400)/ },
        { pattern: /ring-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-500\/(20|30)/ },
        { pattern: /ring-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-(400|500)/ },
        { pattern: /from-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-500/ },
        { pattern: /shadow-(blue|emerald|amber|violet|rose|sky|teal|orange|zinc)-500\/(10|20)/ },
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            animation: {
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'fade-in': 'fadeIn 0.4s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
        },
    },

    plugins: [forms],
};
