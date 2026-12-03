/** @type {import('tailwindcss').Config} */
module.exports = {
  // Blade views (incl. inline scripts) and the site script, which toggles classes.
  content: ['./resources/views/**/*.blade.php', './public/assets/site.js', './app/**/*.php', './config/kedia.php'],
  theme: {
    extend: {
      colors: {
        // Crisp White, Soft Cool Grey, Deep Forest & Warm Gold Architectural Bento
        navy: {
          DEFAULT: '#143326', // Deep Forest
          900: '#0D1712', // Obsidian Pine
          800: '#143326',
          700: '#1C4534',
          600: '#255843',
          500: '#327057',
        },
        paper: {
          DEFAULT: '#FFFFFF', // Crisp Pure White
          50: '#FFFFFF',
          100: '#F4F4F5', // Soft Cool Grey (Zero beige)
          200: '#E4E4E7',
          300: '#D4D4D8',
        },
        brass: {
          DEFAULT: '#B8862D', // Warm Architectural Gold
          300: '#E3BC73',
          400: '#CA9A42',
          500: '#B8862D',
          600: '#9A6E20',
          700: '#7D5817',
        },
        terracotta: '#7D5817',
        sand: '#D4D4D8',
        ink: '#18181B',
        status: {
          available: '#15803D',
          hold: '#B8862D',
          sold: '#71717A',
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
