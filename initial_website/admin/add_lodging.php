<?php
require_once "includes/auth_check.php";
require_once "../dbconfig.php";

$message = "";
$status = "";

if (isset($_POST['submit'])) {
    $name = mysqli_real_escape_string($con, $_POST['hotel_name']);
    $address = mysqli_real_escape_string($con, $_POST['hotel_address']);
    $phone = mysqli_real_escape_string($con, $_POST['hotel_phone']);
    $website = mysqli_real_escape_string($con, $_POST['hotel_website']);
    
    // Image Upload Logic
    $target_dir = "../assets/img/hotels/"; 
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $imageFileType = strtolower(pathinfo($_FILES["hotel_image"]["name"], PATHINFO_EXTENSION));
    $new_filename = "hotel_" . time() . "." . $imageFileType;
    $target_file = $target_dir . $new_filename;
    $db_image_path = "assets/img/hotels/" . $new_filename;

    if (move_uploaded_file($_FILES["hotel_image"]["tmp_name"], $target_file)) {
        $query = "INSERT INTO hotel_bookings (hotel_name, hotel_address, hotel_phone, hotel_website, hotel_image) 
                  VALUES ('$name', '$address', '$phone', '$website', '$db_image_path')";
        
        if (mysqli_query($con, $query)) {
            $message = "Hotel added successfully. It is now live in the Hotels.";
            $status = "success";
        } else {
            $message = "Error adding hotel: " . mysqli_error($con);
            $status = "error";
        }
    } else {
        $message = "Image upload failed. Please check the file and try again.";
        $status = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Hotel | IFC 2026</title>
    <?php include "includes/head.php"; ?>
</head>
<body class="min-h-screen">

<?php include "includes/sidebar.php"; ?>

<main class="main-content transition-all duration-500">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-8">
        <div>
            <div class="flex items-center gap-4 mb-2">
                <a href="lodging.php" class="w-10 h-10 rounded-full bg-white border border-slate-200 flex items-center justify-center text-slate-400 hover:text-indigo hover:border-indigo transition-all">
                    <i class="fas fa-arrow-left text-xs"></i>
                </a>
                <h1 class="font-heading font-black text-3xl text-slate-900 uppercase tracking-tighter">Add Hotel</h1>
            </div>
            <p class="text-slate-400 text-sm font-medium">Add a new hotel partner for IFC 2026.</p>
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
                <!-- Hotel Name -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Hotel Name</label>
                    <input type="text" name="hotel_name" required placeholder="e.g. Grand Regency Hotel" class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <!-- Hotel Phone -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Phone Number</label>
                    <input type="text" name="hotel_phone" required placeholder="+234 ..." class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <!-- Hotel Address -->
                <div class="md:col-span-2 space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Address</label>
                    <input type="text" name="hotel_address" required placeholder="Full physical address..." class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <!-- Hotel Website -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Website</label>
                    <input type="url" name="hotel_website" required placeholder="https://..." class="w-full bg-slate-50 border border-slate-100 px-6 py-4 text-[11px] font-medium rounded-xl focus:outline-none focus:border-indigo/30 transition-all">
                </div>

                <!-- Hotel Image -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Hotel Image</label>
                    <div class="relative group">
                        <input type="file" name="hotel_image" required accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full bg-slate-50 border-2 border-dashed border-slate-200 rounded-xl px-6 py-4 text-[11px] font-black uppercase text-slate-400 flex items-center justify-center gap-3 group-hover:bg-slate-100 group-hover:border-indigo/20 transition-all">
                            <i class="fas fa-cloud-upload text-lg opacity-40"></i>
                            <span id="file-label">Select Image</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-10 border-t border-slate-50">
                <button type="submit" name="submit" class="px-10 py-4 bg-midnight text-white hover:bg-indigo hover:text-midnight text-[10px] font-black uppercase tracking-widest rounded-xl shadow-lg shadow-indigo/20 hover:scale-[1.02] transition-all flex items-center gap-3">
                    <i class="fas fa-building"></i> Add Hotel
                </button>
                <a href="lodging.php" class="px-10 py-4 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-slate-200 transition-all">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</main>

<script>
    // File input label update logic
    document.querySelector('input[type="file"]').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : "Select Image";
        document.getElementById('file-label').textContent = fileName;
    });
</script>

</body>
</html>
