<?php include "includes/header.php"; ?>

<!-- Redesigned Registration Hub: Split-Screen Architecture (Final Polish) -->
<section class="min-h-screen bg-slate-50 flex items-center justify-center pt-40 pb-20 px-6">
    <div class="max-w-6xl w-full bg-white rounded-[12px] shadow-evenza overflow-hidden flex flex-col lg:flex-row min-h-[850px] animate-fade-in border border-indigo/5">
        
        <!-- Left: Apostolic Sidebar (Patterned) -->
        <div class="w-full lg:w-[42%] bg-midnight relative overflow-hidden flex flex-col justify-between p-10 md:p-14 lg:p-16">
            <!-- Complex CSS Pattern (Arcs) -->
            <div class="absolute inset-0 pointer-events-none opacity-30">
                <div class="absolute top-[-10%] right-[-10%] w-[120%] h-[120%] bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-white/20 via-transparent to-transparent"></div>
                <!-- Intersecting Arcs -->
                <div class="absolute top-[20%] left-[-20%] w-[100%] h-[100%] border-[80px] border-white/10 rounded-full"></div>
                <div class="absolute bottom-[-10%] right-[-30%] w-[80%] h-[80%] border-[60px] border-white/10 rounded-full"></div>
            </div>

            <!-- Content Area -->
            <div class="mb-20">
                <span class="text-white/40 text-[9px] font-black uppercase tracking-[0.5em] mb-6 block leading-loose">The Takeover Generation</span>
                <h2 class="text-2xl md:text-3xl lg:text-4xl text-white font-heading font-black tracking-tighter leading-[0.9] uppercase ">
                    Territorial <br><span class="text-indigo">Enlargement</span>
                </h2>
                <div class="mt-8 flex items-center gap-3">
                    <div class="h-[1px] w-8 bg-indigo/30"></div>
                    <span class="text-white/40 text-[10px] font-black uppercase tracking-widest">July 13th – 16th, 2026</span>
                </div>
                <p class="text-white/40 font-body text-sm mt-10 leading-relaxed max-w-sm">
                    Strategic mobilization for founders seeking to institutionalize Kingdom impact across ministry, business, and governance.
                </p>
            </div>

            <style>
                .quote-container { transition: all 0.5s ease-in-out; }
                .quote-fade { opacity: 0; transform: translateY(10px); }
            </style>

            <div class="relative z-10 bg-white/5 backdrop-blur-xl p-8 rounded-[4px] border border-white/10 shadow-2xl overflow-hidden min-h-[300px] flex flex-col justify-between" id="quote-card">
                <div>
                    <div class="flex gap-1 mb-6">
                        <?php for($i=0; $i<5; $i++): ?>
                            <i class="fas fa-star text-[10px] text-white"></i>
                        <?php endfor; ?>
                    </div>
                    <div class="quote-container" id="quote-body">
                        <p class="text-white/80 text-sm font-light leading-relaxed mb-6 italic" id="quote-text">
                            "Baba was literally showing and sharing the blueprint of everything He is doing to get results. He literally taught us how to fish. Generational program!"
                        </p>
                    </div>
                </div>
                
                <div class="flex items-center justify-between pt-6 border-t border-white/5">
                    <div>
                        <h4 class="text-white text-xs font-black uppercase tracking-widest" id="quote-author">Pioneer Gentry</h4>
                        <p class="text-white/40 text-[9px] uppercase font-bold tracking-widest" id="quote-role">Conference Guest</p>
                    </div>
                    <div class="flex gap-4 text-white/40 text-xs">
                        <i class="fas fa-chevron-left hover:text-white transition-all cursor-pointer p-2" onclick="prevQuote()"></i>
                        <i class="fas fa-chevron-right hover:text-white transition-all cursor-pointer p-2" onclick="nextQuote()"></i>
                    </div>
                </div>
            </div>

            <script>
                const quotes = [
                    {
                        text: "Baba was literally showing and sharing the blueprint of everything He is doing to get results. He literally taught us how to fish. Generational program!",
                        author: "Pioneer Gentry",
                        role: "Conference Guest"
                    },
                    {
                        text: "A mind-blowing, expository, and re-positioning session. Every founder learned the true foundation secrets.",
                        author: "Global Participant",
                        role: "Apostolic Founder"
                    },
                    {
                        text: "Charismatic element at its peak. Secrets of being a successful founder shared without dilution.",
                        author: "Ministry Leader",
                        role: "IFC Delegate"
                    },
                    {
                        text: "Literal blueprints of everything needed to get results. Openness and desire to see everyone succeed.",
                        author: "Marketplace Giant",
                        role: "Strategic Partner"
                    }
                ];

                let currentQuoteIdx = 0;
                const quoteText = document.getElementById('quote-text');
                const quoteAuthor = document.getElementById('quote-author');
                const quoteRole = document.getElementById('quote-role');
                const quoteBody = document.getElementById('quote-body');

                function updateQuote(index) {
                    quoteBody.classList.add('quote-fade');
                    
                    setTimeout(() => {
                        quoteText.innerText = `"${quotes[index].text}"`;
                        quoteAuthor.innerText = quotes[index].author;
                        quoteRole.innerText = quotes[index].role;
                        quoteBody.classList.remove('quote-fade');
                    }, 300);
                }

                function nextQuote() {
                    currentQuoteIdx = (currentQuoteIdx + 1) % quotes.length;
                    updateQuote(currentQuoteIdx);
                }

                function prevQuote() {
                    currentQuoteIdx = (currentQuoteIdx - 1 + quotes.length) % quotes.length;
                    updateQuote(currentQuoteIdx);
                }

                // Auto-slide every 8 seconds
                setInterval(nextQuote, 8000);
            </script>
        </div>

        <!-- Right: Registration Form (White) -->
        <div class="bg-white px-8 md:px-20 py-24 flex flex-col justify-center relative overflow-hidden">
            <div class="max-w-xl w-full mx-auto relative z-10">
                <div class="mb-16">
                    <span class="text-indigo text-[9px] font-black uppercase tracking-[0.5em] mb-4 block">Section 01: Registration</span>
                    <h2 class="text-3xl md:text-4xl text-midnight font-heading font-black tracking-tighter uppercase leading-none">Enlarge Your <br><span class="text-indigo">Territory</span></h2>
                    <div class="h-1 w-20 bg-indigo mt-8"></div>
                </div>

                <div class="flex-grow">
                    <!-- React Registration Engine -->
                    <div id="registration-root"></div>
                </div>

                <div class="mt-12 text-center lg:text-left pt-8 border-t border-slate-50">
                    <p class="text-[9px] text-midnight/20 font-black uppercase tracking-[0.3em] leading-relaxed">
                        Secure Transmission 256-bit <i class="fas fa-shield-halved ml-2 opacity-30"></i>
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- React Registration Component -->
<script>
    window.REGISTRATION_ERROR = "<?php echo addslashes($_GET['error'] ?? ''); ?>";
</script>
<script src="assets/js/locationData.js"></script>
<script type="text/babel" src="assets/js/components/RegistrationForm.js"></script>

<?php include "includes/footer.php"; ?>
