<?php 
session_start();
require_once "dbconfig.php"; 

/** 
 * IFC 2026 - Manual Perimeter Search
 * Modernized Legacy 'verification.php'
 * Restricted to Authorized Scanners
 */

if (!isset($_SESSION['admin_authorized'])) {
    header("Location: status.php");
    exit();
}

include "includes/header.php"; 
?>

<section class="min-h-screen bg-slate-50 pt-40 pb-20 px-6">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-none shadow-2xl p-10 md:p-16 border border-indigo/10">
            <div class="text-indigo text-[10px] font-black uppercase tracking-[0.6em] mb-6 text-center">Admin Search Tool</div>
            <h2 class="text-3xl md:text-4xl text-midnight font-heading font-black tracking-tighter uppercase mb-6 text-center">Manual <br><span class="text-indigo">Participant Search</span></h2>
            <div class="h-1 w-20 bg-indigo mx-auto mb-16"></div>

            <div class="space-y-4">
                <label class="text-midnight/60 text-[9px] font-black uppercase tracking-[0.3em]">Authorized Manual Search</label>
                <div class="relative">
                    <input type="text" id="manual-search-input" placeholder="Enter Name, Organisation, Phone or Email..." 
                           class="w-full bg-slate-50 border-2 border-slate-100 py-5 px-8 text-midnight text-sm focus:border-indigo transition-all outline-none font-medium uppercase tracking-wider">
                    <div id="search-spinner" class="absolute right-6 top-1/2 -translate-y-1/2 hidden">
                        <i class="fas fa-circle-notch fa-spin text-indigo"></i>
                    </div>
                </div>
            </div>

            <div id="search-results" class="mt-16 space-y-6">
                <!-- Dynamic Results Stream -->
                <div class="text-center py-10 opacity-20">
                    <i class="fas fa-satellite-dish text-4xl mb-6"></i>
                    <p class="text-[9px] font-black uppercase tracking-widest">Awaiting sector input...</p>
                </div>
            </div>

            <div class="mt-16 pt-10 border-t border-slate-50 flex justify-between items-center">
                <a href="status.php" class="text-[9px] font-black uppercase tracking-[0.3em] text-midnight/40 hover:text-indigo">
                    <i class="fas fa-chevron-left mr-2"></i> Return to Decoder
                </a>
                <div class="text-[9px] font-black uppercase tracking-[0.3em] text-emerald-500">
                    <i class="fas fa-shield-check mr-2"></i> Authorized Scanner Active
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .result-card:hover { transform: translateY(-4px); border-color: #6366f1; }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('manual-search-input');
    const results = document.getElementById('search-results');
    const spinner = document.getElementById('search-spinner');
    let debounceTimer;

    input.addEventListener('input', (e) => {
        clearTimeout(debounceTimer);
        const keyword = e.target.value.trim();
        
        if (keyword.length < 3) {
            results.innerHTML = '<div class="text-center py-10 opacity-20"><p class="text-[9px] font-black uppercase tracking-widest">Enter at least 3 characters...</p></div>';
            return;
        }

        spinner.classList.remove('hidden');

        debounceTimer = setTimeout(async () => {
            try {
                const formData = new FormData();
                formData.append('keyword', keyword);
                
                const response = await fetch('searchApi.php', { method: 'POST', body: formData });
                const data = await response.json();
                
                spinner.classList.add('hidden');
                
                if (data.status === 'success' && data.results.length > 0) {
                    results.innerHTML = data.results.map(r => `
                        <div class="bg-white border-2 border-slate-50 p-6 flex flex-col md:flex-row items-center justify-between gap-6 transition-all result-card shadow-sm">
                            <div class="text-left flex-1">
                                <h4 class="font-heading font-black text-midnight uppercase tracking-tighter text-lg">${r.firstname} ${r.lastname}</h4>
                                <p class="text-indigo text-[9px] font-black uppercase tracking-[0.2em] mt-1">${r.organisation}</p>
                                <div class="flex gap-4 mt-3 opacity-40">
                                    <span class="text-[9px] font-bold uppercase tracking-widest"><i class="fas fa-envelope mr-1"></i> ${r.email_address}</span>
                                    <span class="text-[9px] font-bold uppercase tracking-widest"><i class="fas fa-phone mr-1"></i> ${r.phone_number}</span>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2 shrink-0">
                                <span class="bg-indigo/5 text-indigo text-[10px] font-black py-2 px-6 text-center tracking-widest">ID: ${r.participant_id}</span>
                                <a href="status.php?code=${r.participant_id}" class="bg-midnight text-white text-[9px] font-black py-2 px-6 text-center uppercase tracking-widest hover:bg-emerald-500 transition-all">Verify Participant</a>
                            </div>
                        </div>
                    `).join('');
                } else {
                    results.innerHTML = '<div class="text-center py-10 text-rose-500"><p class="text-[9px] font-black uppercase tracking-widest">No matching participants found.</p></div>';
                }
            } catch (e) {
                spinner.classList.add('hidden');
                results.innerHTML = '<div class="text-center py-10 text-rose-500"><p class="text-[9px] font-black uppercase tracking-widest">Search encryption failure.</p></div>';
            }
        }, 500);
    });
});
</script>

<?php include "includes/footer.php"; ?>
