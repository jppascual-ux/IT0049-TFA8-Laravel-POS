import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './config/activities.php',
    ],

    // Built dynamically from config/activities.php themes, so list them explicitly.
    safelist: ['hue-pages', 'hue-data', 'hue-form', 'hue-access', 'bg-pages', 'bg-data', 'bg-form', 'bg-access'],

    theme: {
        extend: {
            fontFamily: {
                sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', 'Inter', '"Segoe UI"', 'Roboto', '"Helvetica Neue"', 'Arial', 'sans-serif'],
                display: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Display"', 'Inter', '"Segoe UI"', 'Roboto', '"Helvetica Neue"', 'Arial', 'sans-serif'],
                mono: ['ui-monospace', '"SF Mono"', 'SFMono-Regular', 'Menlo', 'Consolas', 'monospace'],
            },
            colors: {
                paper: 'rgb(var(--paper) / <alpha-value>)',
                mist: 'rgb(var(--mist) / <alpha-value>)',
                card: 'rgb(var(--card) / <alpha-value>)',
                ink: 'rgb(var(--ink) / <alpha-value>)',
                graphite: 'rgb(var(--graphite) / <alpha-value>)',
                hair: 'rgb(var(--hair) / <alpha-value>)',
                action: 'rgb(var(--action) / <alpha-value>)',
                link: 'rgb(var(--link) / <alpha-value>)',
                danger: 'rgb(var(--danger) / <alpha-value>)',
                success: 'rgb(var(--success) / <alpha-value>)',
            },
            borderRadius: {
                '4xl': '28px',
            },
            letterSpacing: {
                apple: '-0.022em',
                tightest: '-0.035em',
            },
            transitionTimingFunction: {
                apple: 'cubic-bezier(.28,.11,.32,1)',
                spring: 'cubic-bezier(.34,1.56,.64,1)',
            },
        },
    },

    plugins: [forms],
};
