/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
        display: ['"Playfair Display"', 'Georgia', 'serif'],
        body: ['"DM Sans"', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'monospace'],
      },
      colors: {
        sage: {
          50:  '#f4f7f4',
          100: '#e3ebe3',
          200: '#c6d7c8',
          300: '#9ab99e',
          400: '#6d956f',
          500: '#4a7650',
          600: '#385d3d',
          700: '#2d4a32',
          800: '#253c28',
          900: '#1f3222',
        },
        cream: {
          50:  '#fdfdf8',
          100: '#f9f8ed',
          200: '#f2f0d8',
          300: '#e8e4bb',
          400: '#dbd396',
          500: '#cfc07a',
        },
        rust: {
          400: '#d4734a',
          500: '#c05f35',
          600: '#a54d28',
        }
      },
      animation: {
        'fall': 'fall linear infinite',
        'sway': 'sway ease-in-out infinite',
        'fade-in': 'fadeIn 0.5s ease forwards',
        'slide-up': 'slideUp 0.6s ease forwards',
        'pulse-soft': 'pulseSoft 2s ease-in-out infinite',
      },
      keyframes: {
        fall: {
          '0%': { transform: 'translateY(-80px) rotate(0deg)' },
          '100%': { transform: 'translateY(110vh) rotate(360deg)' },
        },
        sway: {
          '0%, 100%': { marginLeft: '0px' },
          '50%': { marginLeft: '30px' },
        },
        fadeIn: {
          from: { opacity: '0' },
          to: { opacity: '1' },
        },
        slideUp: {
          from: { opacity: '0', transform: 'translateY(20px)' },
          to: { opacity: '1', transform: 'translateY(0)' },
        },
        pulseSoft: {
          '0%, 100%': { transform: 'scale(1)' },
          '50%': { transform: 'scale(1.03)' },
        }
      }
    },
  },
  plugins: [],
}
