/** @type {import('tailwindcss').Config} */
module.exports = {
  // Blade views (incl. inline scripts) and the site script, which toggles classes.
  content: ['./resources/views/**/*.blade.php', './public/assets/site.js', './app/**/*.php', './config/kedia.php'],
  theme: {
    extend: {
      colors: {
        // Claude Warm Editorial + Jaipur Heritage palette (see DESIGN.md)
        navy: {
          DEFAULT: '#141413', // Deep Warm Charcoal
          900: '#0D0D0C',
          800: '#141413',
          700: '#1F1E1C',
          600: '#2B2A27',
          500: '#3D3B37',
        },
        paper: {
          DEFAULT: '#F5F4ED', // Claude Warm Parchment
          50: '#FAF9F5',
          100: '#F5F4ED',
          200: '#EAE7DD',
          300: '#DDD8CA',
        },
        brass: {
          DEFAULT: '#CC785C', // Jaipur Terracotta / Claude Coral
          300: '#E6A993',
          400: '#D88E73',
          500: '#CC785C',
          600: '#B86245',
          700: '#A9583E',
        },
        terracotta: '#A9583E', // Deep Clay accent
        sand: '#C9B38C', // Subtle Sandstone detail
        ink: '#262523', // Warm Charcoal body ink
        status: {
          available: '#3B7A57', // Warm Sage Emerald
          hold: '#B86D3B', // Warm Amber Ochre
          sold: '#87867F', // Warm Stone Muted
        },
      },
      fontFamily: {
        serif: ['Fraunces', 'Playfair Display', 'Georgia', 'serif'],
        sans: ['Inter', 'system-ui', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
      },
      letterSpacing: {
        label: '0.18em',
      },
      maxWidth: {
        site: '1440px',
      },
      borderRadius: {
        arch: '999px 999px 0 0',
      },
    },
  },
  plugins: [],
};
