import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                display: ['Oswald', ...defaultTheme.fontFamily.sans],
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['Space Mono', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                navy: {
                    DEFAULT: '#0b1929',
                    50: '#13243f',
                    100: '#1d3355',
                    200: '#2a4a7f',
                    dark: '#060d17',
                },
                kpop: {
                    blue: '#89CFF0',
                    pink: '#FF85A1',
                    red: '#CD2E3A',
                    'red-hot': '#FF2D55',
                },
            },
        },
    },
    plugins: [],
};
