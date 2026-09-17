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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                bangers: ['Bangers', 'cursive'],
            },
            colors: {
                hulk: {
                    400: '#34d399',
                    500: '#10b981',
                    600: '#059669',
                    700: '#047857',
                    900: '#064e3b',
                },
                comic: {
                    purple: '#5b21b6', // Violeta clásico de los pantalones de Hulk
                    dark: '#111827',
                }
            },
            boxShadow: {
                'comic': '4px 4px 0px 0px rgba(17, 24, 39, 1)',
                'comic-dark': '4px 4px 0px 0px rgba(167, 139, 250, 1)', // Sombra violeta para dark mode
                'comic-hover': '6px 6px 0px 0px rgba(17, 24, 39, 1)',
                'comic-hover-dark': '6px 6px 0px 0px rgba(167, 139, 250, 1)',
            },
            borderWidth: {
                '3': '3px',
                '4': '4px',
            }
        },
    },

    plugins: [forms],
};
