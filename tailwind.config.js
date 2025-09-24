import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'brand-navy': '#0D2447',
                'brand-gold': '#D4AF37',
                'brand-light-gray': '#F7F7F7',
                'brand-green-light': '#ECFDF5', // A very light, almost white green
                'brand-green': '#10B981',       // A vibrant, professional green
            }
        },
    },

    plugins: [forms],
};