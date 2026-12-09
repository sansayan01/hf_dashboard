import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './resources/**/*.tsx',
        './resources/**/*.ts',
    ],
    darkMode: 'class',
    theme: {
        extend: {
            colors: {
                primary: '#1C2434',
                secondary: '#313D4A',
                accent: '#4F46E5',
                success: '#10B981',
                danger: '#FB4848',
                warning: '#F2994A',
                body: '#F5EEDC',
                bodydark: '#8A99AF',
                darkbg: '#0F172A',
                darkcard: '#1E293B',
                darkaccent: '#3C50E0',

                // ===== HF UI semantic tokens =====
                // Values live in resources/css/app.css as RGB triplets so
                // every component follows light/dark mode automatically.
                canvas: 'rgb(var(--hf-canvas) / <alpha-value>)',
                surface: 'rgb(var(--hf-surface) / <alpha-value>)',
                'surface-2': 'rgb(var(--hf-surface-2) / <alpha-value>)',
                line: 'rgb(var(--hf-line) / <alpha-value>)',
                ink: 'rgb(var(--hf-ink) / <alpha-value>)',
                muted: 'rgb(var(--hf-muted) / <alpha-value>)',
                brand: 'rgb(var(--hf-brand) / <alpha-value>)',
                'brand-soft': 'rgb(var(--hf-brand-soft) / <alpha-value>)',
                gold: 'rgb(var(--hf-gold) / <alpha-value>)',
                ok: 'rgb(var(--hf-ok) / <alpha-value>)',
                'ok-soft': 'rgb(var(--hf-ok-soft) / <alpha-value>)',
                warn: 'rgb(var(--hf-warn) / <alpha-value>)',
                'warn-soft': 'rgb(var(--hf-warn-soft) / <alpha-value>)',
                bad: 'rgb(var(--hf-bad) / <alpha-value>)',
                'bad-soft': 'rgb(var(--hf-bad-soft) / <alpha-value>)',
                info: 'rgb(var(--hf-info) / <alpha-value>)',
                'info-soft': 'rgb(var(--hf-info-soft) / <alpha-value>)',

                // Shadcn mappings (using project colors)
                background: '#F5EEDC',
                foreground: '#1C2434',
                card: '#FFFFFF',
                'card-foreground': '#1C2434',
                popover: '#FFFFFF',
                'popover-foreground': '#1C2434',
                muted2: '#F1F5F9',
                'muted-foreground': '#8A99AF',
                border: '#E2E8F0',
                input: '#E2E8F0',
                ring: '#3C50E0',
            },
            fontFamily: {
                sans: ['Outfit', ...defaultTheme.fontFamily.sans],
                body: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Outfit', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                'hf-sm': '0 1px 2px 0 rgb(11 18 32 / 0.04), 0 1px 3px 0 rgb(11 18 32 / 0.05)',
                'hf-md': '0 2px 4px -1px rgb(11 18 32 / 0.06), 0 8px 16px -6px rgb(11 18 32 / 0.08)',
                'hf-lg': '0 4px 8px -2px rgb(11 18 32 / 0.06), 0 16px 32px -12px rgb(11 18 32 / 0.14)',
                'hf-xl': '0 8px 16px -4px rgb(11 18 32 / 0.08), 0 28px 56px -20px rgb(11 18 32 / 0.22)',
                'hf-glow': '0 10px 30px -8px rgb(79 70 229 / 0.45)',
            },
            borderRadius: {
                hf: '16px',
                hfLg: '20px',
            },
        },
    },
    plugins: [
        require("tailwindcss-animate"),
    ],
};
