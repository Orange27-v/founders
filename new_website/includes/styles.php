<?php 
/**
 * IFC 2026 - Global Design System (Evenza Edition)
 * Uses Tailwind CDN for high-energy indigo/violet transformation.
 */
?>
<!-- Tailwind CSS Engine -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          midnight: '#0f172a',
          indigo: '#6366f1',
          violet: '#a855f7',
          'slate-50': '#f8fafc',
          'brand-dark': '#0f172a',
        },
        fontFamily: {
          heading: ['Outfit', 'sans-serif'],
          body: ['Outfit', 'sans-serif'],
          mono: ['Courier New', 'monospace'],
        },
        backgroundImage: {
          'grad-evenza': 'linear-gradient(135deg, #6366f1 0%, #a855f7 100%)',
          'grad-midnight': 'linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%)',
        },
        borderRadius: {
          'premium': '0.75rem', /* Balanced 12px rounded-xl feel */
        },
        boxShadow: {
          'evenza': '0 25px 50px -12px rgba(99, 102, 241, 0.25)',
          'violet': '0 20px 40px -10px rgba(168, 85, 247, 0.3)',
        },
        animation: {
          /* Desktop Animation Speeds (Lower = Faster, Higher = Slower) */
          'slider-x': 'slider-x 8s linear infinite',
          'slider-x-slow': 'slider-x-slow 10s linear infinite',
          'slider-x-slow-reverse': 'slider-x-slow-reverse 10s linear infinite',
          'hotel-slider': 'slider-x-slow 5s linear infinite',
        },
        keyframes: {
          'slider-x': {
            '0%': { transform: 'translateX(0%)' },
            '100%': { transform: 'translateX(-100%)' },
          },
          'slider-x-slow': {
            '0%': { transform: 'translateX(0%)' },
            '100%': { transform: 'translateX(-33.333%)' },
          },
          'slider-x-slow-reverse': {
            '0%': { transform: 'translateX(-33.333%)' },
            '100%': { transform: 'translateX(0%)' },
          }
        }
      }
    }
  }
</script>

<!-- Global Styles & Resets -->
<style type="text/css">
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap');
    
    body { 
        background-color: #ffffff; 
        color: #0f172a; 
        font-family: 'Outfit', sans-serif;
        overflow-x: hidden;
    }

    h1, h2, h3, h4, h5, h6 {
        color: #0f172a;
        font-family: 'Outfit', sans-serif;
        font-weight: 950;
        letter-spacing: -0.04em;
    }

    .section-grid {
        background-image: linear-gradient(rgba(99, 102, 241, 0.03) 1px, transparent 1px),
                        linear-gradient(90deg, rgba(99, 102, 241, 0.03) 1px, transparent 1px);
        background-size: 80px 80px;
    }

    /* Evenza Glass Card */
    .glass-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .glass-card-dark {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(24px);
        -webkit-backdrop-filter: blur(24px);
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    .evenza-btn {
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        color: white;
        padding: 1.25rem 3rem;
        border-radius: 4px;
        font-weight: 900;
        transition: all 0.5s cubic-bezier(0.165, 0.84, 0.44, 1);
        display: inline-flex;
        align-items: center;
        gap: 1rem;
        text-transform: none;
        font-size: 0.85rem;
        letter-spacing: -0.01em;
    }

    .evenza-btn:hover {
        transform: translateY(-4px) scale(1.02);
    }

    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(2deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }
    .animate-float { animation: float 6s ease-in-out infinite; }

    /* Global Toast System (Top-Down) */
    @keyframes toast-in {
        0% { transform: translate(-50%, -100%); opacity: 0; }
        100% { transform: translate(-50%, 0); opacity: 1; }
    }
    @keyframes toast-out {
        0% { transform: translate(-50%, 0); opacity: 1; }
        100% { transform: translate(-50%, -100%); opacity: 0; }
    }
    .toast-active { animation: toast-in 0.6s cubic-bezier(0.165, 0.84, 0.44, 1) forwards; }
    .toast-exit { animation: toast-out 0.6s cubic-bezier(0.165, 0.84, 0.44, 1) forwards; }

    /* Bottom-Right Toast System (Self-Contained) */
    @keyframes toast-bottom-in {
        0% { transform: translateY(100%); opacity: 0; }
        100% { transform: translateY(0); opacity: 1; }
    }
    @keyframes toast-bottom-out {
        0% { transform: translateY(0); opacity: 1; }
        100% { transform: translateY(100%); opacity: 0; }
    }
    .toast-bottom-active { animation: toast-bottom-in 0.6s cubic-bezier(0.165, 0.84, 0.44, 1) forwards; }
    .toast-bottom-exit { animation: toast-bottom-out 0.6s cubic-bezier(0.165, 0.84, 0.44, 1) forwards; }

    /* Pause Sliders on Hover */
    .animate-slider-x:hover,
    .animate-slider-x-slow:hover,
    .animate-slider-x-slow-reverse:hover {
        animation-play-state: paused !important;
    }
    /* Mobile Animation Overrides: Selective re-enabling for hotels as requested */
    @media (max-width: 768px) {
        .animate-slider-x { animation: none !important; }
        .animate-slider-x-slow { animation: none !important; }
        .animate-slider-x-slow-reverse { animation: none !important; }
        /* Hotel slider remains active for auto-sliding experience */
        .animate-hotel-slider { animation: slider-x-slow 5s linear infinite !important; }
    }
    /* Scrollbar Hide Utility */
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
