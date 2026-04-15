<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<!-- Performance & Style Configuration -->
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;900&family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<!-- Favicon -->
<link rel="icon" type="image/png" href="../assets/images/logo/logo-light.png">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --midnight: #1e1b4b; /* Deep Indigo/Midnight for Top Bar */
        --indigo: #6366f1;
        --violet: #8b5cf6;
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-400: #94a3b8;
        --slate-900: #0f172a;
    }
    .bg-indigo { background-color: var(--indigo) !important; }
    .text-indigo { color: var(--indigo) !important; }
    .border-indigo { border-color: var(--indigo) !important; }
    body { 
        font-family: 'Inter', sans-serif; 
        background-color: #f3f4f6;
        color: var(--slate-900);
    }
    .font-heading { font-family: 'Outfit', sans-serif; }
    
    .surface-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 1.5rem; /* Mobile p-6 */
    }
    
    @media (min-width: 1024px) {
        .surface-card { padding: 2rem; } /* Desktop p-8 */
    }
    
    /* Dual Navigation Layout */
    .icon-sidebar {
        width: 260px; /* Wider for drawer labels */
        background: #ffffff;
        border-right: 1px solid #e5e7eb;
        transform: translateX(-100%);
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .sidebar-open .icon-sidebar {
        transform: translateX(0);
    }
    
    .top-nav {
        height: 72px;
        background: var(--midnight);
        color: white;
    }

    .main-content {
        margin-left: 0;
        margin-top: 72px;
        transition: margin-left 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 1.25rem !important; /* Mobile p-5 */
    }
    
    @media (min-width: 768px) {
        .main-content { padding: 2rem !important; } /* Tablet p-8 */
    }
    
    @media (min-width: 1280px) {
        .main-content { padding: 3rem !important; } /* Desktop p-12 */
    }

    /* Sidebar Mobile Refinement */
    @media (max-width: 1024px) {
        .icon-sidebar { width: 100%; max-width: 280px; }
    }

    #sidebarOverlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.4);
        backdrop-filter: blur(4px);
        z-index: 45;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.4s ease;
    }
    
    .sidebar-open #sidebarOverlay {
        opacity: 1;
        pointer-events: auto;
    }
    
    /* Global Shadow Reduction */
    .shadow-sm, .shadow-md, .shadow-lg, .shadow-xl, .shadow-2xl {
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.03) !important;
    }
    
    .shadow-indigo\/20, .shadow-indigo\/40, .indigo-glow {
        box-shadow: none !important;
    }

    /* Spaced Table logic gap */
    .spaced-table {
        border-collapse: separate;
        border-spacing: 0 8px; /* Real gap between rows */
        width: 100%;
    }
    .spaced-table tr {
        background: white;
    }
    .spaced-table th, .spaced-table td {
        padding: 16px 24px;
        vertical-align: middle;
    }
    .spaced-table thead tr {
        background: transparent;
    }
    .spaced-table thead th {
        padding-bottom: 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

    /* Global Aesthetic Enforcement */
    * { font-style: normal !important; }

    /* Force Active Icon Visibility */
    .bg-indigo i {
        color: white !important;
        opacity: 1 !important;
    }

    /* If you want the content to push on desktop */
    @media (min-width: 1024px) {
        .sidebar-open .main-content {
            margin-left: 260px;
        }
    }
</style>
