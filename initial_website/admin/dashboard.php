<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

// Fetch Stats
$totalReg = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values"))[0];
$todayReg = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values WHERE DATE(datetime) = CURDATE()"))[0];
$totalHere = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM attendance"))[0];
$totalCountries = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(DISTINCT country) FROM submission_values"))[0];

// Breakdown
$liveCount = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values WHERE options = 1"))[0];
$onlineCount = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values WHERE options = 2"))[0];

// Country Distribution
$countryQuery = "SELECT country, COUNT(*) as count FROM submission_values GROUP BY country ORDER BY count DESC";
$countryResult = mysqli_query($con, $countryQuery);
// Get max count for relative bar width logic
$maxCountryCount = 0;
$countries = [];
while($row = mysqli_fetch_assoc($countryResult)) {
    $countries[] = $row;
    if($row['count'] > $maxCountryCount) $maxCountryCount = $row['count'];
}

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
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4 block">Total Countries</span>
            <div class="flex items-center justify-between">
                <div class="text-4xl font-heading font-black text-slate-900"><?php echo number_format($totalCountries); ?></div>
                <div class="w-10 h-10 bg-indigo/5 text-indigo rounded-lg flex items-center justify-center">
                    <i class="fas fa-earth-africa"></i>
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

    <!-- Charts & Lists Row -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8 mb-8">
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
            <a href="attendance.php" class="mt-8 pt-8 border-t border-slate-100 flex items-center justify-center gap-2 text-[10px] font-black uppercase tracking-widest text-indigo hover:text-midnight transition-colors">
                View All Arrivals <i class="fas fa-arrow-right text-[8px]"></i>
            </a>
        </div>
    </div>

    <!-- Global Participant Distribution Manifest -->
    <div class="grid grid-cols-1 gap-8 mt-8 pb-20">
        <div class="surface-card p-10 shadow-sm">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h2 class="text-lg font-heading font-black text-slate-900 uppercase tracking-tight mb-1">Global Participant Distribution</h2>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Geographical breakdown of all registered delegates</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-[10px] font-black text-indigo uppercase tracking-widest bg-indigo/5 px-4 py-2 rounded-lg">
                        <?php echo $totalCountries; ?> Countries Represented
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="text-left py-4 text-[10px] font-black text-slate-300 uppercase tracking-[0.2em]">Origin Country</th>
                            <th class="text-right py-4 text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] w-32">Participants</th>
                            <th class="text-left py-4 text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] pl-10 hidden md:table-cell">Relative Volume</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php foreach($countries as $c): 
                            $percentage = ($maxCountryCount > 0) ? ($c['count'] / $maxCountryCount) * 100 : 0;
                        ?>
                        <tr class="group hover:bg-slate-50/50 transition-colors">
                            <td class="py-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-indigo group-hover:text-white transition-all">
                                        <i class="fas fa-location-dot text-[10px]"></i>
                                    </div>
                                    <span class="text-[11px] font-black text-slate-900 uppercase tracking-tight"><?php echo $c['country'] ?: 'Unspecified'; ?></span>
                                </div>
                            </td>
                            <td class="py-5 text-right">
                                <span class="text-[11px] font-heading font-black text-slate-900"><?php echo number_format($c['count']); ?></span>
                            </td>
                            <td class="py-5 pl-10 hidden md:table-cell">
                                <div class="w-full max-w-[300px] h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-indigo rounded-full transition-all duration-1000" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($countries)): ?>
                        <tr>
                            <td colspan="3" class="py-20 text-center">
                                <div class="flex flex-col items-center gap-4">
                                    <i class="fas fa-box-open text-3xl text-slate-200"></i>
                                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">No geographical data found</p>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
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
                backgroundColor: ['#00D09C', '#001B2E'],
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
