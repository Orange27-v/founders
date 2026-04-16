<?php 
require_once "dbconfig.php"; 

/** 
 * IFC 2026 - Attendance Pass & Registration Engine
 * Hardened v2.0 - AJAX + Server-Side Validation
 */
ini_set('display_errors', 0); // Hide raw errors for JSON output
error_reporting(E_ALL);

function sendResponse($status, $message, $extra = []) {
    header('Content-Type: application/json');
    echo json_encode(array_merge(['status' => $status, 'message' => $message], $extra));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $isAjax = isset($_POST['ajax']);

    // Sanitize and Validate
    $title = empty($_POST['title']) ? "Guest" : sanitize($_POST['title']);
    $firstName = sanitize($_POST['fname'] ?? '');
    $lastName = sanitize($_POST['lname'] ?? '');
    $email = sanitize($_POST['email'] ?? ($_POST['mail'] ?? ''));
    $phone = sanitize($_POST['phone'] ?? '');
    $organisation = sanitize($_POST['organisation'] ?? ($_POST['institute'] ?? ''));
    $country = sanitize($_POST['country'] ?? '');
    $state = sanitize($_POST['state'] ?? '');
    $attendanceTypeStr = $_POST['attendance_type'] ?? 'live';
    
    // Server-Side Tactical Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if ($isAjax) sendResponse('error', 'Malformed email frequency detected.');
        header("Location: registration.php?error=" . urlencode("Malformed email frequency."));
        exit();
    }
    
    if (!preg_match('/^\+?[0-9]{10,15}$/', $phone)) {
        if ($isAjax) sendResponse('error', 'Phone frequency must be 10-15 digits.');
        header("Location: registration.php?error=" . urlencode("Phone frequency must be 10-15 digits."));
        exit();
    }

    $attendanceType = ($attendanceTypeStr === 'online') ? 2 : 1;
    $datetime = date("Y-m-d H:i:s");

    // Duplicate Check
    $checkQuery = "SELECT * FROM submission_values WHERE phone_number = '$phone' OR email_address = '$email' LIMIT 1";
    $result = mysqli_query($con, $checkQuery);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $msg = ($row['phone_number'] == $phone) ? "Phone number already exists." : "Email address already registered.";
        
        if ($isAjax) sendResponse('duplicate', $msg, ['id' => $row['participant_id']]);
        
        header("Location: registration.php?error=" . urlencode($msg));
        exit();
    } else {
        $participantId = substr(str_shuffle('88464672637736637736272835367276462588777666655123456789'), 0, 6);
        $qrcodeimage = "$participantId.png";

        $insertQuery = "INSERT INTO `submission_values`
        (`participant_id`, `participant_qr_image`, `title`, `firstname`, `lastname`, `country`, `state`, `phone_number`, `email_address`, `organisation`, `datetime`, `options`, `status`)
        VALUES
        ('$participantId', '$qrcodeimage', '$title', '$firstName', '$lastName', '$country', '$state', '$phone', '$email', '$organisation', '$datetime', '$attendanceType', '1')";

        if (mysqli_query($con, $insertQuery)) {
            if ($isAjax) sendResponse('success', 'Registration successful!', ['id' => $participantId]);
        } else {
            $msg = "Database insertion failed: " . mysqli_error($con);
            if ($isAjax) sendResponse('error', 'Database rejected entry.');
            // Fallback for non-ajax
            die($msg);
        }
    }
} else {
    // Handling GET request (Rendering the Pass)
    $participantId = sanitize($_GET['id'] ?? '');
    if (empty($participantId)) {
        header("Location: registration.php");
        exit();
    }

    $query = "SELECT * FROM submission_values WHERE participant_id = '$participantId' LIMIT 1";
    $result = mysqli_query($con, $query);
    if (!$result || mysqli_num_rows($result) === 0) {
        header("Location: registration.php?error=RecordNotFound");
        exit();
    }
    $row = mysqli_fetch_assoc($result);
    $firstName = $row['firstname'];
    $lastName = $row['lastname'];
    $participantId = $row['participant_id'];
    $title = $row['title'];
    $email = $row['email_address'];
    $phone = $row['phone_number'];
    $attendanceType = ($row['options'] == 2) ? 'Online Participant' : 'In-Person Attendee';
}

$qrLink = "https://internationalfoundersconference.org/status/" . $participantId;
?>


<?php include "includes/header.php"; ?>

<style>
    @import url("https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;900&family=Space+Grotesk:wght@300;700&display=swap");

    :root {
        /* IFC 2026 Brand Theme (April 2026) */
        --vault-bg: #001B2E; /* Deep Navy */
        --vault-glass: rgba(0, 27, 46, 0.6);
        --vault-accent: #00D09C; /* Vibrant Teal */
        --vault-glow: rgba(0, 208, 156, 0.18);
        --hologram-grad: linear-gradient(135deg, #00D09C 0%, #00A37A 55%, #001B2E 100%);
    }

    body {
        background: var(--vault-bg);
        overflow-x: hidden;
    }

    /* Dynamic Mesh Gradient Background */
    .mesh-gradient {
        position: fixed;
        inset: 0;
        z-index: 0;
        background: 
            radial-gradient(circle at 0% 0%, rgba(0, 208, 156, 0.10) 0%, transparent 55%),
            radial-gradient(circle at 100% 100%, rgba(0, 208, 156, 0.08) 0%, transparent 55%),
            radial-gradient(circle at 50% 50%, rgba(255, 255, 255, 0.04) 0%, transparent 60%);
        filter: blur(100px);
        animation: mesh-flow 20s infinite alternate ease-in-out;
    }

    @keyframes mesh-flow {
        0% { transform: scale(1) translate(0, 0); }
        100% { transform: scale(1.2) translate(5%, 5%); }
    }

    .gateway-container {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        padding: 160px 24px 80px;
        position: relative;
        z-index: 10;
        perspective: 1000px;
    }

    /* THE OBSIDIAN VAULT (The Pass) */
    .digital-pass {
        width: 100%;
        max-width: 420px;
        background: var(--vault-glass);
        backdrop-filter: blur(40px) saturate(180%);
        -webkit-backdrop-filter: blur(40px) saturate(180%);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 40px;
        padding: 48px;
        display: flex;
        flex-direction: column;
        gap: 40px;
        box-shadow: 
            0 25px 50px -12px rgba(0, 0, 0, 0.5),
            inset 0 1px 1px rgba(255, 255, 255, 0.1);
        transition: transform 0.1s ease-out, box-shadow 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    /* Glass Glint */
    .digital-pass::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(
            45deg,
            transparent 45%,
            rgba(255, 255, 255, 0.05) 50%,
            transparent 55%
        );
        transform: rotate(-45deg);
        pointer-events: none;
        transition: transform 0.5s ease;
    }

    .digital-pass:hover::before {
        transform: rotate(-45deg) translate(20%, 20%);
    }

    /* Status Bar */
    .status-indicator {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(0, 208, 156, 0.12);
        border: 1px solid rgba(0, 208, 156, 0.25);
        padding: 8px 20px;
        border-radius: 100px;
        align-self: flex-start;
    }

    .status-dot {
        width: 6px;
        height: 6px;
        background: var(--vault-accent);
        border-radius: 50%;
        box-shadow: 0 0 12px var(--vault-accent);
        animation: pulse-glow 2s infinite;
    }

    @keyframes pulse-glow {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.2); }
    }

    .status-text {
        font-family: 'Space Grotesk', sans-serif;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--vault-accent);
    }

    /* Branding & Serial */
    .pass-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .pass-branding {
        font-family: 'Space Grotesk', sans-serif;
        font-weight: 700;
        font-size: 24px;
        letter-spacing: -1px;
        color: white;
    }

    .serial-tag {
        font-family: 'monospace';
        font-size: 11px;
        color: rgba(255, 255, 255, 0.4);
        background: rgba(255, 255, 255, 0.05);
        padding: 4px 10px;
        border-radius: 6px;
        letter-spacing: 1px;
    }

    /* Main Identity Block */
    .identity-vault {
        border-top: 1px solid rgba(255, 255, 255, 0.05);
        padding-top: 40px;
    }

    .attendee-role {
        font-size: 10px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 4px;
        color: var(--vault-accent);
        margin-bottom: 12px;
    }

    .attendee-name {
        font-family: 'Outfit', sans-serif;
        font-size: 32px;
        font-weight: 900;
        color: white;
        line-height: 1.1;
        letter-spacing: -1px;
    }

    /* QR Vault: Recessed scannable area */
    .qr-vault {
        background: white;
        padding: 24px;
        border-radius: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 
            0 10px 30px -10px rgba(0, 0, 0, 0.5),
            inset 0 2px 10px rgba(0, 0, 0, 0.1);
        position: relative;
        z-index: 5;
    }

    #qrcode img {
        width: 100% !important;
        height: 100% !important;
        mix-blend-mode: multiply;
    }

    /* Holographic Mandate Seal */
    .mandate-seal {
        position: absolute;
        bottom: -30px;
        right: -30px;
        width: 140px;
        height: 140px;
        background: var(--hologram-grad);
        border-radius: 50%;
        opacity: 0.15;
        filter: blur(40px);
        pointer-events: none;
        mix-blend-mode: screen;
        transition: all 0.5s ease;
    }

    .digital-pass:hover .mandate-seal {
        opacity: 0.3;
        filter: blur(30px);
        transform: scale(1.2);
    }

    /* Interaction Hub */
    .action-row {
        margin-top: 60px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
        max-width: 420px;
    }

    .pass-btn {
        width: 100%;
        padding: 20px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        font-family: 'Space Grotesk', sans-serif;
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .btn-primary {
        background: white;
        color: var(--vault-bg);
        box-shadow: 0 20px 40px -10px rgba(255, 255, 255, 0.2);
    }

    .btn-primary:hover {
        transform: translateY(-4px);
        background: var(--vault-accent);
        color: var(--vault-bg); /* White-on-teal fails contrast */
        box-shadow: 0 20px 40px -10px rgba(0, 208, 156, 0.35);
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.05);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-secondary:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateY(-2px);
    }

    .footer-link {
        margin-top: 40px;
        color: rgba(255, 255, 255, 0.3);
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 3px;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .footer-link:hover {
        color: var(--vault-accent);
    }

    @media (max-width: 480px) {
        .gateway-container {
            padding-top: 120px;
        }
        .digital-pass {
            padding: 32px;
        }
        .attendee-name {
            font-size: 28px;
        }
    }
</style>

<div class="mesh-gradient"></div>

<main class="gateway-container">
    <div class="digital-pass" id="passCard">
        <!-- Status Indicator -->
        <div class="status-indicator animate-fade-in">
            <div class="status-dot"></div>
            <span class="status-text">Access Authorized</span>
        </div>

        <!-- Header -->
        <div class="pass-header">
            <div class="pass-branding">IFC<span class="text-white/40">2026</span></div>
            <div class="serial-tag">#<?php echo $participantId; ?></div>
        </div>

        <!-- Identity -->
        <div class="identity-vault">
            <div class="attendee-role"><?php echo $attendanceType; ?></div>
            <h1 class="attendee-name"><?php echo $title . '. ' . $firstName . ' ' . $lastName; ?></h1>
        </div>

        <!-- QR Vault -->
        <div class="qr-vault">
            <div id="qrcode"></div>
        </div>

        <!-- Metadata Section (Minimal) -->
        <div class="flex justify-between items-end">
            <div>
                <div class="text-[8px] uppercase tracking-[3px] text-white/30 mb-1">Pass Issued</div>
                <div class="text-[12px] font-bold text-white"><?php echo date('M d, Y'); ?></div>
            </div>
            <div class="text-right">
                <div class="text-[8px] uppercase tracking-[3px] text-white/30 mb-1">Gateway location</div>
                <div class="text-[12px] font-bold text-white">Dreamland</div>
            </div>
        </div>

        <!-- Holographic Seal (Decorative) -->
        <div class="mandate-seal" id="iridescentSeal"></div>
    </div>

    <!-- Action Hub -->
    <div class="action-row animate-fade-in delay-300">
        <button id="downloadPass" class="pass-btn btn-primary">
            <i class="fas fa-arrow-down"></i> Save to Device
        </button>
        <button onclick="addEventToGoogleCalendar()" class="pass-btn btn-secondary">
            <i class="fas fa-calendar-alt"></i> Mark Calendar
        </button>
    </div>

    <a href="registration.php" class="footer-link">
        <i class="fas fa-plus mr-2"></i> Register New Founder
    </a>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // High-Fidelity QR Initialization
    new QRCode(document.getElementById("qrcode"), {
        text: "<?php echo $qrLink; ?>",
        width: 320,
        height: 320,
        colorDark : "#001B2E",
        colorLight : "#ffffff",
        correctLevel : QRCode.CorrectLevel.H
    });

    // 3D Tilt & Holographic Interaction Logic
    const card = document.getElementById('passCard');
    const seal = document.getElementById('iridescentSeal');
    
    document.addEventListener('mousemove', (e) => {
        const xAxis = (window.innerWidth / 2 - e.pageX) / 45;
        const yAxis = (window.innerHeight / 2 - e.pageY) / 45;
        
        card.style.transform = `rotateY(${xAxis}deg) rotateX(${yAxis}deg)`;
        
        // Move Iridescent Seal inversely
        const sX = (e.pageX / window.innerWidth) * 50 - 25;
        const sY = (e.pageY / window.innerHeight) * 50 - 25;
        seal.style.transform = `translate(${sX}px, ${sY}px)`;
    });

    // Reset rotation on leave
    document.addEventListener('mouseleave', () => {
        card.style.transform = `rotateY(0deg) rotateX(0deg)`;
    });

    // Handle Asset Storage
    document.getElementById('downloadPass').addEventListener('click', () => {
        const img = document.querySelector('#qrcode img');
        if (img) {
            const link = document.createElement('a');
            link.download = 'IFC_2026_Vault_Pass.png';
            link.href = img.src;
            link.click();
        }
    });
});

function addEventToGoogleCalendar() {
    const startDate = '20260721T080000Z';
    const endDate = '20260723T200000Z';
    const title = encodeURIComponent('IFC 2026: Generation of Global Impact');
    const location = encodeURIComponent('Dreamland Master\'s City, Effurun, Nigeria');
    const details = encodeURIComponent('Gateway Entry Pass ID: <?php echo $participantId; ?>');
    
    const googleCalendarUrl = `https://www.google.com/calendar/render?action=TEMPLATE&dates=${startDate}/${endDate}&location=${location}&text=${title}&details=${details}`;
    window.open(googleCalendarUrl, '_blank');
}
</script>

<?php include "includes/footer.php"; ?>
