import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import colors from 'tailwindcss/colors';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                ...colors,
                primary: colors.indigo,
                secondary: colors.gray,
                success: colors.green,
                danger: colors.red,
                warning: colors.yellow,
                'sail-green-100': '#D7F7C2',
                'sail-green-600': '#006908',
                'sail-gray-100': '#EBEEF1',
                'sail-gray-600': '#545969',
                'sail-blue-cyan': '#687385',
                'sail-yellow-100':'#FCEDB9',
                'sail-yellow-600':'#A82C00'
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
