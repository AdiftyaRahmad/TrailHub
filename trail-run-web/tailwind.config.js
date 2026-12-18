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
            colors: {
                // ── Stitch Design System: "Modern Alpine Professional" ──
                'primary':                '#003325',
                'on-primary':             '#ffffff',
                'primary-container':      '#164a3a',
                'on-primary-container':   '#85b9a4',
                'primary-fixed':          '#b9eed7',
                'primary-fixed-dim':      '#9dd1bc',
                'on-primary-fixed':       '#002117',
                'on-primary-fixed-variant':'#1c4f3f',
                'inverse-primary':        '#9dd1bc',

                'secondary':              '#56615d',
                'on-secondary':           '#ffffff',
                'secondary-container':    '#dae5e0',
                'on-secondary-container': '#5c6763',
                'secondary-fixed':        '#dae5e0',
                'secondary-fixed-dim':    '#bec9c4',
                'on-secondary-fixed':     '#141d1b',
                'on-secondary-fixed-variant':'#3f4946',

                'tertiary':               '#4b1f00',
                'on-tertiary':            '#ffffff',
                'tertiary-container':     '#6d3000',
                'on-tertiary-container':  '#ff924a',
                'tertiary-fixed':         '#ffdbc8',
                'tertiary-fixed-dim':     '#ffb68b',
                'on-tertiary-fixed':      '#321200',
                'on-tertiary-fixed-variant':'#753400',

                'error':                  '#ba1a1a',
                'on-error':               '#ffffff',
                'error-container':        '#ffdad6',
                'on-error-container':     '#93000a',

                'surface':                '#f9f9ff',
                'surface-dim':            '#d3daea',
                'surface-bright':         '#f9f9ff',
                'surface-container-lowest':'#ffffff',
                'surface-container-low':  '#f0f3ff',
                'surface-container':      '#e7eefe',
                'surface-container-high': '#e2e8f8',
                'surface-container-highest':'#dce2f3',
                'surface-variant':        '#dce2f3',
                'surface-tint':           '#366756',

                'on-surface':             '#151c27',
                'on-surface-variant':     '#404944',
                'on-background':          '#151c27',
                'background':             '#f9f9ff',

                'outline':                '#707974',
                'outline-variant':        '#c0c9c3',

                'inverse-surface':        '#2a313d',
                'inverse-on-surface':     '#ebf1ff',

                // Functional accents
                'accent-orange':          '#F47B20',
                'accent-orange-light':    '#ff924a',
                'badge-green':            '#E5F0EB',
            },

            fontFamily: {
                'sans':           ['Inter', ...defaultTheme.fontFamily.sans],
                'display-lg':     ['Inter'],
                'headline-lg':    ['Inter'],
                'headline-lg-mobile': ['Inter'],
                'headline-md':    ['Inter'],
                'body-lg':        ['Inter'],
                'body-md':        ['Inter'],
                'label-md':       ['Inter'],
                'label-sm':       ['Inter'],
            },

            fontSize: {
                'display-lg': ['48px', { lineHeight: '56px', letterSpacing: '-0.02em', fontWeight: '700' }],
                'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.01em', fontWeight: '700' }],
                'headline-lg-mobile': ['28px', { lineHeight: '36px', fontWeight: '700' }],
                'headline-md': ['24px', { lineHeight: '32px', fontWeight: '600' }],
                'body-lg': ['18px', { lineHeight: '28px', fontWeight: '400' }],
                'body-md': ['16px', { lineHeight: '24px', fontWeight: '400' }],
                'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0.05em', fontWeight: '600' }],
                'label-sm': ['12px', { lineHeight: '16px', fontWeight: '500' }],
            },

            borderRadius: {
                DEFAULT: '0.25rem',
                'lg': '0.5rem',
                'xl': '0.75rem',
                'full': '9999px',
            },

            spacing: {
                'unit': '4px',
                'xs': '4px',
                'sm': '8px',
                'md': '16px',
                'lg': '24px',
                'xl': '48px',
                'xxl': '80px',
                'gutter': '24px',
                'margin-mobile': '16px',
                'margin-desktop': '48px',
            },

            boxShadow: {
                'card':        '0 4px 20px rgba(13, 43, 36, 0.05)',
                'card-hover':  '0 8px 30px rgba(13, 43, 36, 0.1)',
                'orange-glow': '0 4px 20px rgba(13, 43, 36, 0.15)',
                'orange-hover':'0 8px 30px rgba(244, 123, 32, 0.3)',
            },

            maxWidth: {
                'container': '1280px',
            },
        },
    },

    plugins: [forms],
};
