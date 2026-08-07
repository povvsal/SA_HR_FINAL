import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5f0',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                },
                sidebar: {
                    50: '#f8fafc',
                    100: '#f1f5f9',
                    200: '#e2e8f0',
                    300: '#cbd5e1',
                    400: '#94a3b8',
                    500: '#64748b',
                    600: '#475569',
                    700: '#334155',
                    800: '#1e293b',
                    900: '#0f172a',
                },
                success: {
                    100: '#dcfce7',
                    200: '#bbf7d0',
                    300: '#86efac',
                    400: '#4ade80',
                    500: '#22c55e',
                    600: '#16a34a',
                    700: '#15803d',
                    800: '#166534',
                    900: '#14532d',
                },
                danger: {
                    100: '#fee2e2',
                    200: '#fecaca',
                    300: '#fca5a5',
                    400: '#f87171',
                    500: '#ef4444',
                    600: '#dc2626',
                    700: '#b91c1c',
                    800: '#991b1b',
                    900: '#7f1d1d',
                },
                warning: {
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [
        function ({ addComponents }) {
            addComponents({
                '.card': {
                    '@apply bg-white rounded-xl shadow-sm border border-gray-200': {},
                },
                '.btn': {
                    '@apply inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2': {},
                },
                '.btn-primary': {
                    '@apply btn bg-primary-600 text-white hover:bg-primary-700 focus:ring-primary-500': {},
                },
                '.btn-secondary': {
                    '@apply btn bg-gray-100 text-gray-700 hover:bg-gray-200 focus:ring-gray-500': {},
                },
                '.btn-danger': {
                    '@apply btn bg-danger-600 text-white hover:bg-danger-700 focus:ring-danger-500': {},
                },
                '.btn-sm': {
                    '@apply px-3 py-1.5 text-xs': {},
                },
                '.status-badge': {
                    '@apply inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium': {},
                },
                '.status-active': {
                    '@apply status-badge bg-success-100 text-success-800': {},
                },
                '.status-inactive': {
                    '@apply status-badge bg-warning-100 text-warning-800': {},
                },
                '.status-terminated': {
                    '@apply status-badge bg-danger-100 text-danger-800': {},
                },
                '.avatar': {
                    '@apply inline-flex h-10 w-10 items-center justify-center rounded-full': {},
                },
                '.avatar-sm': {
                    '@apply inline-flex h-8 w-8 items-center justify-center rounded-full text-sm': {},
                },
                '.avatar-lg': {
                    '@apply inline-flex h-12 w-12 items-center justify-center rounded-full text-lg font-semibold': {},
                },
                '.form-input': {
                    '@apply block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder-gray-400 focus:border-primary-500 focus:ring-primary-500': {},
                },
                '.form-label': {
                    '@apply block text-sm font-medium text-gray-700': {},
                },
                '.form-error': {
                    '@apply mt-1 text-xs text-danger-600': {},
                },
                '.table': {
                    '@apply w-full border-collapse text-sm': {},
                },
                '.table-th': {
                    '@apply bg-gray-50 px-4 py-3 text-left font-medium text-gray-700': {},
                },
                '.table-td': {
                    '@apply border-t border-gray-200 px-4 py-3': {},
                },
            });
        },
    ],
};
