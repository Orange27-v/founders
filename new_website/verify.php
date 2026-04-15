<?php include "includes/header.php"; ?>

<section class="py-40 bg-slate-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        <div class="mb-16 text-center md:text-left">
            <span class="text-indigo text-[10px] font-black tracking-[0.4em] block mb-4 uppercase">IFC 2026 Admin</span>
            <h2 class="text-4xl md:text-6xl text-midnight font-heading font-black tracking-tighter uppercase leading-none">Access Control</h2>
            <p class="text-slate-400 text-sm md:text-base font-light mt-6">Search by Name, Email, Phone, or Scan ID to authorize entry.</p>
        </div>

        <div class="flex items-center gap-6 bg-white p-8 md:p-10 border border-slate-100 mb-16 shadow-premium group focus-within:border-indigo transition-all duration-500 rounded-[4px]">
            <div class="text-slate-200 text-3xl hidden md:block group-focus-within:text-indigo transition-all">
                <i class="fas fa-qrcode"></i>
            </div>
            <input type="text" id="verifySearch" 
                   class="flex-1 bg-transparent border-none outline-none font-heading font-black text-2xl md:text-4xl text-midnight placeholder:text-slate-200 tracking-tight uppercase"
                   placeholder="Name / Email / Phone / ID" 
                   autocomplete="off">
        </div>

        <div id="verifyResults" class="min-h-[400px]">
            <!-- Search results will appear here -->
            <div class="py-32 text-center opacity-10">
                <div class="text-8xl mb-8 text-midnight"><i class="fas fa-shield-check"></i></div>
                <p class="text-[10px] tracking-[0.5em] uppercase font-black">Scanning Records Active</p>
            </div>
        </div>
    </div>
</section>

<!-- Success Toast -->
<div id="successToast" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[200] hidden animate-fade-in">
    <div class="bg-emerald-600 text-white px-8 py-4 rounded-[4px] shadow-2xl flex items-center gap-4">
        <i class="fas fa-check-circle"></i>
        <span id="toastMsg" class="text-[10px] font-black uppercase tracking-widest">Entry Authorized</span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('verifySearch');
    const resultsContainer = document.getElementById('verifyResults');

    searchInput.addEventListener('input', (e) => {
        const query = e.target.value.trim();
        
        if (query.length < 3) {
            resultsContainer.innerHTML = `
                <div class="py-32 text-center opacity-10">
                    <div class="text-8xl mb-8 text-midnight"><i class="fas fa-shield-check"></i></div>
                    <p class="text-[10px] tracking-[0.5em] uppercase font-black">Awaiting Participant Search...</p>
                </div>`;
            return;
        }

        resultsContainer.innerHTML = `
            <div class="py-32 text-center">
                <div class="text-5xl mb-8 text-indigo animate-spin"><i class="fas fa-circle-notch"></i></div>
                <p class="text-[10px] tracking-[0.4em] text-indigo uppercase animate-pulse font-black">Searching Master Registry...</p>
            </div>`;

        fetch('search-attendees.php?q=' + encodeURIComponent(query))
            .then(response => response.text())
            .then(html => {
                resultsContainer.innerHTML = html;
            });
    });
});

function confirmCheckin(id, name) {
    if(confirm('Authorize in-person entry for ' + name.toUpperCase() + ' (ID: ' + id + ')?')) {
        const formData = new FormData();
        formData.append('participant_id', id);

        fetch('checkin-handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                showToast('Welcome to IFC 2026: ' + data.participant);
                document.getElementById('verifySearch').dispatchEvent(new Event('input'));
            } else {
                alert('Access Denied: ' + data.message);
            }
        });
    }
}

function showToast(msg) {
    const toast = document.getElementById('successToast');
    const msgSpan = document.getElementById('toastMsg');
    msgSpan.innerText = msg;
    toast.classList.remove('hidden');
    setTimeout(() => {
        toast.classList.add('hidden');
    }, 4000);
}
</script>

<?php include "includes/footer.php"; ?>
