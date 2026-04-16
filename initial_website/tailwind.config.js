/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.php",
    "./assets/js/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        // IFC 2026 Brand Theme (April 2026)
        midnight: '#001B2E',   // Deep Navy (dark backgrounds)
        indigo: '#00D09C',     // Vibrant Teal (primary accent)
        violet: '#00A37A',     // Deeper teal (secondary accent)

        section: '#F7F7F7',    // Light sections/surfaces
        soft: '#E5E5E5',       // Borders/dividers
        ink: '#2D2D2D',        // Text on light

        // Back-compat aliases (used in some older templates)
        mist: '#F7F7F7',
        'brand-dark': '#2D2D2D',
      },
      fontFamily: {
        heading: ['Outfit', 'sans-serif'],
        body: ['Outfit', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'monospace'],
      },
      borderRadius: {
        'premium': '8px',
      },
      boxShadow: {
        evenza: '0 25px 50px -12px rgba(0, 27, 46, 0.18)',
        violet: '0 20px 40px -10px rgba(0, 208, 156, 0.22)',
      },
      backgroundImage: {
        'grad-evenza': 'linear-gradient(135deg, #00645a 15%, #00d09c 85%)',
        'grad-midnight': 'linear-gradient(180deg, #001B2E 0%, rgba(0, 208, 156, 0.18) 100%)',
      }
    },
  },
  plugins: [],
}
