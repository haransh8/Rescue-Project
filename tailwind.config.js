import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['DM Sans', 'Inter', ...defaultTheme.fontFamily.sans],
                display: ['Rajdhani', 'DM Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'rescue-red': '#C0392B',
                'dark-slate': '#2C3E50',
                'amber-accent': '#E67E22',
                'cool-bg': '#F4F6F8',
                'surface': '#FFFFFF',
                'border-cool': '#DDE3EA',
                'text-dark': '#1C2833',
                'text-muted': '#6B7C93',
            },
        },
    },

    plugins: [forms],
};
