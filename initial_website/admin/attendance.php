<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

$limit = 50;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$org_filter = isset($_GET['org']) ? mysqli_real_escape_string($con, $_GET['org']) : '';
$search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
$date_from = isset($_GET['date_from']) ? mysqli_real_escape_string($con, $_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? mysqli_real_escape_string($con, $_GET['date_to']) : '';

// Base where clause
$where = " WHERE 1=1";
if (!empty($org_filter)) {
    $where .= " AND organisation = '$org_filter'";
}
if (!empty($search)) {
    $where .= " AND (firstname LIKE '%$search%' OR lastname LIKE '%$search%' OR participant_id LIKE '%$search%' OR organisation LIKE '%$search%')";
}
if (!empty($date_from) && !empty($date_to)) {
    $where .= " AND DATE(datetime) BETWEEN '$date_from' AND '$date_to'";
}

// Get total for pagination
$total_q = mysqli_query($con, "SELECT COUNT(*) FROM attendance $where");
$total_records = mysqli_fetch_row($total_q)[0];
$total_pages = ceil($total_records / $limit);

$query = "SELECT * FROM attendance $where ORDER BY datetime DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($con, $query);

// Counts for tabs
$totalArrivals = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM attendance"))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Attendance | IFC 2026</title>
    <?php include "includes/head.php"; ?>
</head>
<body class="min-h-screen">

<?php include "includes/sidebar.php"; ?>

<main class="main-content transition-all duration-500">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-8">
        <div>
            <h1 class="font-heading font-black text-3xl text-slate-900 uppercase tracking-tighter mb-2">Check-in Log</h1>
            <p class="text-slate-400 text-sm font-medium">List of everyone who has arrived at the venue.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="export.php?type=attendance" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-[8px] hover:bg-slate-50 transition-all flex items-center gap-2">
                <i class="fas fa-file-export"></i> Logistics Export
            </a>
        </div>
    </div>

    <!-- Tier Tabs -->
    <div class="flex items-center gap-8 mb-8 border-b border-slate-200 pb-1">
        <a href="attendance.php" class="text-[11px] font-black uppercase tracking-widest py-3 border-b-2 <?php echo empty($org_filter) ? 'text-indigo border-indigo' : 'text-slate-400 border-transparent hover:text-slate-600'; ?>">All Verified <span class="ml-2 text-slate-300"><?php echo $totalArrivals; ?></span></a>
        <button class="text-[11px] font-black uppercase tracking-widest py-3 border-b-2 text-slate-400 border-transparent hover:text-slate-600">Flagged Arrivals <span class="ml-2 text-slate-300">0</span></button>
    </div>

    <!-- Operational Filter Strip -->
    <form method="GET" class="flex flex-col mb-10 gap-4 bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <div class="flex flex-col sm:flex-row items-center gap-4">
            <div class="flex-1 w-full">
                <select name="org" onchange="this.form.submit()" class="w-full h-12 px-6 bg-slate-50 border border-slate-100 text-[10px] font-black uppercase tracking-widest rounded-xl focus:outline-none focus:border-indigo/30 transition-all appearance-none cursor-pointer">
                    <option value="">All Organizations</option>
                    <?php 
                    $orgs_q = mysqli_query($con, "SELECT DISTINCT organisation FROM attendance");
                    while($o = mysqli_fetch_row($orgs_q)): 
                    ?>
                    <option value="<?php echo $o[0]; ?>" <?php echo $org_filter == $o[0] ? 'selected' : ''; ?>><?php echo $o[0]; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="button" onclick="toggleAdvanced()" class="flex-1 sm:flex-none h-12 px-8 bg-white border border-slate-200 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-xl flex items-center justify-center gap-3 hover:bg-slate-50 transition-all">
                    <i class="fas fa-sliders text-[9px] text-slate-400"></i> Advanced
                </button>
                <button type="submit" class="w-12 h-12 bg-midnight text-white rounded-xl flex items-center justify-center hover:bg-indigo hover:text-midnight transition-all shadow-lg shadow-indigo/20">
                    <i class="fas fa-search"></i>
                </button>
                <a href="attendance.php" class="w-12 h-12 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-slate-200 transition-all flex items-center justify-center">
                    <i class="fas fa-rotate-right"></i>
                </a>
            </div>
        </div>

        <!-- Advanced Manifest Hidden by Default -->
        <div id="advancedFilters" class="<?php echo ($search || $date_from) ? 'flex' : 'hidden'; ?> flex-col lg:flex-row items-center gap-4 pt-4 border-t border-slate-50">
            <div class="relative flex-1 w-full">
                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search by name, ID or organization..." class="w-full bg-slate-50 border border-slate-100 px-10 py-3 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
            </div>
            <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 w-full lg:w-auto">
                <i class="fas fa-calendar text-[10px] text-slate-300"></i>
                <div class="flex items-center gap-2">
                    <input type="date" name="date_from" value="<?php echo $date_from; ?>" class="bg-transparent border-none text-[10px] font-black uppercase focus:outline-none text-slate-600 w-28">
                    <span class="text-slate-300 text-[10px] font-black">/</span>
                    <input type="date" name="date_to" value="<?php echo $date_to; ?>" class="bg-transparent border-none text-[10px] font-black uppercase focus:outline-none text-slate-600 w-28">
                </div>
            </div>
        </div>
    </form>

    <!-- Grid Manifest -->
    <div class="overflow-x-auto">
        <table class="w-full text-left spaced-table">
            <thead>
                <tr class="text-[9px] uppercase tracking-[0.2em] text-slate-400">
                    <th class="px-6 py-4 font-normal">Participant Info</th>
                    <th class="px-6 py-4 font-normal">ID Number</th>
                    <th class="px-6 py-4 font-normal">Region / Country</th>
                    <th class="px-6 py-4 font-normal">Organization</th>
                    <th class="px-6 py-4 font-normal">Time</th>
                    <th class="px-6 py-4 font-normal text-right">Status</th>
                </tr>
            </thead>
            <tbody class="text-[9px] uppercase">
                <?php mysqli_data_seek($result, 0); while($row = mysqli_fetch_assoc($result)): ?>
                <tr class="shadow-sm hover:scale-[1.005] transition-transform duration-300">
                    <td>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-indigo/10 text-indigo flex items-center justify-center text-[10px] font-black">
                                <?php echo substr($row['firstname'],0,1) . substr($row['lastname'],0,1); ?>
                            </div>
                            <div>
                                <p class="text-[11px] font-black text-slate-900 leading-none mb-1"><?php echo $row['firstname'] . ' ' . $row['lastname']; ?></p>
                                <p class="text-[9px] text-slate-400 font-bold"><?php echo $row['country']; ?></p>
                            </div>
                        </div>
                    </td>
                    <td><span class="text-slate-400 font-bold"><?php echo $row['participant_id']; ?></span></td>
                    <td>
                        <p class="text-slate-600 font-bold"><?php echo $row['state']; ?></p>
                    </td>
                    <td>
                        <p class="text-slate-600 font-bold truncate max-w-[150px]"><?php echo $row['organisation']; ?></p>
                    </td>
                    <td>
                        <p class="text-slate-900 font-black leading-none mb-1"><?php echo date('H:i A', strtotime($row['datetime'])); ?></p>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest"><?php echo date('d M Y', strtotime($row['datetime'])); ?></p>
                    </td>
                    <td class="text-right">
                        <span class="inline-flex items-center gap-2 px-3 py-1 bg-emerald-50 text-emerald-500 rounded-full border border-emerald-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Verified
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Empty State -->
    <?php if(mysqli_num_rows($result) == 0): ?>
    <div class="py-32 surface-card p-2 text-center border-dashed border-2 border-slate-100">
        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-radar text-slate-300 text-xl"></i>
        </div>
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Awaiting venue arrivals</p>
    </div>
    <?php endif; ?>

    <!-- Pagination Intelligence -->
    <div class="flex flex-col md:flex-row justify-between items-center mt-12 gap-8">
        <button onclick="changePage(<?php echo max(1, $page - 1); ?>)" <?php echo $page <= 1 ? 'disabled' : ''; ?> class="px-6 py-3 bg-white border border-slate-200 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-[8px] flex items-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed">
            <i class="fas fa-arrow-left"></i> Previous
        </button>
        
        <div class="flex items-center gap-2">
            <?php 
            $start = max(1, $page - 2);
            $end = min($total_pages, $start + 4);
            if ($end - $start < 4) $start = max(1, $end - 4);
            
            for($i = $start; $i <= $end; $i++): 
            ?>
            <button onclick="changePage(<?php echo $i; ?>)" class="w-8 h-8 flex items-center justify-center rounded-lg <?php echo $i == $page ? 'bg-indigo text-midnight shadow-lg shadow-indigo/20' : 'text-slate-400 hover:bg-slate-50'; ?> text-[10px] font-black">
                <?php echo $i; ?>
            </button>
            <?php endfor; ?>
        </div>

        <button onclick="changePage(<?php echo min($total_pages, $page + 1); ?>)" <?php echo $page >= $total_pages ? 'disabled' : ''; ?> class="px-6 py-3 bg-white border border-slate-200 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-[8px] flex items-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed">
            Next <i class="fas fa-arrow-right"></i>
        </button>
    </div>
</main>

<script>
    function changePage(pageNum) {
        const url = new URL(window.location.href);
        url.searchParams.set('page', pageNum);
        window.location.href = url.toString();
    }

    function toggleAdvanced() {
        const advanced = document.getElementById('advancedFilters');
        if (advanced.classList.contains('hidden')) {
            advanced.classList.remove('hidden');
            advanced.classList.add('flex');
        } else {
            advanced.classList.add('hidden');
            advanced.classList.remove('flex');
        }
    }
</script>

</body>
</html>
