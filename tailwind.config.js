import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/**
 * Tailwind CSS Configuration untuk Education CMS
 * 
 * Konfigurasi lengkap dengan custom colors, fonts, dan components
 * yang disesuaikan untuk website pendidikan modern.
 */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            // Custom font families
            fontFamily: {
                sans: ['Inter', 'Poppins', ...defaultTheme.fontFamily.sans],
                serif: ['Merriweather', ...defaultTheme.fontFamily.serif],
                mono: ['JetBrains Mono', ...defaultTheme.fontFamily.mono],
            },

            // Custom colors untuk education theme
            colors: {
                // Primary colors - Blue theme untuk pendidikan
                primary: {
                    50: '#eff6ff',
                    100: '#dbeafe',
                    200: '#bfdbfe',
                    300: '#93c5fd',
                    400: '#60a5fa',
                    500: '#3b82f6',
                    600: '#2563eb',
                    700: '#1d4ed8',
                    800: '#1e40af',
                    900: '#1e3a8a',
                    950: '#172554',
                },
                
                // Secondary colors - Green untuk success/nature
                secondary: {
                    50: '#f0fdf4',
                    100: '#dcfce7',
                    200: '#bbf7d0',
                    300: '#86efac',
                    400: '#4ade80',
                    500: '#22c55e',
                    600: '#16a34a',
                    700: '#15803d',
                    800: '#166534',
                    900: '#14532d',
                    950: '#052e16',
                },
                
                // Accent colors - Orange untuk highlights
                accent: {
                    50: '#fff7ed',
                    100: '#ffedd5',
                    200: '#fed7aa',
                    300: '#fdba74',
                    400: '#fb923c',
                    500: '#f97316',
                    600: '#ea580c',
                    700: '#c2410c',
                    800: '#9a3412',
                    900: '#7c2d12',
                    950: '#431407',
                },
                
                // Neutral colors - Custom grays
                neutral: {
                    50: '#fafafa',
                    100: '#f5f5f5',
                    200: '#e5e5e5',
                    300: '#d4d4d4',
                    400: '#a3a3a3',
                    500: '#737373',
                    600: '#525252',
                    700: '#404040',
                    800: '#262626',
                    900: '#171717',
                    950: '#0a0a0a',
                },
            },

            // Custom spacing
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
                '128': '32rem',
            },

            // Custom border radius
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },

            // Custom box shadows
            boxShadow: {
                'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                'medium': '0 4px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                'hard': '0 10px 40px -10px rgba(0, 0, 0, 0.15), 0 20px 25px -5px rgba(0, 0, 0, 0.1)',
                'inner-soft': 'inset 0 2px 4px 0 rgba(0, 0, 0, 0.06)',
            },

            // Custom animations
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'fade-in-up': 'fadeInUp 0.5s ease-out',
                'fade-in-down': 'fadeInDown 0.5s ease-out',
                'slide-in-right': 'slideInRight 0.3s ease-out',
                'slide-in-left': 'slideInLeft 0.3s ease-out',
                'bounce-soft': 'bounceSoft 2s infinite',
                'pulse-soft': 'pulseSoft 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'spin-slow': 'spin 3s linear infinite',
                'wiggle': 'wiggle 1s ease-in-out infinite',
            },

            // Custom keyframes
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                fadeInUp: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeInDown: {
                    '0%': { opacity: '0', transform: 'translateY(-20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideInRight: {
                    '0%': { opacity: '0', transform: 'translateX(20px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                slideInLeft: {
                    '0%': { opacity: '0', transform: 'translateX(-20px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                bounceSoft: {
                    '0%, 100%': { transform: 'translateY(-5%)' },
                    '50%': { transform: 'translateY(0)' },
                },
                pulseSoft: {
                    '0%, 100%': { opacity: '1' },
                    '50%': { opacity: '0.8' },
                },
                wiggle: {
                    '0%, 100%': { transform: 'rotate(-3deg)' },
                    '50%': { transform: 'rotate(3deg)' },
                },
            },

            // Custom typography
            typography: (theme) => ({
                DEFAULT: {
                    css: {
                        color: theme('colors.neutral.700'),
                        maxWidth: 'none',
                        a: {
                            color: theme('colors.primary.600'),
                            textDecoration: 'none',
                            fontWeight: '500',
                            '&:hover': {
                                color: theme('colors.primary.700'),
                                textDecoration: 'underline',
                            },
                        },
                        'h1, h2, h3, h4, h5, h6': {
                            color: theme('colors.neutral.900'),
                            fontWeight: '700',
                        },
                        h1: {
                            fontSize: theme('fontSize.4xl')[0],
                            lineHeight: theme('fontSize.4xl')[1].lineHeight,
                        },
                        h2: {
                            fontSize: theme('fontSize.3xl')[0],
                            lineHeight: theme('fontSize.3xl')[1].lineHeight,
                        },
                        h3: {
                            fontSize: theme('fontSize.2xl')[0],
                            lineHeight: theme('fontSize.2xl')[1].lineHeight,
                        },
                        code: {
                            color: theme('colors.primary.600'),
                            backgroundColor: theme('colors.primary.50'),
                            padding: '0.25rem 0.375rem',
                            borderRadius: theme('borderRadius.md'),
                            fontSize: theme('fontSize.sm')[0],
                            fontWeight: '500',
                        },
                        'code::before': {
                            content: '""',
                        },
                        'code::after': {
                            content: '""',
                        },
                        pre: {
                            backgroundColor: theme('colors.neutral.900'),
                            color: theme('colors.neutral.100'),
                            borderRadius: theme('borderRadius.lg'),
                            padding: theme('spacing.6'),
                        },
                        'pre code': {
                            backgroundColor: 'transparent',
                            color: 'inherit',
                            padding: '0',
                            borderRadius: '0',
                        },
                        blockquote: {
                            borderLeftColor: theme('colors.primary.500'),
                            backgroundColor: theme('colors.primary.50'),
                            padding: theme('spacing.4'),
                            borderRadius: theme('borderRadius.md'),
                        },
                        'blockquote p:first-of-type::before': {
                            content: '""',
                        },
                        'blockquote p:last-of-type::after': {
                            content: '""',
                        },
                    },
                },
                lg: {
                    css: {
                        h1: {
                            fontSize: theme('fontSize.5xl')[0],
                            lineHeight: theme('fontSize.5xl')[1].lineHeight,
                        },
                        h2: {
                            fontSize: theme('fontSize.4xl')[0],
                            lineHeight: theme('fontSize.4xl')[1].lineHeight,
                        },
                        h3: {
                            fontSize: theme('fontSize.3xl')[0],
                            lineHeight: theme('fontSize.3xl')[1].lineHeight,
                        },
                    },
                },
            }),

            // Custom screens untuk responsive design
            screens: {
                'xs': '475px',
                '3xl': '1600px',
            },

            // Custom aspect ratios
            aspectRatio: {
                '4/3': '4 / 3',
                '3/2': '3 / 2',
                '2/3': '2 / 3',
                '9/16': '9 / 16',
            },
        },
    },

    plugins: [
        forms({
            strategy: 'class', // Use class-based form styling
        }),
        typography,
        
        // Custom plugin untuk utility classes
        function({ addUtilities, addComponents, theme }) {
            // Custom utilities
            addUtilities({
                '.text-balance': {
                    'text-wrap': 'balance',
                },
                '.text-pretty': {
                    'text-wrap': 'pretty',
                },
                '.scrollbar-hide': {
                    '-ms-overflow-style': 'none',
                    'scrollbar-width': 'none',
                    '&::-webkit-scrollbar': {
                        display: 'none',
                    },
                },
                '.scrollbar-thin': {
                    'scrollbar-width': 'thin',
                    '&::-webkit-scrollbar': {
                        width: '6px',
                        height: '6px',
                    },
                    '&::-webkit-scrollbar-track': {
                        backgroundColor: theme('colors.neutral.100'),
                    },
                    '&::-webkit-scrollbar-thumb': {
                        backgroundColor: theme('colors.neutral.300'),
                        borderRadius: theme('borderRadius.full'),
                    },
                    '&::-webkit-scrollbar-thumb:hover': {
                        backgroundColor: theme('colors.neutral.400'),
                    },
                },
            });

            // Custom components
            addComponents({
                '.btn': {
                    padding: `${theme('spacing.2')} ${theme('spacing.4')}`,
                    borderRadius: theme('borderRadius.md'),
                    fontWeight: theme('fontWeight.medium'),
                    fontSize: theme('fontSize.sm')[0],
                    lineHeight: theme('fontSize.sm')[1].lineHeight,
                    transition: 'all 0.2s ease-in-out',
                    cursor: 'pointer',
                    display: 'inline-flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    gap: theme('spacing.2'),
                    '&:disabled': {
                        opacity: '0.5',
                        cursor: 'not-allowed',
                    },
                },
                '.btn-primary': {
                    backgroundColor: theme('colors.primary.600'),
                    color: theme('colors.white'),
                    '&:hover:not(:disabled)': {
                        backgroundColor: theme('colors.primary.700'),
                    },
                    '&:focus': {
                        outline: 'none',
                        boxShadow: `0 0 0 3px ${theme('colors.primary.200')}`,
                    },
                },
                '.btn-secondary': {
                    backgroundColor: theme('colors.secondary.600'),
                    color: theme('colors.white'),
                    '&:hover:not(:disabled)': {
                        backgroundColor: theme('colors.secondary.700'),
                    },
                    '&:focus': {
                        outline: 'none',
                        boxShadow: `0 0 0 3px ${theme('colors.secondary.200')}`,
                    },
                },
                '.btn-outline': {
                    backgroundColor: 'transparent',
                    color: theme('colors.primary.600'),
                    border: `1px solid ${theme('colors.primary.600')}`,
                    '&:hover:not(:disabled)': {
                        backgroundColor: theme('colors.primary.600'),
                        color: theme('colors.white'),
                    },
                    '&:focus': {
                        outline: 'none',
                        boxShadow: `0 0 0 3px ${theme('colors.primary.200')}`,
                    },
                },
                '.card': {
                    backgroundColor: theme('colors.white'),
                    borderRadius: theme('borderRadius.lg'),
                    boxShadow: theme('boxShadow.soft'),
                    padding: theme('spacing.6'),
                    border: `1px solid ${theme('colors.neutral.200')}`,
                },
                '.card-hover': {
                    transition: 'all 0.3s ease-in-out',
                    '&:hover': {
                        transform: 'translateY(-2px)',
                        boxShadow: theme('boxShadow.medium'),
                    },
                },
            });
        },
    ],

    // Dark mode configuration
    darkMode: 'class',
};
