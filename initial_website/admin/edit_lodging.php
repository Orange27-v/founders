<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$query = "SELECT * FROM hotel_bookings WHERE id = $id";
$result = mysqli_query($con, $query);
$hotel = mysqli_fetch_assoc($result);

if (!$hotel) {
    header("Location: lodging.php");
    exit();
}

$message = "";
$status = "";

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($con, $_POST['hotel_name']);
    $address = mysqli_real_escape_string($con, $_POST['hotel_address']);
    $phone = mysqli_real_escape_string($con, $_POST['hotel_phone']);
    $website = mysqli_real_escape_string($con, $_POST['hotel_website']);
    
    $db_image_path = $hotel['hotel_image'];

    // Image Upload Logic (Optional on Edit)
    if (!empty($_FILES["hotel_image"]["name"])) {
        $target_dir = "../assets/img/hotels/";
        $imageFileType = strtolower(pathinfo($_FILES["hotel_image"]["name"], PATHINFO_EXTENSION));
        $new_filename = "hotel_" . time() . "." . $imageFileType;
        $target_file = $target_dir . $new_filename;
        
        if (move_uploaded_file($_FILES["hotel_image"]["tmp_name"], $target_file)) {
            $db_image_path = "assets/img/hotels/" . $new_filename;
        }
    }

    $update_query = "UPDATE hotel_bookings SET 
                     hotel_name = '$name', 
                     hotel_address = '$address', 
                     hotel_phone = '$phone', 
                     hotel_website = '$website', 
                     hotel_image = '$db_image_path' 
                     WHERE id = $id";
    
    if (mysqli_query($con, $update_query)) {
        $message = "Hotel partnership details updated successfully.";
        $status = "success";
        // Refresh local data
        $hotel['hotel_name'] = $name;
        $hotel['hotel_address'] = $address;
        $hotel['hotel_phone'] = $phone;
        $hotel['hotel_website'] = $website;
        $hotel['hotel_image'] = $db_image_path;
    } else {
        $message = "Update failed: " . mysqli_error($con);
        $status = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Hotel | IFC 2026 Admin</title>
    <?php include "includes/head.php"; ?>
</head>
<body class="min-h-screen">

<?php include "includes/sidebar.php"; ?>

<main class="main-content transition-all duration-500">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-8">
        <div>
            <div class="flex items-center gap-4 mb-2">
                <a href="lodging.php" class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo hover:border-indigo transition-all">
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
                <h1 class="font-heading font-black text-3xl text-slate-900 uppercase tracking-tighter">Edit Hotel</h1>
            </div>
            <p class="text-slate-400 text-sm font-medium">Refining the details for <?php echo $hotel['hotel_name']; ?>.</p>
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
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Hotel Name</label>
                    <input type="text" name="hotel_name" required value="<?php echo htmlspecialchars($hotel['hotel_name']); ?>" class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Phone Number</label>
                    <input type="text" name="hotel_phone" required value="<?php echo htmlspecialchars($hotel['hotel_phone']); ?>" class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <div class="md:col-span-2 space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Address</label>
                    <input type="text" name="hotel_address" required value="<?php echo htmlspecialchars($hotel['hotel_address']); ?>" class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Website</label>
                    <input type="url" name="hotel_website" required value="<?php echo htmlspecialchars($hotel['hotel_website']); ?>" class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Hotel Image (Leave empty to keep current)</label>
                    <div class="relative group">
                        <input type="file" name="hotel_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl px-6 py-4 text-[11px] font-black uppercase text-slate-400 flex items-center justify-center gap-3 group-hover:bg-slate-100 group-hover:border-indigo/20 transition-all">
                            <i class="fas fa-hotel text-lg opacity-40"></i>
                            <span id="file-label">Change Hotel Image</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-10 border-t border-slate-50">
                <button type="submit" name="submit" class="px-10 py-4 bg-midnight text-white hover:bg-indigo hover:text-midnight text-[10px] font-black uppercase tracking-widest rounded-xl shadow-lg shadow-indigo/20 hover:scale-[1.02] transition-all flex items-center gap-3">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <a href="lodging.php" class="px-10 py-4 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-slate-200 transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</main>

<script>
    document.querySelector('input[type="file"]').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : "Change Hotel Image";
        document.getElementById('file-label').textContent = fileName;
    });
</script>

</body>
</html>
