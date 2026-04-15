<?php 
/**
 * IFC 2026 - Digital Headquarters
 * Central entry point for the International Founders' Conference.
 * Architecture: Clean URL + Immersive Midnight Design System.
 */
include "includes/header.php"; 
?>

<!-- [SECTION 01] Hero Command Center: Visual Hook & Countdown -->
<section class="relative pt-32 pb-24 md:pt-64 md:pb-48 min-h-[85vh] flex items-center overflow-hidden bg-midnight">
    <!-- Dynamic Corner Patterns -->
    <div class="absolute top-0 left-0 w-32 h-32 md:w-80 md:h-80 opacity-40 z-10 pointer-events-none animate-pulse-slow">
        <svg viewBox="0 0 200 200" class="w-full h-full text-indigo fill-current"><path d="M0 0h200v200H0z" fill="none"/><path d="M0 0c110.457 0 200 89.543 200 200h-40c0-88.366-71.634-160-160-160V0z"/></svg>
    </div>
    <div class="absolute top-0 right-0 w-32 h-32 md:w-80 md:h-80 opacity-40 z-10 pointer-events-none rotate-90 animate-pulse-slow">
        <svg viewBox="0 0 200 200" class="w-full h-full text-indigo fill-current"><path d="M0 0h200v200H0z" fill="none"/><path d="M0 0c110.457 0 200 89.543 200 200h-40c0-88.366-71.634-160-160-160V0z"/></svg>
    </div>
    <div class="absolute bottom-0 left-0 w-32 h-32 md:w-80 md:h-80 opacity-30 z-10 pointer-events-none -rotate-90 animate-float-slow">
        <svg viewBox="0 0 200 200" class="w-full h-full text-indigo fill-current"><path d="M0 0h200v200H0z" fill="none"/><path d="M0 0c110.457 0 200 89.543 200 200h-40c0-88.366-71.634-160-160-160V0z"/></svg>
    </div>
    <div class="absolute bottom-0 right-0 w-32 h-32 md:w-80 md:h-80 opacity-30 z-10 pointer-events-none animate-float-slow">
        <svg viewBox="0 0 200 200" class="w-full h-full text-indigo fill-current" style="transform: rotate(180deg);"><path d="M0 0h200v200H0z" fill="none"/><path d="M0 0c110.457 0 200 89.543 200 200h-40c0-88.366-71.634-160-160-160V0z"/></svg>
    </div>

    <!-- Background Slider Layer -->
    <div class="absolute inset-0 z-0 overflow-hidden" id="hero-slider">
        <div class="absolute inset-0 transition-opacity duration-1000 opacity-100" data-slide="0">
            <img src="assets/img/slider/hero-bg-4.jpg" class="w-full h-full object-cover scale-105" alt="Background 1">
        </div>
        <div class="absolute inset-0 transition-opacity duration-1000 opacity-0" data-slide="1">
            <img src="assets/img/slider/hero-bg-2.jpg" class="w-full h-full object-cover scale-105" alt="Background 2">
        </div>
        <div class="absolute inset-0 transition-opacity duration-1000 opacity-0" data-slide="2">
            <img src="assets/img/slider/hero-bg-1.jpg" class="w-full h-full object-cover scale-105" alt="Background 3">
        </div>
        <div class="absolute inset-0 transition-opacity duration-1000 opacity-0" data-slide="3">
            <img src="assets/img/slider/hero-bg-3.jpg" class="w-full h-full object-cover scale-105" alt="Background 4">
        </div>
        <div class="absolute inset-0 bg-midnight/30 z-10"></div>
    </div>

    <!-- Dynamic Ambient Glows -->
    <div class="absolute top-0 right-0 w-[400px] md:w-[800px] h-[400px] md:h-[800px] bg-indigo/20 rounded-full blur-[100px] md:blur-[160px] -translate-y-1/2 translate-x-1/2 opacity-60"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10 text-center w-full">
        <!-- Micro-Scale Participation Badge: Brought Down with mt-12 -->
        <div class="inline-flex items-center gap-4 bg-white/5 border border-white/10 px-4 py-1.5 rounded-premium mt-12 mb-10 animate-fade-in backdrop-blur-xl">
            <div class="flex -space-x-3">
                <img src="assets/images/participants/avatar-1.png" alt="Participant" class="w-7 h-7 rounded-full border border-midnight bg-indigo shadow-xl">
                <img src="assets/images/participants/avatar-2.png" alt="Participant" class="w-7 h-7 rounded-full border border-midnight bg-violet shadow-xl">
                <img src="assets/images/participants/avatar-3.png" alt="Participant" class="w-7 h-7 rounded-full border border-midnight bg-indigo shadow-xl">
                <img src="assets/images/participants/avatar-4.png" alt="Participant" class="w-7 h-7 rounded-full border border-midnight bg-violet shadow-xl">
            </div>
            <div class="flex flex-col items-start pr-2">
                <span class="text-white text-[9px] font-black tracking-tighter uppercase">Join 5,000+</span>
                <span class="text-white/40 text-[7px] uppercase tracking-[0.2em] font-bold">Global Participants</span>
            </div>
        </div>

        <h1 class="text-2xl md:text-3xl lg:text-4xl font-heading font-black leading-[1.25] md:leading-[1.05] text-white mb-8 tracking-tight max-w-6xl mx-auto min-h-[4rem] md:min-h-0">
            <span id="typing-text">Birthing place of giants and the takeover generation.</span>
            <span class="border-r-2 border-indigo animate-pulse ml-1">&nbsp;</span>
        </h1>
        
        <p class="text-base md:text-xl text-white/80 mb-12 md:mb-16 max-w-3xl mx-auto font-body font-light leading-relaxed">
            The apostolic arrowhead for founders in ministry and business. A generational encounter for alignment, direction, and total story-shifting transformation.
        </p>

        <div class="flex flex-col sm:flex-row gap-6 justify-center mb-16 md:mb-28 px-6">
            <a href="registration.php" class="evenza-btn !px-12 !py-4 md:!py-5 bg-grad-evenza !rounded-[4px] inline-flex items-center justify-center">
                Register Now <i class="fas fa-arrow-right-long text-[10px] ml-4"></i>
            </a>
            <button onclick="openVisionModal()" class="flex items-center gap-5 text-white/80 font-black hover:text-white transition-all uppercase text-[10px] tracking-[0.4em]">
                <span class="w-12 h-12 md:w-16 md:h-16 rounded-[4px] border-2 border-white/10 flex items-center justify-center text-indigo bg-white/5 backdrop-blur-xl">
                    <i class="fas fa-play text-xs"></i>
                </span>
                Watch Vision
            </button>
        </div>

        <!-- Date Label -->
        <h3 class="text-white text-[9px] md:text-xs font-black uppercase tracking-[0.5em] mb-10 md:mb-12 opacity-80">July 13th - 16th, 2026 | Master's City</h3>

        <!-- Digital Countdown Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 max-w-4xl mx-auto" id="countdown">
            <?php 
            $units = ['Days', 'Hours', 'Minutes', 'Seconds'];
            foreach($units as $unit):
            ?>
            <div class="bg-midnight/60 backdrop-blur-3xl p-6 md:p-10 rounded-premium border border-white/5 shadow-2xl flex flex-col items-center">
                <div class="text-4xl md:text-7xl font-heading font-black text-white" id="<?php echo strtolower($unit); ?>">00</div>
                <span class="text-[9px] uppercase tracking-[0.4em] text-white/40 mt-4 md:mt-6 block font-black"><?php echo $unit; ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Scrolling Ticker Bar -->
<div class="bg-indigo py-4 md:py-6 overflow-hidden border-y border-white/10 relative z-20">
    <div class="flex whitespace-nowrap animate-slider-x items-center gap-10 md:gap-20">
        <?php for($i=0; $i<6; $i++): ?>
        <span class="text-white text-[9px] md:text-[10px] font-black uppercase tracking-[0.4em] md:tracking-[0.5em] flex items-center gap-4 md:gap-8">
            <i class="fas fa-globe text-violet"></i> Global Impact
            <i class="fas fa-star text-violet"></i> Future Leaders
            <i class="fas fa-hammer text-violet"></i> Community Builders
            <i class="fas fa-sync text-violet"></i> Lasting Change
        </span>
        <?php endfor; ?>
    </div>
</div>

<!-- Section 1: About/Mission -->
<section class="py-20 md:py-40 bg-white relative overflow-hidden" id="about">
    <div class="max-w-7xl mx-auto px-6 grid lg:grid-cols-2 gap-20 md:gap-32 items-center">
        <div class="relative">
            <div class="aspect-square rounded-premium overflow-hidden shadow-evenza group">
                <img src="assets/img/bg/bg-1.jpg" alt="IFC Branding" class="w-full h-full object-cover scale-110 group-hover:scale-100 transition-transform duration-1000">
                <div class="absolute inset-0 bg-indigo/20 mix-blend-multiply"></div>
            </div>
        </div>

        <div class="space-y-8 md:space-y-12 pr-0 lg:pr-10">
            <div>
                    <span class="text-indigo text-[9px] font-black uppercase tracking-[0.5em] mb-2 block">Event Details</span>
                    <h2 class="text-xl md:text-3xl lg:text-4xl text-midnight font-heading font-black tracking-tighter leading-[0.9] uppercase  mb-2">
                        Mark Your <span class="text-indigo">Calendar</span>
                    </h2>
                    <div class="font-heading font-black text-xl text-midnight/20 mb-2 tracking-[0.2em] uppercase ">July 2026</div>
                    <p class="text-midnight/40 font-body text-base md:text-lg leading-relaxed mb-2">
                        A global gathering for leaders and visionaries to receive clarity, strategy, and direction for the future of their ministry and business.
                    </p>
            </div>

            <!-- Tabbed Interface Stub -->
            <div class="space-y-8 md:space-y-10">
                <div class="flex flex-wrap gap-4 border-b border-indigo/10 pb-2">
                    <button class="px-6 md:px-8 py-3 bg-indigo text-white rounded-[4px] text-[9px] md:text-[10px] font-black uppercase tracking-widest transition-all">Our Mandate</button>
                    <button class="px-6 md:px-8 py-3 bg-mist/50 text-indigo/40 rounded-[4px] text-[9px] md:text-[10px] font-black uppercase tracking-widest hover:bg-mist transition-all transition-all">Prophetic atmosphere</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 md:gap-10">
                    <div class="flex items-start gap-6">
                        <div class="w-12 h-12 md:w-14 md:h-14 rounded-premium bg-indigo/10 flex items-center justify-center text-indigo shrink-0 shadow-sm"><i class="fas fa-anchor"></i></div>
                        <div>
                            <h5 class="font-bold text-midnight text-sm uppercase mb-2">360° Dissection</h5>
                            <p class="text-[11px] text-midnight/40 leading-relaxed">Dissecting the scope of ministry in the 21st century.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-6">
                        <div class="w-12 h-12 md:w-14 md:h-14 rounded-premium bg-indigo/10 flex items-center justify-center text-indigo shrink-0 shadow-sm"><i class="fas fa-fire"></i></div>
                        <div>
                            <h5 class="font-bold text-midnight text-sm uppercase mb-2">Marketplace Leadership</h5>
                            <p class="text-[11px] text-midnight/40 leading-relaxed">Rising builders who refuse to dilute the mandate.</p>
                        </div>
                    </div>
                </div>
                <a href="registration.php" class="evenza-btn !px-10 md:!px-12 !py-4 md:!py-5 !rounded-[4px] inline-block">Registration Now</a>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Convener Spotlight -->
<section class="py-20 md:py-32 bg-midnight relative overflow-hidden" id="convener">
    <div class="absolute inset-0 z-0">
        <img src="assets/img/slider/hero-bg.jpg" class="w-full h-full object-cover opacity-20 grayscale brightness-75" alt="Convener Background">
    </div>
    
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid lg:grid-cols-2 gap-20 md:gap-24 items-center">
            <div class="space-y-8 md:space-y-10 order-2 lg:order-1">
                <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] block">The Convener's Note</span>
                <h2 class="text-2xl md:text-3xl text-white font-heading font-black leading-tight tracking-tighter">IFC is not just a meeting, it is a <br><span class="text-indigo">Generational Encounter.</span></h2>
                
                <div class="space-y-6 text-white/60 text-base md:text-lg font-light leading-relaxed">
                    <p>"International Founders Conference is the birthing place of giants and the takeover generation. In an age where truth is being tailored, God is raising those who will forge ahead with unwavering conviction."</p>
                    <p>"Founders come with questions and return with clarity. It is the only conference that attends to the bespoke and tailored needs of founders carrying territorial mandates."</p>
                </div>

                <div class="flex items-center gap-6 pt-8 border-t border-white/10">
                    <div class="w-16 h-16 md:w-20 md:h-20 rounded-premium border-2 border-indigo/20 p-2">
                        <img src="assets/img/bg/pastorkk.jpg" class="w-full h-full object-cover rounded-premium" alt="Pst Korede Komaiya">
                    </div>
                    <div>
                        <h4 class="text-white font-heading font-black text-lg md:text-xl uppercase tracking-tighter">Pst. Korede Komaiya</h4>
                        <p class="text-indigo text-[10px] uppercase font-black tracking-widest mt-2">Convener, IFC 2026</p>
                    </div>
                </div>
            </div>

            <div class="relative group order-1 lg:order-2">
                <div class="aspect-[3/4] rounded-premium overflow-hidden border border-white/10 shadow-2xl">
                    <img src="assets/img/bg/pastorkk.jpg" class="w-full h-full object-cover group-hover:scale-105 transition-all duration-1000" alt="Convener Portrait">
                    <div class="absolute inset-0 bg-gradient-to-t from-midnight/40 via-transparent to-transparent"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- [SECTION 03] Kingdom Generals: Apostolic Speaker Roster -->
<section class="py-20 md:py-32 bg-white overflow-hidden" id="speakers">
    <div class="mb-16 md:mb-24 text-center">
        <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-6 block">Kingdom Generals</span>
        <h2 class="text-3xl md:text-5xl text-midnight font-heading font-black tracking-tighter uppercase">Impartation from Global <br><span class="text-indigo">Apostolic Leaders</span></h2>
    </div>

    <?php include "includes/data_speakers.php"; ?>
    
    <div class="relative space-y-12">
        <!-- Masking Gradients -->
        <div class="absolute inset-y-0 left-0 w-20 md:w-40 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
        <div class="absolute inset-y-0 right-0 w-20 md:w-40 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>

        <!-- Mobile Scroll Guide Overlay -->
        <div id="mobile-scroll-guide" class="md:hidden absolute inset-0 z-20 flex items-center justify-center pointer-events-none transition-opacity duration-700 opacity-0">
            <div class="bg-midnight/60 backdrop-blur-md px-6 py-4 rounded-full border border-white/20 shadow-2xl flex items-center gap-4 animate-bounce">
                <i class="fas fa-arrow-left-long text-white/40 text-xs"></i>
                <span class="text-white text-[10px] font-black uppercase tracking-[0.2em]">Scroll / Slide Left or Right</span>
                <i class="fas fa-arrow-right-long text-white/40 text-xs"></i>
            </div>
        </div>

        <!-- Row 1: Move Left (First 6) -->
        <div id="scroll-row-1" class="overflow-x-auto scrollbar-hide md:overflow-visible pb-4 md:pb-0">
            <div class="flex gap-0 md:animate-slider-x-slow whitespace-nowrap items-start">
            <?php 
            $row1 = array_slice($speakers, 0, 6);
            $loopRow1 = array_merge($row1, $row1, $row1);
            foreach($loopRow1 as $s): 
            ?>
            <div class="w-[260px] md:w-[300px] shrink-0 group cursor-pointer" onclick="openSpeaker(<?php echo htmlspecialchars(json_encode($s)); ?>)">
                <div class="aspect-[3/4] overflow-hidden bg-slate-50 relative mb-8 shadow-evenza transition-transform duration-500 group-hover:scale-[1.02] rounded-none">
                    <img src="<?php echo $s['image']; ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" onerror="this.src='https://via.placeholder.com/600x800'">
                    <div class="absolute inset-0 bg-indigo/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="bg-indigo text-white text-[9px] font-black uppercase tracking-widest px-4 py-2 translate-y-4 group-hover:translate-y-0 transition-all">View Info</span>
                    </div>
                </div>
                <div class="px-4 text-center">
                    <h4 class="text-lg md:text-xl font-heading font-black text-midnight mb-1 truncate whitespace-normal"><?php echo $s['name']; ?></h4>
                    <p class="text-[8px] md:text-[9px] font-black text-indigo uppercase tracking-[0.2em] whitespace-normal"><?php echo $s['ministry']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

        <!-- Row 2: Move Right (Balance) -->
        <div id="scroll-row-2" class="overflow-x-auto scrollbar-hide md:overflow-visible pb-4 md:pb-0">
            <div class="flex gap-0 md:animate-slider-x-slow-reverse whitespace-nowrap items-start">
            <?php 
            $row2 = array_slice($speakers, 6);
            $loopRow2 = array_merge($row2, $row2, $row2);
            foreach($loopRow2 as $s): 
            ?>
            <div class="w-[260px] md:w-[300px] shrink-0 group cursor-pointer" onclick="openSpeaker(<?php echo htmlspecialchars(json_encode($s)); ?>)">
                <div class="aspect-[3/4] overflow-hidden bg-slate-50 relative mb-8 shadow-evenza transition-transform duration-500 group-hover:scale-[1.02] rounded-none">
                    <img src="<?php echo $s['image']; ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" onerror="this.src='https://via.placeholder.com/600x800'">
                    <div class="absolute inset-0 bg-indigo/10 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                        <span class="bg-indigo text-white text-[9px] font-black uppercase tracking-widest px-4 py-2 translate-y-4 group-hover:translate-y-0 transition-all">View Info</span>
                    </div>
                </div>
                <div class="px-4 text-center">
                    <h4 class="text-lg md:text-xl font-heading font-black text-midnight mb-1 truncate whitespace-normal"><?php echo $s['name']; ?></h4>
                    <p class="text-[8px] md:text-[9px] font-black text-indigo uppercase tracking-[0.2em] whitespace-normal"><?php echo $s['ministry']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    </div>

    <!-- Hidden Speaker Detail Area (Initially Not Visible) -->
    <div id="speakerDetail" class="max-h-0 opacity-0 overflow-hidden transition-all duration-700 ease-in-out bg-slate-50 border-t border-indigo/5">
        <div class="max-w-7xl mx-auto px-6 py-20">
            <div class="grid lg:grid-cols-2 gap-20 items-center">
                <div class="relative">
                    <div class="aspect-square overflow-hidden border-8 border-white shadow-evenza bg-white">
                        <img id="detailImg" src="" class="w-full h-full object-contain" alt="Speaker Detail">
                    </div>
                    <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-grad-evenza rounded-full blur-3xl opacity-20"></div>
                </div>
                <div class="space-y-10">
                    <div>
                        <span id="detailMinistry" class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-4 block"></span>
                        <h2 id="detailName" class="text-4xl md:text-6xl text-midnight font-heading font-black tracking-tighter uppercase leading-tight mb-8"></h2>
                        <div class="h-1 w-20 bg-indigo mb-10"></div>
                        <p id="detailBio" class="text-midnight/60 text-lg md:text-xl font-light leading-relaxed" style="white-space: pre-line;"></p>
                    </div>
                    <button onclick="closeSpeakerDetail()" class="text-[10px] font-black uppercase tracking-[0.4em] text-midnight/40 hover:text-indigo transition-all flex items-center gap-4">
                        <i class="fas fa-xmark"></i> Close Info
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function openSpeaker(speaker) {
        document.getElementById('detailName').innerText = speaker.name;
        document.getElementById('detailMinistry').innerText = speaker.ministry;
        document.getElementById('detailBio').innerText = speaker.bio;
        document.getElementById('detailImg').src = speaker.image;
        
        const detail = document.getElementById('speakerDetail');
        detail.classList.remove('max-h-0', 'opacity-0');
        detail.classList.add('max-h-[2000px]', 'opacity-100');
        
        // Smooth scroll to the detail section
        setTimeout(() => {
            detail.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 100);
    }

    function closeSpeakerDetail() {
        const detail = document.getElementById('speakerDetail');
        detail.classList.remove('max-h-[2000px]', 'opacity-100');
        detail.classList.add('max-h-0', 'opacity-0');
    }

    // Manual Infinite Scroll Logic for Mobile
    function initManualInfiniteScroll(containerId) {
        const container = document.getElementById(containerId);
        if (!container) return;

        const isMobile = () => window.innerWidth < 768;
        
        // Initial centering (start in the second set)
        const centerPos = () => {
            if (isMobile()) {
                container.scrollLeft = container.scrollWidth / 3;
            }
        };
        
        window.addEventListener('load', centerPos);
        window.addEventListener('resize', centerPos);
        centerPos();

        container.addEventListener('scroll', () => {
            if (!isMobile()) return;

            const scrollWidth = container.scrollWidth;
            const clientWidth = container.clientWidth;
            const singleSetWidth = Math.round(scrollWidth / 3);
            const scrollLeft = container.scrollLeft;
            const maxScroll = scrollWidth - clientWidth;

            // Edge-Detection Snapping: Only jump when hitting the physical boundaries.
            // This ensures the user 'gets to the end' of the runway before the silent loop reset.
            if (scrollLeft >= maxScroll - 20) {
                container.style.scrollBehavior = 'auto';
                container.scrollLeft = scrollLeft - singleSetWidth;
            } 
            else if (scrollLeft <= 20) {
                container.style.scrollBehavior = 'auto';
                container.scrollLeft = scrollLeft + singleSetWidth;
            }
        });
    }

    initManualInfiniteScroll('scroll-row-1');
    initManualInfiniteScroll('scroll-row-2');
    initManualInfiniteScroll('scroll-row-hotels');

    // Hotel Navigation Logic
    function scrollHotels(direction) {
        const container = document.getElementById('scroll-row-hotels');
        const scrollAmount = 350; 
        
        // Pause the auto-animation if requested to allow manual control
        const flexBox = container.querySelector('.flex');
        if (flexBox) flexBox.style.animationPlayState = 'paused';

        if (direction === 'left') {
            container.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
        } else {
            container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
        }
    }

    // Mobile Guide Dismissal (Timer + Interaction)
    const guide = document.getElementById('mobile-scroll-guide');
    const speakersSection = document.getElementById('speakers');
    const guideDuration = 5000; // Reset to 5s as per local state

    const dismissGuide = () => {
        if (guide && !guide.classList.contains('opacity-0')) {
            guide.classList.add('opacity-0');
            setTimeout(() => { if(guide.parentNode) guide.remove(); }, 1000);
            document.getElementById('scroll-row-1')?.removeEventListener('scroll', dismissGuide);
            document.getElementById('scroll-row-2')?.removeEventListener('scroll', dismissGuide);
        }
    };

    // Intersection Observer: Only show and start timer when section is reached
    if (guide && speakersSection && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Show guide (Fade in)
                    guide.classList.remove('opacity-0');
                    guide.classList.add('opacity-100');
                    
                    // Start auto-dismiss timer AFTER it enters view
                    setTimeout(dismissGuide, guideDuration);
                    
                    // Stop watching once shown
                    observer.unobserve(speakersSection);
                }
            });
        }, { threshold: 0.3 }); // Trigger when 30% visible

        observer.observe(speakersSection);
    }

    // Interaction dismissal
    document.getElementById('scroll-row-1')?.addEventListener('scroll', dismissGuide, { passive: true });
    document.getElementById('scroll-row-2')?.addEventListener('scroll', dismissGuide, { passive: true });
</script>

<!-- [SECTION 04] Core Mandate: Feature Matrix -->
<section class="py-20 md:py-32 bg-slate-50 relative overflow-hidden" id="about">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-16 md:mb-24 text-center">
            <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-4 md:mb-6 block">Strategic Impartation</span>
            <h2 class="text-3xl md:text-5xl text-midnight font-heading font-black tracking-tighter leading-tight md:leading-none uppercase">High-voltage encounter for <br><span class="text-indigo">Territorial Pioneers</span></h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12">
            <?php
            $pillars = [
                ['icon' => 'vault', 'title' => 'Supernatural Finance', 'desc' => "Deep revelation in kingdom-driven resource management and wealth."],
                ['icon' => 'diagram-project', 'title' => 'Strategic Succession', 'desc' => "Blueprints for legacy, unwavering loyalty, and generational transition."],
                ['icon' => 'ranking-star', 'title' => 'Growth Barriers', 'desc' => "Shattering conventional limits through apostolic strategies and speed."],
                ['icon' => 'compass', 'title' => 'Clarity & Direction', 'desc' => "Founders come with questions and return with divine blueprints."]
            ];
            foreach($pillars as $p):
            ?>
            <div class="p-8 md:p-12 glass-card hover:bg-indigo hover:translate-y-[-10px] transition-all duration-500 group">
                <div class="w-14 md:w-16 h-14 md:h-16 bg-indigo/10 text-indigo rounded-premium flex items-center justify-center text-xl md:text-2xl mb-8 md:mb-10 group-hover:bg-white group-hover:text-indigo transition-colors shadow-sm">
                    <i class="fas fa-<?php echo $p['icon']; ?>"></i>
                </div>
                <h3 class="text-xl md:text-2xl text-midnight font-heading font-black mb-4 md:mb-6 group-hover:text-white transition-colors uppercase"><?php echo $p['title']; ?></h3>
                <p class="text-midnight/40 text-[13px] md:text-sm leading-relaxed mb-8 group-hover:text-white/60 transition-colors font-light"><?php echo $p['desc']; ?></p>
                <a href="registration.php" class="text-[10px] font-black uppercase tracking-[0.2em] text-indigo group-hover:text-white flex items-center gap-3">Join The Mandate <i class="fas fa-arrow-right-long text-[8px]"></i></a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- Section Expansion: Global Impact (Marketplace & Governance) -->
<section class="py-20 md:py-40 bg-midnight relative overflow-hidden" id="insurgency">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="grid lg:grid-cols-2 gap-20 md:gap-32 items-center">
            <div>
                <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-6 block">Beyond The Walls</span>
                <h2 class="text-4xl md:text-6xl text-white font-heading font-black tracking-tighter leading-tight mb-10">A Kingdom <span class="text-indigo">Insurgency</span></h2>
                <p class="text-white/40 text-lg md:text-xl font-light leading-relaxed mb-12">
                    Ministry is no longer confined to the four walls. Governance, Marketplace Moguls, and Apostolic Architects converge here to receive Kingdom strategies that invade, influence, and institutionalize.
                </p>
                <div class="space-y-6">
                    <div class="flex items-center gap-6 p-6 rounded-premium border border-white/5 bg-white/5 backdrop-blur-md">
                        <div class="w-12 h-12 rounded-premium bg-indigo/20 flex items-center justify-center text-indigo"><i class="fas fa-chess-knight"></i></div>
                        <span class="text-white text-xs uppercase font-black tracking-widest">Marketplace Reformers</span>
                    </div>
                    <div class="flex items-center gap-6 p-6 rounded-premium border border-white/5 bg-white/5 backdrop-blur-md">
                        <div class="w-12 h-12 rounded-premium bg-violet/20 flex items-center justify-center text-violet"><i class="fas fa-landmark"></i></div>
                        <span class="text-white text-xs uppercase font-black tracking-widest">Governance & Leadership</span>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-square rounded-premium overflow-hidden border border-white/10 group">
                    <img src="assets/img/slider/hero-bg-2.jpg" class="w-full h-full object-cover opacity-60 group-hover:scale-105 transition-all duration-1000" alt="Insurgency">
                </div>
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-grad-evenza rounded-full blur-3xl opacity-20"></div>
            </div>
        </div>
    </div>
</section>

<!-- Section Expansion: Winning Conversations (Q&A / Clarity) -->
<section class="py-20 md:py-40 bg-white overflow-hidden" id="clarity">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-6 block">Apostolic Precision</span>
            <h2 class="text-4xl md:text-6xl text-midnight font-heading font-black tracking-tighter mb-12">Winning Conversations:<br><span class="text-indigo">Decoding Your Burdens</span></h2>
            
            <div class="relative p-12 md:p-20 bg-slate-50 rounded-premium border border-indigo/5 shadow-evenza">
                <i class="fas fa-quote-left text-indigo text-5xl md:text-7xl opacity-5 absolute top-10 left-10"></i>
                <p class="text-midnight/60 text-xl md:text-2xl font-light italic leading-relaxed relative z-10">
                    "These were not ordinary answers, they were prophetic downloads, heaven-crafted and tailor-made for those navigating the complex tensions of ministry, purpose, leadership, and legacy."
                </p>
                <div class="mt-12 flex justify-center gap-8">
                    <div class="text-[10px] font-black uppercase tracking-widest text-midnight/40 flex items-center gap-2"><i class="fas fa-circle text-[6px] text-indigo"></i> Prophetic Clarity</div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-midnight/40 flex items-center gap-2"><i class="fas fa-circle text-[6px] text-violet"></i> Strategic Fire</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Expansion: Global Impact (33+ Languages) -->
<section class="py-20 md:py-32 bg-indigo relative overflow-hidden" id="global-impact">
    <div class="absolute inset-0 bg-grad-evenza opacity-90"></div>
    <div class="max-w-7xl mx-auto px-6 relative z-10 grid lg:grid-cols-2 gap-20 items-center">
        <div class="text-center lg:text-left">
            <h2 class="text-5xl md:text-8xl text-white font-heading font-black tracking-tighter uppercase leading-[0.9]">Global <br>Pivot.</h2>
            <p class="text-white/80 text-lg md:text-xl font-light mt-8 max-w-xl mx-auto lg:mx-0">
                A generational shift translated into 33+ languages with global media coverage. Stepping into geographic territories beyond borders.
            </p>
        </div>
        <div class="grid grid-cols-2 gap-8 md:gap-12">
            <div class="p-10 bg-white/10 backdrop-blur-xl rounded-premium border border-white/10 flex flex-col items-center justify-center">
                <span class="text-5xl md:text-7xl font-heading font-black text-white mb-4">33+</span>
                <span class="text-[10px] font-black text-white/60 uppercase tracking-widest">Languages</span>
            </div>
            <div class="p-10 bg-white/10 backdrop-blur-xl rounded-premium border border-white/10 flex flex-col items-center justify-center">
                <span class="text-5xl md:text-7xl font-heading font-black text-white mb-4">∞</span>
                <span class="text-[10px] font-black text-white/60 uppercase tracking-widest">Generational Shift</span>
            </div>
        </div>
    </div>
</section>

<!-- [SECTION 05] Strategic Roadmap: Conference Schedule -->
<section class="py-20 md:py-40 bg-white overflow-hidden" id="schedule">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-16 md:mb-32 text-center">
            <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-4 md:mb-6 block">The Timeline</span>
            <h2 class="text-4xl md:text-6xl text-midnight font-heading font-black tracking-tighter leading-tight md:leading-none">Prepare with Intention: <br><span class="text-indigo">Daily Schedule</span></h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-10">
            <?php
            $schedule = [
                ['day' => 'Mon, 13th July', 'time' => '4 PM', 'title' => 'The Convergence', 'desc' => 'Birthing Place Opening.'],
                ['day' => 'Tue, 14th July', 'time' => '8 AM & 4 PM', 'title' => 'Syndicate Session', 'desc' => 'Practical Ministry Ropes.'],
                ['day' => 'Wed, 15th July', 'time' => '8 AM & 4 PM', 'title' => 'Fresh Fire Service', 'desc' => 'Supernatural Impartation.'],
                ['day' => 'Thu, 16th July', 'time' => '8 AM & 4 PM', 'title' => 'Final Impartation', 'desc' => 'Territorial Commissioning.']
            ];
            foreach($schedule as $item):
            ?>
            <div class="p-8 md:p-10 border border-indigo/10 rounded-premium hover:border-indigo transition-all group bg-white">
                <span class="text-[9px] md:text-[10px] font-black text-indigo uppercase tracking-[0.3em] block mb-6"><?php echo $item['day']; ?></span>
                <h4 class="text-lg md:text-xl font-heading font-black text-midnight mb-4"><?php echo $item['title']; ?></h4>
                <p class="text-midnight/40 text-[13px] md:text-sm mb-6"><?php echo $item['desc']; ?></p>
                <div class="bg-indigo/5 px-6 py-3 rounded-premium inline-block">
                    <span class="text-[10px] font-black text-indigo uppercase tracking-widest"><?php echo $item['time']; ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Section Expansion: Dreamland Dedication (Announcement) - REPOSITIONED -->
<section class="relative py-32 md:py-48 overflow-hidden">
    <div class="absolute inset-0 z-0 bg-midnight">
        <div class="absolute inset-0 bg-gradient-to-b from-midnight/60 via-midnight/30 to-midnight/60"></div>
    </div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="max-w-3xl">
            <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-6 block">A Prophetic Milestone</span>
            <h2 class="text-4xl md:text-7xl text-white font-heading font-black tracking-tighter leading-[0.9] uppercase mb-8">
                The Dedication of <br><span class="text-indigo">Dreamland</span>
            </h2>
            <p class="text-white/60 text-lg md:text-xl font-light leading-relaxed mb-12">
                Witness the consecration of the apostolic headquarters—Dreamland, Master's City. A territorial anchor for the takeover generation.
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Dedication Card -->
                <div class="p-8 bg-white/5 backdrop-blur-xl border border-white/10 rounded-premium group hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-full bg-indigo/20 flex items-center justify-center text-indigo group-hover:bg-indigo group-hover:text-white transition-all">
                            <i class="fas fa-church"></i>
                        </div>
                        <span class="text-white/40 text-[9px] font-black uppercase tracking-widest">Dedication Service</span>
                    </div>
                    <h4 class="text-white text-xl font-heading font-black uppercase tracking-tight mb-2">Friday, 17th July</h4>
                    <p class="text-indigo text-xs font-black uppercase tracking-widest">11:00 AM Prompt</p>
                </div>

                <!-- Thanksgiving Card -->
                <div class="p-8 bg-white/5 backdrop-blur-xl border border-white/10 rounded-premium group hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 rounded-full bg-violet/20 flex items-center justify-center text-violet group-hover:bg-violet group-hover:text-white transition-all">
                            <i class="fas fa-hands-praying"></i>
                        </div>
                        <span class="text-white/40 text-[9px] font-black uppercase tracking-widest">Thanksgiving Service</span>
                    </div>
                    <h4 class="text-white text-xl font-heading font-black uppercase tracking-tight mb-2">Sunday, 19th July</h4>
                    <p class="text-indigo text-xs font-black uppercase tracking-widest">7:00 AM & 9:00 AM</p>
                </div>
            </div>

            <div class="mt-16">
                <div class="inline-flex items-center gap-4 px-6 py-3 bg-white/5 border border-white/10 rounded-full">
                    <i class="fas fa-location-dot text-indigo text-sm"></i>
                    <span class="text-white/60 text-[10px] font-black uppercase tracking-[0.2em]">Master’s City, KM 3 Refinery Road, Effurun</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- [SECTION 06] Global Lodging: Partner Accommodations -->
<section class="py-20 md:py-32 bg-slate-50 relative overflow-hidden" id="lodging">
    <div class="max-w-7xl mx-auto px-6">
        <div class="mb-16 md:mb-24 text-center">
            <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-6 block">Hotel Reservations</span>
            <h2 class="text-3xl md:text-5xl text-midnight font-heading font-black tracking-tighter leading-tight uppercase">Strategic Hotel Reservations for <br><span class="text-indigo">IFC 2026 Delegates</span></h2>
        </div>

        <div class="relative group/hotels">
            <!-- Navigation Arrows -->
            <button onclick="scrollHotels('left')" class="absolute left-4 top-1/2 -translate-y-1/2 z-30 w-12 h-12 bg-white/90 backdrop-blur-md rounded-full shadow-2xl flex items-center justify-center text-midnight hover:bg-indigo hover:text-white transition-all opacity-0 group-hover/hotels:opacity-100 hidden md:flex">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button onclick="scrollHotels('right')" class="absolute right-4 top-1/2 -translate-y-1/2 z-30 w-12 h-12 bg-white/90 backdrop-blur-md rounded-full shadow-2xl flex items-center justify-center text-midnight hover:bg-indigo hover:text-white transition-all opacity-0 group-hover/hotels:opacity-100 hidden md:flex">
                <i class="fas fa-chevron-right"></i>
            </button>

            <div id="scroll-row-hotels" class="overflow-x-auto scrollbar-hide md:overflow-visible pb-12 md:pb-0 scroll-smooth">
                <div class="flex gap-10 md:animate-hotel-slider whitespace-nowrap items-start">
                <?php
                include "includes/data_hotels.php";
                // Tripled buffer for 'Ghost Loop' mathematical infinity
                $loopHotels = array_merge($hotels, $hotels, $hotels);
                foreach($loopHotels as $h):
                ?>
                <div class="w-[280px] md:w-[320px] shrink-0 group cursor-pointer inline-block whitespace-normal">
                    <div class="aspect-square rounded-[8px] overflow-hidden mb-8 relative shadow-evenza">
                        <img src="<?php echo $h['local_image']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" onerror="this.src='https://via.placeholder.com/600x600?text=Hotel+Image'">
                    </div>
                    <div class="space-y-4 px-2">
                        <h4 class="text-midnight font-heading font-black text-lg uppercase tracking-tighter truncate"><?php echo $h['hotel_name']; ?></h4>
                        <p class="text-midnight/40 text-[10px] font-black uppercase tracking-widest leading-relaxed flex items-center gap-2">
                            <i class="fas fa-location-dot text-indigo"></i> <?php echo shortened($h['hotel_address'], 4); ?>
                        </p>
                        <div class="pt-6">
                            <a href="<?php echo $h['hotel_website']; ?>" target="_blank" class="evenza-btn w-full !bg-indigo !px-8 !py-5 !text-[10px] !rounded-[4px] shadow-lg shadow-indigo/20 !text-white flex justify-between items-center hover:bg-midnight transition-all uppercase tracking-[0.2em] font-black">
                                <span>Start Booking</span> <i class="fas fa-arrow-right-long text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- [SECTION 02] Reflections: Pioneer Testimonials -->
<section class="py-20 md:py-32 bg-midnight relative overflow-hidden" id="testimonials">
    <div class="max-w-7xl mx-auto px-6 relative z-10">
        <div class="text-center mb-16 md:mb-32">
            <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-4 md:mb-6 block">Reflections</span>
            <h2 class="text-4xl md:text-6xl text-white font-heading font-black tracking-tighter">Voice of the <br><span class="text-indigo">Pioneer Gentry</span></h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
            <?php
            $feedbacks = [
                "A mind-blowing, expository, and re-positioning session. Every founder learned the true foundation secrets.",
                "Charismatic element at its peak. Secrets of being a successful founder shared without dilution.",
                "Literal blueprints of everything needed to get results. Openness and desire to see everyone succeed."
            ];
            foreach($feedbacks as $f):
            ?>
            <div class="p-8 md:p-12 bg-white/5 border border-white/10 rounded-premium backdrop-blur-xl">
                <i class="fas fa-quote-left text-indigo text-xl md:text-2xl mb-6 md:mb-8 opacity-40"></i>
                <p class="text-white/80 text-base md:text-lg font-light italic leading-relaxed mb-6 md:mb-8">"<?php echo $f; ?>"</p>
                <div class="h-1 w-12 bg-indigo"></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Section 8: FAQ Section -->
<section class="py-20 md:py-40 bg-white overflow-hidden" id="faq">
    <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-16 md:mb-24">
            <span class="text-indigo text-[10px] font-black uppercase tracking-[0.4em] mb-4 md:mb-6 block">Clarity & Support</span>
            <h2 class="text-4xl md:text-5xl font-heading font-black text-midnight uppercase tracking-tighter">Frequently Asked Questions</h2>
            <p class="mt-8 text-midnight/40 max-w-2xl mx-auto text-sm leading-relaxed">Everything you need to know about the IFC 2026 conference. If you have any other questions, feel free to use our AI Assistant or contact support.</p>
        </div>

        <div class="space-y-4 md:space-y-6">
            <?php
            $faqs = [
                ['q' => 'Who should attend IFC 2026?', 'a' => 'This event is designed for ministry founders, business leaders, entrepreneurs, and anyone looking for clear direction for their future.'],
                ['q' => 'How do I register for the event?', 'a' => 'You can register directly through our online registration form. Once completed, you will receive a unique Participant ID.'],
                ['q' => 'Where is the conference being held?', 'a' => 'The conference will take place at The Master\'s City. Detailed location information will be sent to all registered participants.'],
                ['q' => 'How do I get my Attendance Pass?', 'a' => 'After successful registration, your Attendance Pass will be generated. You should save this pass (or its QR code) to present at the venue entrance.'],
                ['q' => 'Are there sessions for business leaders?', 'a' => 'Yes, IFC 2026 includes dedicated sessions for marketplace leadership, business strategy, and professional growth.'],
                ['q' => 'Is there a fee for registration?', 'a' => 'No, registration for IFC 2026 is completely free for all participants.'],
                ['q' => 'Is accommodation provided?', 'a' => 'Participants are responsible for their own accommodation, but we have partnered with local hotels to provide recommended options near the venue.'],
                ['q' => 'Who can I contact for more help?', 'a' => 'You can use our AI support chat on the website for immediate answers, or visit the contact page for administrative support.']
            ];
            foreach($faqs as $f):
            ?>
            <div class="p-6 md:p-8 border border-indigo/10 rounded-premium group hover:border-indigo transition-all cursor-pointer bg-slate-50/50">
                <h4 class="text-base md:text-lg font-black text-midnight uppercase tracking-tight flex items-center justify-between">
                    <?php echo $f['q']; ?>
                    <i class="fas fa-plus text-[10px] text-indigo/20 group-hover:rotate-45 transition-all"></i>
                </h4>
                <p class="mt-4 md:mt-6 text-midnight/40 text-xs md:text-sm leading-relaxed hidden group-hover:block transition-all"><?php echo $f['a']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
    // Countdown Logic
    const targetDate = new Date("July 13, 2026 16:00:00").getTime();
    function updateCountdown() {
        const now = new Date().getTime();
        const gap = targetDate - now;
        const second = 1000; const minute = second * 60; const hour = minute * 60; const day = hour * 24;
        const d = gap > 0 ? Math.floor(gap / day) : 0;
        const h = gap > 0 ? Math.floor((gap % day) / hour) : 0;
        const m = gap > 0 ? Math.floor((gap % hour) / minute) : 0;
        const s = gap > 0 ? Math.floor((gap % minute) / second) : 0;
        document.getElementById("days").innerText = d < 10 ? '0'+d : d;
        document.getElementById("hours").innerText = h < 10 ? '0'+h : h;
        document.getElementById("minutes").innerText = m < 10 ? '0'+m : m;
        document.getElementById("seconds").innerText = s < 10 ? '0'+s : s;
    }
    setInterval(updateCountdown, 1000); updateCountdown();

    // Background Slider Logic
    let currentSlide = 0;
    const sliderContainer = document.getElementById('hero-slider');
    const slides = sliderContainer ? sliderContainer.querySelectorAll('[data-slide]') : [];
    function nextSlide() {
        if (!slides.length) return;
        slides[currentSlide].classList.remove('opacity-100');
        slides[currentSlide].classList.add('opacity-0');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.remove('opacity-0');
        slides[currentSlide].classList.add('opacity-100');
    }
    if (slides.length) setInterval(nextSlide, 5000);

    // Typing Effect Logic
    const typingText = document.getElementById('typing-text');
    const phrases = [
        "Birthing place of giants and the takeover generation.",
        "A generational encounter for alignment and direction.",
        "Kingdom giants will emerge and vision will receive structure.",
        "Building global ministry and breaking every growth barrier."
    ];
    let phraseIdx = 0;
    let charIdx = 0;
    let isDeleting = false;
    let typeSpeed = 100;

    function type() {
        if (!typingText) return;
        const currentPhrase = phrases[phraseIdx];
        if (isDeleting) {
            typingText.textContent = currentPhrase.substring(0, charIdx - 1);
            charIdx--;
            typeSpeed = 50;
        } else {
            typingText.textContent = currentPhrase.substring(0, charIdx + 1);
            charIdx++;
            typeSpeed = 100;
        }

        if (!isDeleting && charIdx === currentPhrase.length) {
            isDeleting = true;
            typeSpeed = 2000;
        } else if (isDeleting && charIdx === 0) {
            isDeleting = false;
            phraseIdx = (phraseIdx + 1) % phrases.length;
            typeSpeed = 500;
        }

        setTimeout(type, typeSpeed);
    }
    if (typingText) type();

    // Vision Modal Logic
    function openVisionModal() {
        const modal = document.getElementById('visionModal');
        const iframe = document.getElementById('visionVideo');
        iframe.src = "https://www.youtube.com/embed/i7lYxQw2yc0?autoplay=1";
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.querySelector('.modal-content').classList.remove('scale-95', 'opacity-0');
            modal.querySelector('.modal-content').classList.add('scale-100', 'opacity-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function closeVisionModal() {
        const modal = document.getElementById('visionModal');
        const iframe = document.getElementById('visionVideo');
        modal.querySelector('.modal-content').classList.remove('scale-100', 'opacity-100');
        modal.querySelector('.modal-content').classList.add('scale-95', 'opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
            iframe.src = "";
        }, 300);
        document.body.style.overflow = 'auto';
    }
</script>

<!-- Vision Modal Markup -->
<div id="visionModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4 md:p-10">
    <div class="absolute inset-0 bg-midnight/90 backdrop-blur-3xl" onclick="closeVisionModal()"></div>
    <div class="modal-content relative w-full max-w-5xl transform transition-all duration-300 scale-95 opacity-0">
        <button onclick="closeVisionModal()" class="absolute -top-12 right-0 text-white/40 hover:text-white flex items-center gap-3 text-[10px] font-black uppercase tracking-widest transition-all">
            Close Vision <i class="fas fa-xmark text-lg"></i>
        </button>
        <div class="aspect-video bg-black rounded-[4px] overflow-hidden shadow-2xl border border-white/10">
            <iframe id="visionVideo" class="w-full h-full" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>

<!-- [ARCHITECTURAL SCRIPTS] Home Page Engine -->
