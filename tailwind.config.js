import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.jsx',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            // OneUI-style dark theme: blue-grey surfaces (slate) and a royal blue accent (indigo).
            colors: {
                slate: {
                    200: '#dde3ee', 300: '#bdc8da', 400: '#93a1b8', 500: '#6c7a92',
                    600: '#4b5973', 700: '#39465c', 800: '#2b3749', 900: '#212b3a', 950: '#1a212e',
                },
                indigo: {
                    300: '#93b0f2', 400: '#6a92ee', 500: '#4a78e0', 600: '#3763cc',
                    700: '#2b50a8', 800: '#25437f', 900: '#1f345f', 950: '#182644',
                },
            },
        },
    },

    plugins: [forms],
};
