/** @type {import('tailwindcss').Config} */
module.exports = {
  // Blade views (incl. inline scripts) and the site script, which toggles classes.
  content: ['./resources/views/**/*.blade.php', './public/assets/site.js', './app/**/*.php', './config/kedia.php'],
  theme: {
    extend: {
      colors: {
        // Modern Architectural Bento palette: Travertine, Forest Olive, Obsidian & Copper Sand
        navy: {
          DEFAULT: '#1A2E25', // Deep Forest Olive
          900: '#111315', // Obsidian Charcoal
          800: '#1A2E25',
          700: '#233C31',
          600: '#2D4D3F',
          500: '#3D6352',
        },
        paper: {
          DEFAULT: '#FFFFFF',
          50: '#FFFFFF',
          100: '#F4F2ED', // Warm Travertine Stone
          200: '#EAE6DD',
          300: '#DCD6CA',
        },
        brass: {
          DEFAULT: '#C67D4B', // Copper Sand
          300: '#DFA57B',
          400: '#D18D5E',
          500: '#C67D4B',
          600: '#AE6737',
          700: '#8F5127',
        },
        terracotta: '#8F5127',
        sand: '#D4C8B4',
        ink: '#111315',
        status: {
          available: '#1F7A53',
          hold: '#C67D4B',
          sold: '#6B7280',
        },
      },
      fontFamily: {
        serif: ['Outfit', 'Inter', 'system-ui', 'sans-serif'],
        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
        mono: ['Inter', 'system-ui', 'sans-serif'],
      },
      letterSpacing: {
        label: '0.1em',
      },
      maxWidth: {
        site: '1380px',
      },
      borderRadius: {
        arch: '1.25rem',
      },
    },
  },
  plugins: [],
};
