/** @type {import('tailwindcss').Config} */
module.exports = {
  // Blade views (incl. inline scripts) and the site script, which toggles classes.
  content: ['./resources/views/**/*.blade.php', './public/assets/site.js', './app/**/*.php', './config/kedia.php'],
  theme: {
    extend: {
      colors: {
        // Classic Corporate Real Estate palette (DLF / Knight Frank inspired)
        navy: {
          DEFAULT: '#1B365D', // Deep Royal Navy
          900: '#0F213B',
          800: '#1B365D',
          700: '#244575',
          600: '#2E558D',
          500: '#3B68A8',
        },
        paper: {
          DEFAULT: '#FFFFFF', // Crisp Daylight White
          50: '#FFFFFF',
          100: '#F8FAFC',
          200: '#F1F5F9',
          300: '#E2E8F0',
        },
        brass: {
          DEFAULT: '#C58B2A', // Classic Real Estate Gold
          300: '#E5BE75',
          400: '#D49C3D',
          500: '#C58B2A',
          600: '#A6721E',
          700: '#875A14',
        },
        terracotta: '#9A6B16', // Warm amber link hover
        sand: '#CBD5E1', // Neutral slate accent
        ink: '#1E293B', // Crisp slate body ink
        status: {
          available: '#15803D',
          hold: '#B45309',
          sold: '#64748B',
        },
      },
      fontFamily: {
        serif: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', 'sans-serif'],
        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
        mono: ['Inter', 'system-ui', 'sans-serif'],
      },
      letterSpacing: {
        label: '0.08em',
      },
      maxWidth: {
        site: '1320px',
      },
      borderRadius: {
        arch: '0.75rem',
      },
    },
  },
  plugins: [],
};
