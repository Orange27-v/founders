<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

$query = "SELECT * FROM hotel_bookings ORDER BY hotel_name ASC";
$result = mysqli_query($con, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Hotels | IFC 2026</title>
    <?php include "includes/head.php"; ?>
</head>
<body class="min-h-screen">

<?php include "includes/sidebar.php"; ?>

<main class="main-content transition-all duration-500">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-8">
        <div>
            <h1 class="font-heading font-black text-3xl text-slate-900 uppercase tracking-tighter mb-2">Hotels</h1>
            <p class="text-slate-400 text-sm font-medium">Coordinate delegate accommodation for IFC 2026.</p>
        </div>
        <a href="add_lodging.php" class="px-6 py-3 bg-midnight text-white hover:bg-indigo hover:text-midnight text-[10px] font-black uppercase tracking-widest rounded-[8px] shadow-lg shadow-indigo/20 hover:scale-[1.02] transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Accomodation
        </a>
    </div>

    <!-- Tier Tabs -->
    <div class="flex items-center gap-8 mb-10 border-b border-slate-200 pb-1">
        <button class="text-[11px] font-black uppercase tracking-widest text-indigo border-b-2 border-indigo pb-3">Official Hotels <span class="ml-2 text-slate-300 font-bold"><?php echo mysqli_num_rows($result); ?></span></button>
        <button class="text-[11px] font-black uppercase tracking-widest text-slate-400 pb-3 hover:text-slate-600 transition-colors">Booking Status <span class="ml-2 text-slate-300 font-bold">Active</span></button>
    </div>

    <!-- Operational Filter Strip -->
    <form class="flex flex-col sm:flex-row items-center mb-12 gap-4 bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
        <div class="relative flex-1 w-full">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-xs"></i>
            <input type="text" name="search" placeholder="Search for official hotel partners..." class="w-full bg-slate-50 border border-slate-100 px-10 py-3 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
        </div>
        <div class="flex items-center gap-2 w-full sm:w-auto">
            <button type="submit" class="flex-1 sm:flex-none h-12 px-8 bg-midnight text-white hover:bg-indigo hover:text-midnight text-[10px] font-black uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-indigo/20">
                Search
            </button>
            <a href="lodging.php" class="w-12 h-12 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-slate-200 transition-all flex items-center justify-center">
                <i class="fas fa-rotate-right"></i>
            </a>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php mysqli_data_seek($result, 0); while($row = mysqli_fetch_assoc($result)): ?>
        <div class="surface-card p-2 overflow-hidden group hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-500">
            <div class="aspect-video relative overflow-hidden bg-slate-100">
                <img src="../<?php echo $row['hotel_image']; ?>" alt="Hotel" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-x-0 bottom-0 p-6 bg-gradient-to-t from-slate-900/40 to-transparent">
                    <span class="px-3 py-1 bg-white/10 backdrop-blur-md text-white text-[8px] font-black uppercase tracking-widest rounded-full border border-white/20">Verified Partner</span>
                </div>
            </div>
            <div class="p-2">
                <h3 class="text-lg font-heading font-black text-slate-900 uppercase tracking-tight mb-2"><?php echo $row['hotel_name']; ?></h3>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-6 flex items-center gap-2">
                    <i class="fas fa-map-pin text-indigo"></i> <?php echo $row['hotel_address']; ?>
                </p>
                
                <div class="space-y-4 py-6 border-y border-slate-50">
                    <div class="flex items-center justify-between text-[10px] font-black uppercase tracking-widest">
                        <span class="text-slate-400">Direct Line</span>
                        <span class="text-slate-900 tracking-tighter"><?php echo $row['hotel_phone']; ?></span>
                    </div>
                </div>

                <div class="mt-8 flex gap-3">
                    <a href="edit_lodging.php?id=<?php echo $row['id']; ?>" class="flex-1 py-4 bg-slate-50 text-slate-600 text-[9px] font-black uppercase tracking-widest rounded-[8px] flex items-center justify-center gap-3 hover:bg-indigo hover:text-midnight transition-all duration-300">
                        Edit <i class="fas fa-edit text-[8px] opacity-40"></i>
                    </a>
                    <button onclick="deleteHotel(<?php echo $row['id']; ?>, '<?php echo addslashes($row['hotel_name']); ?>')" class="w-12 h-12 border border-slate-100 rounded-[8px] text-slate-300 hover:text-rose-500 hover:border-rose-100 hover:bg-rose-50 transition-all flex items-center justify-center">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
        
        <?php if(mysqli_num_rows($result) == 0): ?>
        <div class="lg:col-span-3 py-44 flex flex-col items-center justify-center text-center">
            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-8 border border-slate-100">
                <i class="fas fa-hotel text-slate-200 text-2xl"></i>
            </div>
        <h2 class="text-xs font-black uppercase tracking-[0.3em] text-slate-400 mb-2">No accommodation units found</h2>
            <p class="text-xs text-slate-300 font-medium">The lodging database is currently empty.</p>
        </div>
        <?php endif; ?>
    </div>
</main>

<script>
function deleteHotel(id, name) {
    if(confirm('Are you sure you want to remove ' + name.toUpperCase() + ' from the registry?')) {
        window.location.href = 'delete_lodging.php?id=' + id;
    }
}
</script>

</body>
</html>
