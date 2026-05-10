import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import preset from './vendor/filament/support/tailwind.config.preset';
import typography from '@tailwindcss/typography';


/** @type {import('tailwindcss').Config} */
export default {
    presets: [preset],

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './vendor/lunarphp/stripe-payments/resources/views/**/*.blade.php',
        './vendor/z3d0x/filament-fabricator/**/*.blade.php',
        './vendor/awcodes/filament-curator/resources/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // primary: {
                //     50: '#fde2e3',
                //     100: '#fac7ca',
                //     200: '#f49aa0',
                //     300: '#ee6d76',
                //     400: '#e8424d',
                //     500: '#cf2730',
                //     600: '#a01b23',
                //     700: '#701216',
                //     800: '#40090a',
                //     900: '#1f0405',
                // },
                neutral: '#373737',
            },
        },
    },

    plugins: [forms, typography],
};


