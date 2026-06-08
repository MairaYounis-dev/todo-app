module.exports = {
  darkMode: 'class',
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
  ],
  theme: {
    container: { center: true, padding: '1rem' },
    extend: {
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui'],
      },
      colors: {
        primary: {
          50: '#f5f7ff',
          100: '#eef2ff',
          300: '#a5b4fc',
          500: '#6366f1',
          700: '#4f46e5',
        },
        accent: {
          500: '#10b981',
        },
        slate: {
          50: '#f8fafc',
          900: '#0f172a',
        }
      },
      boxShadow: {
        soft: '0 10px 30px rgba(2,6,23,0.08)',
        glow: '0 6px 30px rgba(99,102,241,0.12)'
      },
      borderRadius: {
        '2xl': '1rem'
      },
      keyframes: {
        floaty: {
          '0%': { transform: 'translateY(0) translateX(0)' },
          '50%': { transform: 'translateY(-12px) translateX(6px)' },
          '100%': { transform: 'translateY(0) translateX(0)' }
        },
        fadeInUp: {
          '0%': { opacity: '0', transform: 'translateY(8px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' }
        }
      },
      animation: {
        floaty: 'floaty 6s ease-in-out infinite',
        fadeInUp: 'fadeInUp 0.6s ease-out both'
      }
    },
  },
  plugins: [],
}
