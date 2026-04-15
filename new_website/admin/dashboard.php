<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

// Fetch Stats
$totalReg = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values"))[0];
$todayReg = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values WHERE DATE(datetime) = CURDATE()"))[0];
$totalHere = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM attendance"))[0];

// Breakdown
$liveCount = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values WHERE options = 1"))[0];
$onlineCount = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values WHERE options = 2"))[0];

// Recent Arrivals Logic
$recentQuery = "SELECT firstname, lastname, organisation, datetime FROM attendance ORDER BY datetime DESC LIMIT 3";
$recentResult = mysqli_query($con, $recentQuery);

$accuracy = ($totalReg > 0) ? round(($totalHere / $totalReg) * 100, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Console | IFC 2026</title>
    <?php include "includes/head.php"; ?>
</head>
<body class="min-h-screen">

<?php include "includes/sidebar.php"; ?>

<main class="main-content transition-all duration-500">
    <!-- Header Summary -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-8">
        <div>
            <h1 class="font-heading font-black text-3xl text-slate-900 uppercase tracking-tighter mb-2">Admin Dashboard</h1>
            <p class="text-slate-400 text-sm font-medium">Overview of your IFC 2026 conference data.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="export.php" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-[8px] hover:bg-slate-50 transition-all flex items-center gap-2">
                <i class="fas fa-file-export"></i> Export Data
            </a>
        </div>
    </div>

    <!-- Metric Tabs -->
    <div class="flex items-center gap-8 mb-10 border-b border-slate-200 pb-1">
        <button class="text-[11px] font-black uppercase tracking-widest text-indigo border-b-2 border-indigo pb-3">All Registrations <span class="ml-2 text-slate-300 font-bold"><?php echo $totalReg; ?></span></button>
        <button class="text-[11px] font-black uppercase tracking-widest text-slate-400 pb-3 hover:text-slate-600 transition-colors">People at Venue <span class="ml-2 text-slate-300 font-bold"><?php echo $totalHere; ?></span></button>
        <button class="text-[11px] font-black uppercase tracking-widest text-slate-400 pb-3 hover:text-slate-600 transition-colors">Check-in Rate <span class="ml-2 text-slate-300 font-bold"><?php echo $accuracy; ?>%</span></button>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-12">
        <div class="surface-card p-8 shadow-sm border border-slate-100">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4 block">Total Registered</span>
            <div class="flex items-center justify-between">
                <div class="text-4xl font-heading font-black text-slate-900"><?php echo number_format($totalReg); ?></div>
                <div class="w-10 h-10 bg-indigo/5 text-indigo rounded-lg flex items-center justify-center">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        <div class="surface-card p-8 shadow-sm border border-slate-100">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4 block">In-Person</span>
            <div class="flex items-center justify-between">
                <div class="text-4xl font-heading font-black text-indigo"><?php echo number_format($liveCount); ?></div>
                <div class="w-10 h-10 bg-indigo/5 text-indigo rounded-lg flex items-center justify-center">
                    <i class="fas fa-building"></i>
                </div>
            </div>
        </div>
        <div class="surface-card p-8 shadow-sm border border-slate-100">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4 block">Online</span>
            <div class="flex items-center justify-between">
                <div class="text-4xl font-heading font-black text-violet"><?php echo number_format($onlineCount); ?></div>
                <div class="w-10 h-10 bg-violet/5 text-violet rounded-lg flex items-center justify-center">
                    <i class="fas fa-globe"></i>
                </div>
            </div>
        </div>
        <div class="surface-card p-8 shadow-sm border border-slate-100">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4 block">Checked In</span>
            <div class="flex items-center justify-between">
                <div class="text-4xl font-heading font-black text-emerald-500"><?php echo number_format($totalHere); ?></div>
                <div class="w-10 h-10 bg-emerald-50 text-emerald-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-qrcode"></i>
                </div>
            </div>
        </div>
        <div class="surface-card p-8 shadow-sm border border-slate-100">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4 block">Today's Signup</span>
            <div class="flex items-center justify-between">
                <div class="text-4xl font-heading font-black text-slate-900"><?php echo number_format($todayReg); ?></div>
                <div class="w-10 h-10 bg-slate-50 text-slate-400 rounded-lg flex items-center justify-center">
                    <i class="fas fa-bolt"></i>
                </div>
            </div>
        </div>
        <div class="surface-card p-8 shadow-sm border border-slate-100">
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4 block">Arrival Rate</span>
            <div class="flex items-center justify-between">
                <div class="text-4xl font-heading font-black text-slate-900"><?php echo $accuracy; ?><span class="text-lg text-slate-300 ml-1">%</span></div>
                <div class="w-10 h-10 bg-slate-50 text-slate-400 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Attendance Chart -->
        <div class="xl:col-span-2 surface-card p-10 shadow-sm">
            <div class="flex items-center justify-between mb-10">
                <h2 class="text-lg font-heading font-black text-slate-900 uppercase tracking-tight">Attendance Type</h2>
                <div class="flex gap-4">
                    <span class="px-3 py-1 bg-indigo/10 text-indigo text-[9px] font-black uppercase tracking-widest rounded-full">In-Person</span>
                    <span class="px-3 py-1 bg-violet/10 text-violet text-[9px] font-black uppercase tracking-widest rounded-full">Online</span>
                </div>
            </div>
            <div class="relative h-[350px]">
                <canvas id="typeChart"></canvas>
            </div>
        </div>

        <!-- Recent Arrivals -->
        <div class="surface-card p-10 shadow-sm flex flex-col">
            <h2 class="text-lg font-heading font-black text-slate-900 uppercase tracking-tight mb-8">Recent Attendance</h2>
            <div class="flex-1 space-y-4">
                <?php while($recent = mysqli_fetch_assoc($recentResult)): ?>
                <div class="flex items-center gap-4 p-4 rounded-xl border border-slate-100 bg-slate-50/50">
                    <div class="w-10 h-10 rounded-full bg-indigo/10 text-indigo flex items-center justify-center text-[10px] font-black">
                        <?php echo substr($recent['firstname'],0,1) . substr($recent['lastname'],0,1); ?>
                    </div>
                    <div class="flex-1">
                        <p class="text-[11px] font-black text-slate-900 uppercase tracking-tight leading-none mb-1"><?php echo $recent['firstname'] . ' ' . $recent['lastname']; ?></p>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest truncate max-w-[150px]"><?php echo $recent['organisation']; ?></p>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <a href="attendance.php" class="mt-8 pt-8 border-t border-slate-100 flex items-center justify-center gap-2 text-[10px] font-black uppercase tracking-widest text-indigo hover:text-indigo-700 transition-colors">
                View All Arrivals <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
    </div>
</main>

<script>
    const ctx = document.getElementById('typeChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['In-Person', 'Online'],
            datasets: [{
                data: [<?php echo $liveCount; ?>, <?php echo $onlineCount; ?>],
                backgroundColor: ['#6366f1', '#a855f7'],
                borderWidth: 8,
                borderColor: '#ffffff',
                hoverOffset: 20,
                borderRadius: 10
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            cutout: '80%',
            animation: {
                animateScale: true,
                duration: 1500,
                easing: 'easeOutQuart'
            }
        }
    });
</script>

</body>
</html>
