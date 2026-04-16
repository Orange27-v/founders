<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

// Fetch Speakers ordered by position
$query = "SELECT * FROM speakers ORDER BY orderposition ASC, name ASC";
$result = mysqli_query($con, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Speakers | IFC 2026</title>
    <?php include "includes/head.php"; ?>
</head>
<body class="min-h-screen">

<?php include "includes/sidebar.php"; ?>

<main class="main-content transition-all duration-500">
    <!-- Header Strategy -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-8">
        <div>
            <h1 class="font-heading font-black text-3xl text-slate-900 uppercase tracking-tighter mb-2">Speakers & Convener</h1>
            <p class="text-slate-400 text-sm font-medium">Manage the apostolic voices for IFC 2026.</p>
        </div>
        <a href="add_speaker.php" class="px-6 py-3 bg-midnight text-white hover:bg-indigo hover:text-midnight text-[10px] font-black uppercase tracking-widest rounded-[8px] shadow-lg shadow-indigo/20 hover:scale-[1.02] transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Add Speaker
        </a>
    </div>

    <!-- Tier Tabs -->
    <div class="flex items-center gap-8 mb-10 border-b border-slate-200 pb-1">
        <button class="text-[11px] font-black uppercase tracking-widest text-indigo border-b-2 border-indigo pb-3">Active Roster <span class="ml-2 text-slate-300 font-bold"><?php echo mysqli_num_rows($result); ?></span></button>
        <button class="text-[11px] font-black uppercase tracking-widest text-slate-400 pb-3 hover:text-slate-600 transition-colors">Ordering Mode <span class="ml-2 text-slate-300 font-bold">Manual</span></button>
    </div>

    <!-- Speaker Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <div class="surface-card p-2 overflow-hidden group hover:shadow-xl hover:shadow-slate-200/50 transition-all duration-500 border border-slate-100">
            <div class="aspect-square relative overflow-hidden bg-slate-50 border-b border-slate-100">
                <img src="../<?php echo $row['image_path']; ?>" alt="Speaker" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105">
                
                <!-- Position Badge -->
                <div class="absolute top-4 left-4 w-8 h-8 rounded-lg bg-midnight text-white flex items-center justify-center text-[10px] font-black shadow-lg">
                    <?php echo $row['orderposition']; ?>
                </div>

                <div class="absolute inset-x-0 bottom-0 p-6 bg-gradient-to-t from-slate-900/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                    <span class="px-3 py-1 bg-white/10 backdrop-blur-md text-white text-[8px] font-black uppercase tracking-widest rounded-full border border-white/20">Featured Speaker</span>
                </div>
            </div>
            
            <div class="p-2">
                <div class="mb-6">
                    <h3 class="text-lg font-heading font-black text-slate-900 uppercase tracking-tight mb-1"><?php echo $row['name']; ?></h3>
                    <p class="text-[9px] text-indigo font-black uppercase tracking-widest"><?php echo $row['title']; ?></p>
                </div>
                
                <p class="text-[10px] text-slate-400 font-medium leading-relaxed mb-8 line-clamp-3">
                    <?php echo $row['description']; ?>
                </p>
                
                <div class="flex items-center gap-3 pt-6 border-t border-slate-50">
                    <a href="edit_speaker.php?id=<?php echo $row['id']; ?>" class="flex-1 py-3 bg-slate-50 text-slate-600 text-[9px] font-black uppercase tracking-widest rounded-[8px] flex items-center justify-center gap-2 hover:bg-indigo hover:text-midnight transition-all duration-300">
                        <i class="fas fa-edit"></i> Edit Details
                    </a>
                    <button onclick="deleteSpeaker(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>')" class="w-11 h-11 border border-slate-100 text-slate-300 hover:text-rose-500 hover:border-rose-100 hover:bg-rose-50 rounded-[8px] transition-all flex items-center justify-center">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</main>

<script>
function deleteSpeaker(id, name) {
    if(confirm('Are you sure you want to remove ' + name.toUpperCase() + ' from the roster? This cannot be undone.')) {
        window.location.href = 'delete_speaker.php?id=' + id;
    }
}
</script>

</body>
</html>
