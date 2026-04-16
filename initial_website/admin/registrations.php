<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

$limit = 50;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
$type = isset($_GET['type']) ? mysqli_real_escape_string($con, $_GET['type']) : '';
$date_from = isset($_GET['date_from']) ? mysqli_real_escape_string($con, $_GET['date_from']) : '';
$date_to = isset($_GET['date_to']) ? mysqli_real_escape_string($con, $_GET['date_to']) : '';

// Base where clause for both count and data retrieval
$where = " WHERE 1=1";
if (!empty($search)) {
    $where .= " AND (firstname LIKE '%$search%' OR lastname LIKE '%$search%' OR email_address LIKE '%$search%' OR participant_id LIKE '%$search%')";
}
if (!empty($type)) {
    $where .= " AND options = '$type'";
}
if (!empty($date_from) && !empty($date_to)) {
    $where .= " AND DATE(datetime) BETWEEN '$date_from' AND '$date_to'";
}

// Get total filtered count for pagination
$total_q = mysqli_query($con, "SELECT COUNT(*) FROM submission_values $where");
$total_records = mysqli_fetch_row($total_q)[0];
$total_pages = ceil($total_records / $limit);

// Main data query with limits
$query = "SELECT * FROM submission_values $where ORDER BY datetime DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($con, $query);

// Counts for tabs (unfiltered)
$allCount = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values"))[0];
$liveCount = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values WHERE options = 1"))[0];
$onlineCount = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM submission_values WHERE options = 2"))[0];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registry | IFC 2026</title>
    <?php include "includes/head.php"; ?>
</head>
<body class="min-h-screen">

<?php include "includes/sidebar.php"; ?>

<main class="main-content transition-all duration-500">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-8">
        <div>
            <h1 class="font-heading font-black text-3xl text-slate-900 uppercase tracking-tighter mb-2">Registrations</h1>
            <p class="text-slate-400 text-sm font-medium">View and manage all participant information.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="export.php" class="px-6 py-3 bg-white border border-slate-200 text-slate-600 text-[10px] font-black uppercase tracking-widest rounded-[8px] hover:bg-slate-50 transition-all flex items-center gap-2">
                <i class="fas fa-file-export"></i> Group Export
            </a>
        </div>
    </div>

    <!-- Tier Tabs -->
    <div class="flex items-center gap-8 mb-8 border-b border-slate-200 pb-1">
        <a href="registrations.php" class="text-[11px] font-black uppercase tracking-widest py-3 border-b-2 <?php echo $type == '' ? 'text-indigo border-indigo' : 'text-slate-400 border-transparent hover:text-slate-600'; ?>">All Participants <span class="ml-2 text-slate-300"><?php echo $allCount; ?></span></a>
        <a href="registrations.php?type=1" class="text-[11px] font-black uppercase tracking-widest py-3 border-b-2 <?php echo $type == '1' ? 'text-indigo border-indigo' : 'text-slate-400 border-transparent hover:text-slate-600'; ?>">In-Person <span class="ml-2 text-slate-300"><?php echo $liveCount; ?></span></a>
        <a href="registrations.php?type=2" class="text-[11px] font-black uppercase tracking-widest py-3 border-b-2 <?php echo $type == '2' ? 'text-indigo border-indigo' : 'text-slate-400 border-transparent hover:text-slate-600'; ?>">Online <span class="ml-2 text-slate-300"><?php echo $onlineCount; ?></span></a>
    </div>

    <!-- Operational Filter Strip -->
    <form method="GET" class="flex flex-col lg:flex-row items-stretch lg:items-center mb-10 gap-4 bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <div class="relative flex-1">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
            <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search for participants..." class="w-full bg-slate-50 border border-slate-100 px-10 py-3 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
            <input type="hidden" name="type" value="<?php echo $type; ?>">
        </div>
        
        <div class="flex flex-col sm:flex-row items-center gap-3">
            <div class="flex items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-4 py-3 w-full sm:w-auto">
                <i class="fas fa-calendar text-[10px] text-slate-300"></i>
                <div class="flex items-center gap-2">
                    <input type="date" name="date_from" value="<?php echo $date_from; ?>" class="bg-transparent border-none text-[10px] font-black uppercase focus:outline-none text-slate-600 w-28">
                    <span class="text-slate-300 text-[10px] font-black">/</span>
                    <input type="date" name="date_to" value="<?php echo $date_to; ?>" class="bg-transparent border-none text-[10px] font-black uppercase focus:outline-none text-slate-600 w-28">
                </div>
            </div>
            
            <div class="flex items-center gap-2 w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-none px-8 py-3 bg-midnight text-white hover:bg-indigo hover:text-midnight text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-indigo/20">
                    Filter
                </button>
                
                <a href="registrations.php" class="w-11 h-11 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-slate-200 transition-all flex items-center justify-center">
                    <i class="fas fa-rotate-right"></i>
                </a>
            </div>
        </div>
    </form>

    <!-- Grid Manifest -->
    <div class="overflow-x-auto">
        <table class="w-full text-left spaced-table">
            <thead>
                <tr class="text-[9px] uppercase tracking-[0.2em] text-slate-400">
                    <th class="px-6 py-4 font-normal w-12"><input type="checkbox" class="rounded border-slate-200"></th>
                    <th class="px-6 py-4 font-normal">Participant Info</th>
                    <th class="px-6 py-4 font-normal">ID Number</th>
                    <th class="px-6 py-4 font-normal">Organization</th>
                    <th class="px-6 py-4 font-normal">Type</th>
                    <th class="px-6 py-4 font-normal">Date Joined</th>
                    <th class="px-6 py-4 font-normal text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="text-[9px] uppercase">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr class="shadow-sm hover:scale-[1.005] transition-transform duration-300">
                    <td class="w-12"><input type="checkbox" class="rounded border-slate-200"></td>
                    <td>
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-indigo/10 text-indigo flex items-center justify-center text-[10px] font-black">
                                <?php echo substr($row['firstname'],0,1) . substr($row['lastname'],0,1); ?>
                            </div>
                            <div>
                                <p class="text-[11px] font-black text-slate-900 leading-none mb-1"><?php echo $row['firstname'] . ' ' . $row['lastname']; ?></p>
                                <p class="text-[9px] text-slate-400 font-bold"><?php echo $row['email_address']; ?></p>
                            </div>
                        </div>
                    </td>
                    <td><span class="text-slate-400 font-bold"><?php echo $row['participant_id']; ?></span></td>
                    <td>
                        <p class="text-slate-600 font-bold truncate max-w-[150px]"><?php echo $row['organisation']; ?></p>
                    </td>
                    <td>
                        <?php if($row['options'] == 1): ?>
                            <div class="flex gap-2">
                                <span class="px-2 py-0.5 bg-indigo/10 text-indigo text-[8px] font-black rounded-sm border border-indigo/20">LIVE</span>
                                <span class="px-2 py-0.5 bg-slate-50 text-slate-400 text-[8px] font-black rounded-sm border border-slate-100">CONF</span>
                            </div>
                        <?php else: ?>
                            <div class="flex gap-2">
                                <span class="px-2 py-0.5 bg-violet/10 text-violet text-[8px] font-black rounded-sm border border-violet/20">WEB</span>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td><span class="text-slate-400 font-bold tracking-tighter"><?php echo date('d/m/Y', strtotime($row['datetime'])); ?></span></td>
                    <td class="text-right">
                        <button class="text-slate-300 hover:text-indigo transition-colors mx-2"><i class="fas fa-eye text-sm"></i></button>
                        <button class="text-slate-300 hover:text-indigo transition-colors"><i class="fas fa-ellipsis-v text-sm"></i></button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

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
</script>

</body>
</html>
