import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/views/**/**/*.blade.php',
        './app/Livewire/**/*.php',
        './app/View/**/*.php',
    ],

    safelist: [
        // Animation classes — never purge these
        { pattern: /^pr-/ },
        { pattern: /^animate-/ },
        // Dynamic status badge classes used in PHP arrays
        'bg-emerald-500\/20', 'text-emerald-400', 'border-emerald-500\/30',
        'bg-amber-500\/20',   'text-amber-400',   'border-amber-500\/30',
        'bg-red-500\/20',     'text-red-400',     'border-red-500\/30',
        'bg-white\/10',       'text-white\/50',   'border-white\/10',
        'border-t-2',
        'lg:col-span-2',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans:    ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'pak-dark':    '#0a0a0c',
                'pak-surface': 'rgba(255, 255, 255, 0.03)',
                'pak-cyan':    '#00f2ff',
                'pak-purple':  '#7000ff',
            },
            backgroundImage: {
                'glass-gradient': 'linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0))',
            },
            animation: {
                'fade-up':   'fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) forwards',
                'fade-in':   'fadeIn 0.6s cubic-bezier(0.16,1,0.3,1) forwards',
                'float':     'float 6s ease-in-out infinite',
                'shimmer':   'shimmer 3s infinite',
                'spin-slow': 'spin 20s linear infinite',
                'shine':     'shine 0.8s ease forwards',
            },
            keyframes: {
                fadeUp: {
                    '0%':   { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeIn: {
                    '0%':   { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%':      { transform: 'translateY(-10px)' },
                },
                shimmer: {
                    '0%':   { backgroundPosition: '200% 0' },
                    '100%': { backgroundPosition: '-200% 0' },
                },
                shine: {
                    '0%':   { left: '-75%', opacity: '0.4' },
                    '100%': { left: '125%', opacity: '0' },
                },
            },
        },
    },

    plugins: [forms, typography],
};
