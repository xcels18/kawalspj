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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50:  '#f4f7fb',
                    100: '#e6ecf5',
                    200: '#c9d7e9',
                    300: '#9fb6d5',
                    400: '#6d8fbb',
                    500: '#496fa0',
                    600: '#375883',
                    700: '#2c4569',
                    800: '#243957',
                    900: '#1b2b42',
                    950: '#101a29',
                },
                slate: {
                    ...defaultTheme.colors?.slate,
                    850: '#1a2236',
                    925: '#0f1623',
                },
                gold: {
                    50:  '#fbf6e9',
                    100: '#f5e9c4',
                    400: '#dfb45f',
                    500: '#c6963b',
                    600: '#a4792a',
                },
                teal: {
                    400: '#2dd4bf',
                    500: '#14b8a6',
                    600: '#0d9488',
                },
            },
            boxShadow: {
                card: '0 1px 2px 0 rgba(16,26,41,0.04), 0 1px 3px 0 rgba(16,26,41,0.04)',
                'card-md': '0 6px 16px -4px rgba(16,26,41,0.08), 0 2px 6px -2px rgba(16,26,41,0.05)',
                'card-lg': '0 16px 32px -8px rgba(16,26,41,0.12), 0 6px 12px -4px rgba(16,26,41,0.06)',
            },
            borderRadius: {
                xl: '0.875rem',
                '2xl': '1.25rem',
                '3xl': '1.75rem',
            },
            letterSpacing: {
                tightest: '-0.03em',
            },
        },
    },

    plugins: [forms],
};
