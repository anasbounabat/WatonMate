import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                display: ['Inter', 'sans-serif'],
                body: ['Inter', 'sans-serif'],
            },
            colors: {
                'brand-bg': '#F5F5F7',
                'brand-primary': '#0071e3', // Apple Blue
                'brand-secondary': '#86868b', // Apple Grey Text
                'brand-text': '#1d1d1f', // Apple Black
                'brand-success': '#34C759', // Apple Green
                'brand-danger': '#FF3B30', // Apple Red
            },
        },
    },

    plugins: [forms],
};
