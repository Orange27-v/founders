<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM speakers WHERE id = $id";
$result = mysqli_query($con, $query);
$speaker = mysqli_fetch_assoc($result);

if (!$speaker) {
    header("Location: speakers.php");
    exit();
}

$message = "";
$status = "";

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $orderposition = (int)$_POST['orderposition'];
    
    $image_path = $speaker['image_path']; // Keep existing by default

    // Image Upload Logic (Optional on Edit)
    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../assets/img/speakers/";
        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        $new_filename = "speaker_" . time() . "." . $imageFileType;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image_path = "assets/img/speakers/" . $new_filename;
        }
    }

    $update_query = "UPDATE speakers SET 
                     name = '$name', 
                     title = '$title', 
                     description = '$description', 
                     image_path = '$image_path', 
                     orderposition = $orderposition 
                     WHERE id = $id";
    
    if (mysqli_query($con, $update_query)) {
        $message = "Speaker profile synchronized successfully.";
        $status = "success";
        // Refresh local data
        $speaker['name'] = $name;
        $speaker['title'] = $title;
        $speaker['description'] = $description;
        $speaker['image_path'] = $image_path;
        $speaker['orderposition'] = $orderposition;
    } else {
        $message = "Update failed: " . mysqli_error($con);
        $status = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Speaker | IFC 2026 Admin</title>
    <?php include "includes/head.php"; ?>
</head>
<body class="min-h-screen">

<?php include "includes/sidebar.php"; ?>

<main class="main-content transition-all duration-500">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-8">
        <div>
            <div class="flex items-center gap-4 mb-2">
                <a href="speakers.php" class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo hover:border-indigo transition-all">
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
                <h1 class="font-heading font-black text-3xl text-slate-900 uppercase tracking-tighter">Edit Speaker</h1>
            </div>
            <p class="text-slate-400 text-sm font-medium">Refining the profile of <?php echo $speaker['name']; ?>.</p>
        </div>
    </div>

    <?php if ($message): ?>
    <div class="mb-10 p-6 rounded-2xl <?php echo $status == 'success' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-rose-50 text-rose-600 border border-rose-100'; ?> flex items-center gap-4 animate-in fade-in slide-in-from-top-4 duration-500">
        <i class="fas <?php echo $status == 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> text-xl"></i>
        <p class="text-[11px] font-black uppercase tracking-widest"><?php echo $message; ?></p>
    </div>
    <?php endif; ?>

    <div class="max-w-4xl">
        <form method="POST" enctype="multipart/form-data" class="surface-card p-10 shadow-sm border border-slate-100">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Full Name</label>
                    <input type="text" name="name" required value="<?php echo htmlspecialchars($speaker['name']); ?>" class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Ministry / Title</label>
                    <input type="text" name="title" required value="<?php echo htmlspecialchars($speaker['title']); ?>" class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <div class="md:col-span-2 space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Brief Biography</label>
                    <textarea name="description" required rows="6" class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all resize-none"><?php echo htmlspecialchars($speaker['description']); ?></textarea>
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Order Position</label>
                    <input type="number" name="orderposition" required value="<?php echo $speaker['orderposition']; ?>" class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Portrait Image (Leave empty to keep current)</label>
                    <div class="relative group">
                        <input type="file" name="image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl px-6 py-4 text-[11px] font-black uppercase text-slate-400 flex items-center justify-center gap-3 group-hover:bg-slate-100 group-hover:border-indigo/20 transition-all">
                            <i class="fas fa-image text-lg opacity-40"></i>
                            <span id="file-label">Change Portrait</span>
                        </div>
                    </div>
                    <?php if ($speaker['image_path']): ?>
                        <p class="text-[9px] text-slate-300 font-bold mt-2">Current filename: <?php echo basename($speaker['image_path']); ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-10 border-t border-slate-50">
                <button type="submit" name="submit" class="px-10 py-4 bg-midnight text-white hover:bg-indigo hover:text-midnight text-[10px] font-black uppercase tracking-widest rounded-xl shadow-lg shadow-indigo/20 hover:scale-[1.02] transition-all flex items-center gap-3">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="speakers.php" class="px-10 py-4 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-slate-200 transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</main>

<script>
    document.querySelector('input[type="file"]').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : "Change Portrait";
        document.getElementById('file-label').textContent = fileName;
    });
</script>

</body>
</html>
