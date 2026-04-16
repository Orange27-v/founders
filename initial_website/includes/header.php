<?php 
require_once "dbconfig.php"; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IFC 2026 | The Birthing Place of Giants</title>
    <!-- SEO Meta Tags -->
    <meta name="description" content="IFC 2026: The Birthing Place of Giants. An apostolic arrowhead for founders, apostolic architects, and kingdom-driven leaders to align, direction, and step into total transformation.">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://internationalfoundersconference.org/">
    <meta property="og:title" content="IFC 2026 | The Birthing Place of Giants">
    <meta property="og:description" content="Strategic mobilization for founders seeking to institutionalize Kingdom impact across ministry, business, and governance.">
    <meta property="og:image" content="assets/img/bg/ifc_2026.jpg">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://internationalfoundersconference.org/">
    <meta property="twitter:title" content="IFC 2026 | The Birthing Place of Giants">
    <meta property="twitter:description" content="Strategic mobilization for founders seeking to institutionalize Kingdom impact.">
    <meta property="twitter:image" content="assets/img/bg/ifc_2026.jpg">
    
    <!-- Global Path Resolution -->
    <!-- <base href="https://internationalfoundersconference.org/"> -->
    <base href="http://localhost/project_ifc/initial_website/">
    
    <!-- Global Design System -->
    <?php include "styles.php"; ?>
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- React 18 Library -->
    <script src="https://unpkg.com/react@18/umd/react.development.js"></script>
    <script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>

    <!-- In-browser JSX Transformer (cPanel Friendly) -->
    <script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/logo/logo-light.png">
</head>
<body class="overflow-x-hidden">

    <!-- Re-imagined Mobile Menu Overlay -->
    <div id="mobileMenu" class="fixed inset-0 z-[200] bg-midnight/98 backdrop-blur-2xl flex flex-col items-center justify-center translate-x-full transition-all duration-700 lg:hidden px-6">
        <button id="closeMenu" class="absolute top-8 right-8 text-white/40 hover:text-white transition-all text-2xl p-4">
            <i class="fas fa-times"></i>
        </button>

        <div class="w-full max-w-sm flex flex-col gap-12 text-center">
            <div class="space-y-2 mb-4">
                <span class="text-[10px] uppercase font-black tracking-[0.5em] text-indigo/60">International Founders' Conference</span>
                <h2 class="text-white text-3xl font-heading font-black tracking-tight uppercase">Menu</h2>
            </div>

            <ul class="flex flex-col gap-8">
                <li><a href="home" class="text-xl font-heading font-medium text-white/50 hover:text-white transition-all uppercase tracking-widest mobile-link">Home</a></li>
                <li><a href="home#about" class="text-xl font-heading font-medium text-white/50 hover:text-white transition-all uppercase tracking-widest mobile-link">About Us</a></li>
                <li><a href="home#schedule" class="text-xl font-heading font-medium text-white/50 hover:text-white transition-all uppercase tracking-widest mobile-link">Schedule</a></li>
                <li><a href="home#speakers" class="text-xl font-heading font-medium text-white/50 hover:text-white transition-all uppercase tracking-widest mobile-link">Speakers</a></li>
                <li><a href="home#lodging" class="text-xl font-heading font-medium text-white/50 hover:text-white transition-all uppercase tracking-widest mobile-link">Hotel</a></li>
                
                <li class="pt-4 border-t border-white/5">
                    <a href="askAI" class="text-2xl font-heading font-black text-indigo hover:text-white transition-all uppercase tracking-tighter mobile-link flex items-center justify-center gap-3">
                        Ask AI <i class="fas fa-sparkles text-xs animate-pulse"></i>
                    </a>
                </li>
            </ul>

            <div class="mt-8">
                <a href="registration" class="evenza-btn !w-full !justify-center !py-6 !rounded-[12px] bg-grad-evenza shadow-violet ring-8 ring-indigo/5">
                    Register Now
                </a>
            </div>
        </div>

        <div class="absolute bottom-12 text-center">
             <p class="text-white/20 text-[9px] uppercase tracking-[0.3em]">IFC 2026 • The Birthing Place of Giants</p>
        </div>
    </div>

    <!-- Sticky Navigation: Evenza Style -->
    <nav class="fixed top-0 left-0 w-full z-[100] bg-midnight/95 backdrop-blur-3xl border-b border-white/5 py-4 transition-all duration-700" id="mainNav">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
            <a href="home" class="flex items-center gap-4 group">
                <div class="relative">
                    <img src="assets/images/logo/logo-light.png" alt="IFC Logo" class="h-10 lg:h-12 w-auto relative z-10">
                    <div class="absolute inset-0 bg-indigo/20 rounded-full blur-2xl opacity-60 group-hover:opacity-100 transition-opacity"></div>
                </div>
                <div class="flex flex-col justify-center leading-none">
                    <span class="text-white/40 text-[8px] lg:text-[9px] font-black uppercase tracking-[0.2em] mb-0">International Founders</span>
                    <span class="text-white text-base lg:text-xl font-heading font-black tracking-tighter uppercase">Conference  <span class="text-indigo">2026</span></span>
                </div>
            </a>
            
            <ul class="hidden lg:flex items-center space-x-14 font-body font-medium text-sm tracking-wider">
                <li><a href="home" class="text-white hover:text-indigo transition-all">Home</a></li>
                <li><a href="home#about" class="text-white/60 hover:text-white transition-all">About Us</a></li>
                <li><a href="home#schedule" class="text-white/60 hover:text-white transition-all">Schedule</a></li>
                <li><a href="home#speakers" class="text-white/60 hover:text-white transition-all">Speakers</a></li>
                <li><a href="home#lodging" class="text-white/60 hover:text-white transition-all">Hotel</a></li>
                <li><a href="askAI" class="text-indigo hover:text-white transition-all flex items-center gap-2 group/ai relative">
                    Ask AI <i class="fas fa-sparkles text-[10px] opacity-60 group-hover/ai:animate-pulse"></i>
                    <div class="absolute -inset-x-4 -inset-y-2 bg-indigo/5 rounded-premium opacity-0 group-hover/ai:opacity-100 transition-opacity"></div>
                </a></li>
            </ul>

            <div class="flex items-center gap-4 lg:gap-8">
                <a href="registration" class="hidden sm:inline-block evenza-btn !py-4 !px-12 bg-grad-evenza text-xs font-black rounded-[4px] ring-8 ring-indigo/10 hover:ring-indigo/20 transition-all">
                    Register Now
                </a>
                
                <!-- Mobile Toggle -->
                <button id="openMenu" class="lg:hidden text-white text-2xl hover:text-indigo p-2">
                    <i class="fas fa-bars-staggered"></i>
                </button>
            </div>
        </div>
    </nav>

    <script>
        const nav = document.getElementById('mainNav');
        const mobileMenu = document.getElementById('mobileMenu');
        const openBtn = document.getElementById('openMenu');
        const closeBtn = document.getElementById('closeMenu');
        const mobileLinks = document.querySelectorAll('.mobile-link');

        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                nav.classList.add('bg-midnight', 'border-white/10', 'shadow-2xl');
                nav.classList.remove('bg-midnight/95', 'border-white/5');
            } else {
                nav.classList.remove('bg-midnight', 'border-white/10', 'shadow-2xl');
                nav.classList.add('bg-midnight/95', 'border-white/5');
            }
        });

        const toggleMenu = (state) => {
            if (state) {
                mobileMenu.classList.remove('translate-x-full');
                document.body.style.overflow = 'hidden';
            } else {
                mobileMenu.classList.add('translate-x-full');
                document.body.style.overflow = '';
            }
        };

        openBtn?.addEventListener('click', () => toggleMenu(true));
        closeBtn?.addEventListener('click', () => toggleMenu(false));
        mobileLinks.forEach(link => link.addEventListener('click', () => toggleMenu(false)));
    </script>

    <!-- Main Content Wrapper -->
    <main class="content-wrapper min-h-screen">
