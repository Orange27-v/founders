/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.php",
    "./assets/js/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        azure: {
          light: '#e8ecff',
          DEFAULT: '#0b1661',
          dark: '#050a30',
        },
        sky: {
          light: '#e0f2fe',
          DEFAULT: '#1166f7',
          dark: '#0369a1',
        },
        mist: {
          light: '#f8fafc',
          DEFAULT: '#f1f5f9',
          dark: '#e2e8f0',
        },
        brand: {
          dark: '#0b1661',
          light: '#ffffff',
        }
      },
      fontFamily: {
        heading: ['"Playfair Display"', 'serif'],
        body: ['Inter', 'sans-serif'],
        mono: ['"JetBrains Mono"', 'monospace'],
      },
      borderRadius: {
        'premium': '8px',
      },
      boxShadow: {
        'azure': '0 10px 30px rgba(11, 22, 97, 0.1)',
        'sky': '0 10px 30px rgba(17, 102, 247, 0.2)',
      },
      backgroundImage: {
        'grad-azure': 'linear-gradient(135deg, #0b1661 0%, #050a30 100%)',
        'grad-sky': 'linear-gradient(135deg, #1166f7 0%, #0b1661 100%)',
        'grad-mist': 'linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%)',
      }
    },
  },
  plugins: [],
}
