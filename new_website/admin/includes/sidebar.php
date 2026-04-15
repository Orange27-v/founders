<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Navigation Drawer -->
<aside id="adminSidebar" class="fixed left-0 top-0 h-screen icon-sidebar z-50 flex flex-col py-8 px-6">
    <div class="mb-12 px-2 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="../assets/images/logo/logo-light.png" alt="Logo" class="w-8 h-auto brightness-0 opacity-100">
            <span class="font-heading font-black text-xs text-slate-900 uppercase">IFC 2026 Admin</span>
        </div>
        <i class="fas fa-times text-slate-300 hover:text-indigo cursor-pointer lg:hidden" onclick="toggleSidebar()"></i>
    </div>

    <nav class="flex flex-col gap-2">
        <a href="dashboard" class="flex items-center gap-4 px-4 py-4 rounded-xl transition-all <?php echo $current_page == 'dashboard.php' ? 'bg-indigo text-white' : 'text-slate-400 hover:bg-slate-50 hover:text-indigo'; ?>">
            <div class="w-6 h-6 flex items-center justify-center"><i class="fas fa-house text-lg"></i></div>
            <span class="text-[11px] font-black uppercase tracking-widest">Dashboard</span>
        </a>
        <a href="registrations" class="flex items-center gap-4 px-4 py-4 rounded-xl transition-all <?php echo $current_page == 'registrations.php' ? 'bg-indigo text-white' : 'text-slate-400 hover:bg-slate-50 hover:text-indigo'; ?>">
            <div class="w-6 h-6 flex items-center justify-center"><i class="fas fa-users text-lg"></i></div>
            <span class="text-[11px] font-black uppercase tracking-widest">Registrations</span>
        </a>
        <a href="attendance" class="flex items-center gap-4 px-4 py-4 rounded-xl transition-all <?php echo $current_page == 'attendance.php' ? 'bg-indigo text-white' : 'text-slate-400 hover:bg-slate-50 hover:text-indigo'; ?>">
            <div class="w-6 h-6 flex items-center justify-center"><i class="fas fa-qrcode text-lg"></i></div>
            <span class="text-[11px] font-black uppercase tracking-widest">Attendance</span>
        </a>
        <a href="lodging" class="flex items-center gap-4 px-4 py-4 rounded-xl transition-all <?php echo $current_page == 'lodging.php' ? 'bg-indigo text-white' : 'text-slate-400 hover:bg-slate-50 hover:text-indigo'; ?>">
            <div class="w-6 h-6 flex items-center justify-center"><i class="fas fa-hotel text-lg"></i></div>
            <span class="text-[11px] font-black uppercase tracking-widest">Hotels</span>
        </a>
        <a href="speakers" class="flex items-center gap-4 px-4 py-4 rounded-xl transition-all <?php echo $current_page == 'speakers.php' ? 'bg-indigo text-white' : 'text-slate-400 hover:bg-slate-50 hover:text-indigo'; ?>">
            <div class="w-6 h-6 flex items-center justify-center"><i class="fas fa-microphone text-lg"></i></div>
            <span class="text-[11px] font-black uppercase tracking-widest">Speakers</span>
        </a>
    </nav>

    <div class="mt-auto flex flex-col gap-2">
        <a href="../verify" class="flex items-center gap-4 px-4 py-4 rounded-xl text-slate-400 hover:bg-slate-50 hover:text-indigo transition-all">
            <div class="w-6 h-6 flex items-center justify-center"><i class="fas fa-shield-halved text-lg"></i></div>
            <span class="text-[11px] font-black uppercase tracking-widest">Verify Hub</span>
        </a>
        <a href="logout" class="flex items-center gap-4 px-4 py-4 rounded-xl text-slate-400 hover:bg-slate-50 hover:text-red-500 transition-all">
            <div class="w-6 h-6 flex items-center justify-center"><i class="fas fa-right-from-bracket text-lg"></i></div>
            <span class="text-[11px] font-black uppercase tracking-widest">Logout</span>
        </a>
    </div>
</aside>

<!-- Fixed Midnight Top Navigation -->
<header class="fixed top-0 left-0 right-0 top-nav z-40 flex items-center justify-between px-4 md:px-8">
    <div class="flex items-center gap-4 md:gap-8 w-full max-w-xl">
        <div class="flex-shrink-0 w-10 h-10 bg-white/5 rounded-lg flex items-center justify-center cursor-pointer hover:bg-white/10 transition-all" onclick="toggleSidebar()">
            <i class="fas fa-bars-staggered text-lg text-white"></i>
        </div>
        <div class="relative w-full hidden sm:block">
            <i class="fas fa-search absolute left-0 top-1/2 -translate-y-1/2 text-white/30 text-sm"></i>
            <input type="text" placeholder="Search for participants, IDs, or organizations..." class="bg-transparent border-none text-white text-[11px] font-medium w-full pl-8 focus:outline-none placeholder:text-white/20">
        </div>
    </div>

    <div class="flex items-center gap-6">
        <div class="hidden md:flex items-center justify-center w-10 h-10 bg-indigo rounded-full cursor-pointer hover:scale-105 transition-all shadow-lg shadow-indigo/20">
            <i class="fas fa-plus text-sm"></i>
        </div>
        <div class="h-6 w-[1px] bg-white/10"></div>
        <div class="relative cursor-pointer group">
            <i class="fas fa-bell text-white/40 hover:text-white transition-colors"></i>
            <span class="absolute -top-1 -right-1 w-2 h-2 bg-indigo rounded-full border-2 border-[#1e1b4b]"></span>
        </div>
        
        <!-- User Profile -->
        <div class="flex items-center gap-4 bg-white/5 pl-4 pr-2 py-2 rounded-full border border-white/5 cursor-pointer hover:bg-white/10 transition-all group relative">
            <div class="text-right hidden sm:block">
                <p class="text-[11px] font-black uppercase tracking-widest leading-none"><?php echo $_SESSION['admin_user'] ?? 'Admin'; ?></p>
                <p class="text-[9px] text-white/40 uppercase mt-1">Admin Console</p>
            </div>
            <div class="w-10 h-10 rounded-full bg-indigo/20 flex items-center justify-center border border-indigo/30 overflow-hidden">
                <span class="text-[11px] font-black text-indigo uppercase"><?php echo substr($_SESSION['admin_user'] ?? 'A', 0, 2); ?></span>
            </div>
            
            <!-- Contextual Logout Dropdown (Premium Hover Effect) -->
            <a href="logout" class="absolute -bottom-14 right-0 bg-white shadow-2xl rounded-xl py-4 px-8 text-[11px] font-black text-red-500 uppercase tracking-widest opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-red-500 hover:text-white hover:scale-[1.05] hover:-translate-y-1 pointer-events-none group-hover:pointer-events-auto border border-slate-100 flex items-center gap-3">
                <i class="fas fa-power-off"></i> Logout
            </a>
        </div>
    </div>
</header>

<!-- Mobile Navigation Backdrop -->
<div id="sidebarOverlay" onclick="toggleSidebar()"></div>

<script>
    function toggleSidebar() {
        document.body.classList.toggle('sidebar-open');
    }
</script>
