<?php
session_start();
if (isset($_SESSION['admin_authorized']) && $_SESSION['admin_authorized'] === true) {
    header("Location: dashboard.php");
    exit();
}
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Console Login | IFC 2026</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="../assets/images/logo/logo-light.png">
    <!-- Tailwind CSS (Via CDN as per modern project style) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // IFC 2026 Brand Theme (April 2026)
                        indigo: '#00D09C',   // Vibrant Teal (accent)
                        midnight: '#001B2E', // Deep Navy (dark)
                    },
                    fontFamily: {
                        heading: ['Inter', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fade-in 0.6s ease-out forwards; }
        .shadow-evenza { box-shadow: 0 20px 50px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="bg-slate-50 font-body antialiased">

<section class="min-h-screen flex items-center justify-center p-6 bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-indigo/5 via-slate-50 to-slate-50">
    <div class="max-w-5xl w-full bg-white rounded-2xl shadow-evenza overflow-hidden flex flex-col lg:flex-row min-h-[650px] animate-fade-in border border-indigo/10">
        
        <!-- Left: Branding Sidebar -->
        <div class="w-full lg:w-[45%] bg-midnight relative overflow-hidden flex flex-col justify-between p-12 lg:p-16">
            <!-- Decorative Elements -->
            <div class="absolute inset-0 pointer-events-none opacity-20">
                <div class="absolute top-[-10%] right-[-10%] w-[120%] h-[120%] bg-[radial-gradient(circle_at_top_right,_var(--tw-gradient-stops))] from-white/20 via-transparent to-transparent"></div>
                <div class="absolute top-[20%] left-[-20%] w-[100%] h-[100%] border-[60px] border-white/10 rounded-full"></div>
                <div class="absolute bottom-[-10%] right-[-30%] w-[80%] h-[80%] border-[40px] border-white/10 rounded-full"></div>
            </div>

            <div class="relative z-10">
                <div class="mb-12">
                    <img src="../assets/images/logo/logo-light.png" alt="IFC 2026" class="h-10 w-auto  mb-8">
                    <span class="text-white/40 text-[9px] font-black uppercase tracking-[0.5em] mb-4 block leading-loose">The Takeover Generation</span>
                    <h2 class="text-3xl lg:text-4xl text-white font-black tracking-tighter leading-[0.9] uppercase">
                        Admin <br><span class="text-indigo">Console</span>
                    </h2>
                </div>
                
                <p class="text-white/40 text-sm leading-relaxed max-w-xs">
                    Secure access to the International Founders Conference 2026 central management suite.
                </p>
            </div>

            <div class="relative z-10 mt-auto">
                <div class="flex items-center gap-3">
                    <div class="h-[1px] w-8 bg-indigo/30"></div>
                    <span class="text-white/40 text-[10px] font-black uppercase tracking-widest">July 2026 Hub</span>
                </div>
            </div>
        </div>

        <!-- Right: Login Form -->
        <div class="bg-white px-8 md:px-16 py-20 flex flex-col justify-center relative flex-1">
            <div class="max-w-sm w-full mx-auto relative z-10">
                <a href="../home" class="inline-flex items-center gap-2 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:text-indigo transition-colors mb-12">
                    <i class="fas fa-arrow-left text-[8px]"></i> Back to Website
                </a>
                
                <div class="mb-10">
                    <h1 class="text-2xl font-black text-midnight tracking-tight uppercase">Authorization</h1>
                    <p class="text-slate-400 text-xs mt-2 uppercase tracking-widest font-bold">Please enter your credentials</p>
                    <div class="h-1 w-12 bg-indigo mt-6"></div>
                </div>

                <?php if ($error): ?>
                <div class="bg-red-50 text-red-500 text-[10px] font-black uppercase tracking-widest p-4 rounded-xl border border-red-100 mb-8 flex items-center gap-3 animate-fade-in">
                    <i class="fas fa-circle-exclamation"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
                <?php endif; ?>

                <form action="login-handler.php" method="POST" class="space-y-6">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Username</label>
                        <div class="relative group">
                            <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo transition-colors"></i>
                            <input type="text" name="username" required 
                                class="w-full bg-slate-50 border border-slate-100 rounded-xl px-12 py-4 text-sm font-medium focus:bg-white focus:border-indigo outline-none transition-all placeholder:text-slate-300"
                                placeholder="Enter admin username">
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 block">Password</label>
                        <div class="relative group">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-indigo transition-colors"></i>
                            <input type="password" name="password" required 
                                class="w-full bg-slate-50 border border-slate-100 rounded-xl px-12 py-4 text-sm font-medium focus:bg-white focus:border-indigo outline-none transition-all placeholder:text-slate-300"
                                placeholder="••••••••••••">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                            class="w-full bg-midnight text-white py-4 rounded-xl text-xs font-black uppercase tracking-[0.2em] hover:bg-indigo hover:text-midnight hover:shadow-xl hover:shadow-indigo/20 transform hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-3">
                            Admin Login <i class="fas fa-arrow-right text-[10px]"></i>
                        </button>
                    </div>
                </form>

                <div class="mt-12 text-center pt-8 border-t border-slate-50">
                    <p class="text-[9px] text-slate-300 font-black uppercase tracking-[0.3em]">
                        IFC 2026 <i class="fas fa-shield-halved ml-2"></i> Authorized Personnel Only
                    </p>
                </div>
            </div>
        </div>

    </div>
</section>

</body>
</html>
