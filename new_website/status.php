<?php 
session_start();
// unset($_SESSION['success']);
require_once "dbconfig.php"; 

/** 
 * IFC 2026 - Apostolic Status Decoder
 * Secured Check-in Portal v2.0
 * Logic: PIN Authorization -> Automatic Attendance Logging
 */
// Ensure Global Charset Alignment
mysqli_set_charset($con, "utf8mb4");

$isAuthorized = (isset($_SESSION['success']) && $_SESSION['success'] == 202601);
$code = $_GET['code'] ?? '';
$participant = null;
$attendance_status = 'pending'; // pending, verified, already_logged, not_found

// --- Phase 1: Decoding Logic (Authorized Scanners Only) ---
if ($isAuthorized && !empty($code)) {
    // Rigid Sanitization 
    $code = strtoupper(trim(mysqli_real_escape_string($con, str_replace("-", " ", $code))));
    
    // Perimeter Lookup (Direct Query with LIKE fallback for resilience)
    $checkQuery = "SELECT * FROM submission_values WHERE participant_id = '$code' OR participant_id LIKE '$code' LIMIT 1";
    $result = mysqli_query($con, $checkQuery);
    
    // Diagnostic Sentinel (Hidden)
    echo "<!-- TACTICAL DIAGNOSTIC: Query [$checkQuery] | Code [$code] -->";
    
    if ($result && mysqli_num_rows($result) > 0) {
        $participant = mysqli_fetch_assoc($result);
        $attendee_id = $participant['participant_id'];
        
        // Check for existing presence today
        $today = date('Y-m-d');
        $presenceQuery = "SELECT id FROM attendance WHERE participant_id = '$attendee_id' AND DATE(datetime) = '$today' LIMIT 1";
        $presenceResult = mysqli_query($con, $presenceQuery);
        
        if ($presenceResult && mysqli_num_rows($presenceResult) > 0) {
            $attendance_status = 'already_logged';
        } else {
            // --- Phase 2: Automatic Territorial Logging (Legacy Sync) ---
            $title = sanitize($participant['title']);
            $fname = sanitize($participant['firstname']);
            $lname = sanitize($participant['lastname']);
            $country = sanitize($participant['country']);
            $state = sanitize($participant['state']);
            $phone = sanitize($participant['phone_number']);
            $email = sanitize($participant['email_address']);
            $org = sanitize($participant['organisation']);
            $datetime = date("Y-m-d H:i:s");
            
            $logQuery = "INSERT INTO `attendance`(`participant_id`, `title`, `firstname`, `lastname`, `country`, `state`, `phone_number`, `email_address`, `organisation`, `datetime`) 
                         VALUES ('$attendee_id', '$title', '$fname', '$lname', '$country', '$state', '$phone', '$email', '$org', '$datetime')";
            
            if (mysqli_query($con, $logQuery)) {
                $attendance_status = 'verified';
            } else {
                $attendance_status = 'error';
            }
        }
    } else {
        $attendance_status = 'not_found';
    }
}

include "includes/header.php"; 
?>

<section class="min-h-screen bg-midnight flex flex-col items-center justify-center py-40 px-6 relative overflow-hidden">
    <!-- Immersive Background -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-[10%] left-[10%] w-[40%] h-[40%] bg-indigo/10 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute bottom-[10%] right-[10%] w-[40%] h-[40%] bg-violet/5 rounded-full blur-[120px]"></div>
    </div>

    <div class="max-w-xl w-full relative z-10">
        
        <?php if (!$isAuthorized): ?>
        <!-- STEP 1: CHECK-IN PORTAL (PIN Required) -->
        <div class="bg-white/5 backdrop-blur-2xl rounded-none shadow-2xl border border-white/10 p-10 md:p-16 text-center animate-fade-up">
            <div class="text-indigo text-[9px] font-black uppercase tracking-[0.6em] mb-6">Security Access</div>
            <h2 class="text-3xl md:text-4xl text-white font-heading font-black tracking-tighter uppercase mb-6">Staff <br><span class="text-indigo">Authorization</span></h2>
            <div class="h-1 w-20 bg-indigo mx-auto mb-10"></div>
            
            <p class="text-white/40 text-[10px] font-black uppercase tracking-widest mb-12 italic">"Admin verification required for attendance access."</p>

            <div class="flex gap-2 justify-center mb-10" id="pin-container">
                <?php for($i=0; $i<6; $i++): ?>
                <input type="password" maxlength="1" class="pin-input w-12 h-16 bg-white/5 border-2 border-white/10 rounded-none text-center text-2xl font-black text-white focus:border-indigo focus:bg-white/10 transition-all outline-none">
                <?php endfor; ?>
            </div>

            <button onclick="submitPin()" id="pin-submit" class="w-full py-5 bg-grad-evenza text-white text-[10px] font-black uppercase tracking-widest shadow-2xl shadow-indigo/20 active:scale-95 transition-all">
                Authorize Scanner <i class="fas fa-lock-open ml-4 text-[10px]"></i>
            </button>
        </div>

        <?php elseif ($attendance_status === 'pending'): ?>
        <!-- STEP 2: PARTICIPANT CHECK-IN (Scanning Mode) -->
        <div class="bg-white rounded-none shadow-2xl border border-indigo/10 p-10 md:p-16 text-center animate-fade-up">
            <div class="flex justify-between items-center mb-10">
                <div class="text-indigo text-[9px] font-black uppercase tracking-widest flex items-center gap-3">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-ping"></span> Scanner Active
                </div>
                <button onclick="logoutScanner()" class="text-midnight/20 hover:text-rose-500 text-[8px] font-black uppercase tracking-widest transition-all">
                    Reset Portal <i class="fas fa-power-off ml-2"></i>
                </button>
            </div>

            <h2 class="text-3xl md:text-4xl text-midnight font-heading font-black tracking-tighter uppercase mb-6">Verify <br><span class="text-indigo">Status</span></h2>
            <div class="h-1 w-20 bg-indigo mx-auto mb-10"></div>
            
            <form action="status.php" method="GET" onsubmit="updateFinalValue()" class="space-y-8">
                <div class="space-y-4">
                    <label class="text-midnight/40 text-[9px] font-black uppercase tracking-[0.3em]">6-Digit Participant Code</label>
                    <div class="flex gap-2 justify-center" id="otp-container">
                        <?php for($i=0; $i<6; $i++): ?>
                        <input type="text" maxlength="1" class="otp-input w-12 h-16 md:w-16 md:h-20 bg-slate-50 border-2 border-slate-100 rounded-none text-center text-2xl font-black text-midnight focus:border-indigo focus:bg-white transition-all outline-none uppercase" required>
                        <?php endfor; ?>
                        <input type="hidden" name="code" id="final-code">
                    </div>
                </div>
                
                <button type="submit" class="w-full evenza-btn !rounded-[4px] !py-5 bg-grad-evenza shadow-xl shadow-indigo/20">
                    Decode & Verify <i class="fas fa-satellite-dish ml-4 text-[10px]"></i>
                </button>
            </form>

            <a href="manualSearch.php" class="mt-8 inline-block text-[9px] font-black uppercase tracking-widest text-indigo hover:underline">
                <i class="fas fa-search mr-2"></i> Authorized Manual Search
            </a>
        </div>

        <?php else: ?>
        <!-- STEP 3: VERIFICATION RESULTS (Automatic Logging Complete) -->
        <div class="bg-white rounded-none shadow-2xl overflow-hidden border-2 <?php 
            echo $attendance_status === 'verified' ? 'border-emerald-500' : 
                ($attendance_status === 'already_logged' ? 'border-amber-400' : 'border-rose-500'); 
        ?> animate-fade-up">
            
            <div class="p-12 md:p-16 text-center relative overflow-hidden">
                <?php if ($attendance_status === 'verified'): ?>
                    <div class="mb-8 relative inline-block">
                        <div class="absolute inset-0 bg-emerald-500/20 blur-2xl rounded-full scale-150 animate-pulse"></div>
                        <div class="w-24 h-24 bg-emerald-500 rounded-full flex items-center justify-center text-white relative z-10">
                            <i class="fas fa-check text-4xl"></i>
                        </div>
                    </div>
                    <div class="text-emerald-600 text-[10px] font-black uppercase tracking-[0.6em] mb-4">Participant Verified</div>
                    <h2 class="text-3xl md:text-4xl text-midnight font-heading font-black tracking-tighter uppercase mb-2">Check-in <br>Successful</h2>
                    <p class="text-midnight/40 text-sm mt-6 leading-relaxed italic"> Attendance recorded successfully.</p>
                
                <?php elseif ($attendance_status === 'already_logged'): ?>
                    <div class="mb-8 relative inline-block">
                        <div class="absolute inset-0 bg-amber-400/20 blur-2xl rounded-full scale-150 animate-pulse"></div>
                        <div class="w-24 h-24 bg-amber-400 rounded-full flex items-center justify-center text-white relative z-10">
                            <i class="fas fa-history text-4xl"></i>
                        </div>
                    </div>
                    <div class="text-amber-600 text-[10px] font-black uppercase tracking-[0.6em] mb-4">Duplicate Presence</div>
                    <h2 class="text-3xl md:text-4xl text-midnight font-heading font-black tracking-tighter uppercase mb-2">Already <br>Logged</h2>
                    <p class="text-midnight/40 text-sm mt-6 leading-relaxed">This practitioner has already logged presence today.</p>

                <?php else: ?>
                    <div class="mb-8 relative inline-block">
                        <div class="absolute inset-0 bg-rose-500/20 blur-2xl rounded-full scale-150 animate-pulse"></div>
                        <div class="w-24 h-24 bg-rose-500 rounded-full flex items-center justify-center text-white relative z-10">
                            <i class="fas fa-ban text-4xl"></i>
                        </div>
                    </div>
                    <div class="text-rose-600 text-[10px] font-black uppercase tracking-[0.6em] mb-4">Verification Error</div>
                    <h2 class="text-3xl md:text-2xl text-midnight font-heading font-black tracking-tighter uppercase mb-2">Participant ID Not Found</h2>
                    <p class="text-midnight/40 text-sm mt-6 leading-relaxed">Participant code <span class="text-rose-600 font-bold"><?php echo htmlspecialchars($code); ?></span> was not found in our records.</p>
                <?php endif; ?>
               
            </div>

            <?php if ($participant): ?>
            <div class="bg-slate-50 border-t border-slate-100 p-10 grid grid-cols-2 gap-8 text-left">
                <div>
                    <label class="text-midnight/40 text-[8px] font-black uppercase tracking-[0.3em] mb-2 block">Participant ID</label>
                    <p class="font-heading font-black text-midnight text-sm"><?php echo htmlspecialchars($participant['participant_id']); ?></p>
                </div>
                <div>
                    <label class="text-midnight/40 text-[8px] font-black uppercase tracking-[0.3em] mb-2 block">Name</label>
                    <p class="font-heading font-black text-midnight text-sm"><?php echo htmlspecialchars($participant['firstname'] . ' ' . $participant['lastname']); ?></p>
                </div>
                <div>
                    <label class="text-midnight/40 text-[8px] font-black uppercase tracking-[0.3em] mb-2 block">Phone Number</label>
                    <p class="font-heading font-black text-midnight text-sm"><?php echo htmlspecialchars($participant['phone_number']); ?></p>
                </div>
                <div>
                    <label class="text-midnight/40 text-[8px] font-black uppercase tracking-[0.3em] mb-2 block">Email Address</label>
                    <p class="font-heading font-black text-midnight text-sm truncate"><?php echo htmlspecialchars($participant['email_address']); ?></p>
                </div>
                <div class="col-span-2">
                    <label class="text-midnight/40 text-[8px] font-black uppercase tracking-[0.3em] mb-2 block">Organisation / Ministry</label>
                    <p class="font-heading font-black text-midnight text-sm truncate"><?php echo htmlspecialchars($participant['organisation']); ?></p>
                </div>
            </div>

            <div class="p-8 text-center bg-white border-t border-slate-100">
                <a href="status.php" class="text-[10px] font-black uppercase tracking-[0.4em] text-indigo hover:text-midnight transition-all">
                    <i class="fas fa-redo-alt mr-3"></i> Check Next Participant
                </a>
            </div>
            <?php endif; ?>

        </div>
        <?php endif; ?>

    </div>
</section>

<script>
// Logic: Authorization UI Handlers
async function submitPin() {
    const inputs = document.querySelectorAll('.pin-input');
    let pin = '';
    inputs.forEach(input => pin += input.value);
    
    if (pin.length < 6) return;
    
    const btn = document.getElementById('pin-submit');
    btn.disabled = true;
    btn.innerText = 'AUTHENTICATING...';
    
    try {
        const formData = new FormData();
        formData.append('code', pin);
        const response = await fetch('verifyAdmin.php', { method: 'POST', body: formData });
        const result = await response.json();
        
        if (result.status === 'success') {
            window.location.reload();
        } else {
            alert(result.message);
            inputs.forEach(input => input.value = '');
            inputs[0].focus();
            btn.disabled = false;
            btn.innerText = 'AUTHORIZE SCANNER';
        }
    } catch (e) {
        alert("Sector Alert: Authorization mandate unreachable.");
        btn.disabled = false;
        btn.innerText = 'AUTHORIZE SCANNER';
    }
}

function logoutScanner() {
    if (confirm("Reset perimeter authorization? You will need the Admin PIN to re-enter.")) {
        fetch('logoutScanner.php').then(() => window.location.href = 'status.php');
    }
}

// Logic: Decoder UI Handlers
function updateFinalValue() {
    const inputs = document.querySelectorAll('.otp-input');
    const finalInput = document.getElementById('final-code');
    let code = '';
    inputs.forEach(input => code += input.value.toUpperCase());
    finalInput.value = code;
}

function addEventToGoogleCalendar() {
    const startDate = '20260721';
    const endDate = '20260724';
    const title = encodeURIComponent('IFC 2026: Generation of Global Impact');
    const location = encodeURIComponent('The Master\'s City International Church');
    const details = encodeURIComponent('International Founders Conference 2026. A generational, definite and bespoke meeting for Founders, Ministry Heads and Marketplace Leaders.');
    
    const googleCalendarUrl = `https://www.google.com/calendar/render?action=TEMPLATE&dates=${startDate}/${endDate}&location=${location}&text=${title}&details=${details}`;
    window.open(googleCalendarUrl, '_blank');
}

document.addEventListener('DOMContentLoaded', () => {
    // PIN Input Flow
    const pinInputs = document.querySelectorAll('.pin-input');
    pinInputs.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            if (e.target.value.length === 1 && index < pinInputs.length - 1) {
                pinInputs[index + 1].focus();
            }
            if (index === pinInputs.length - 1 && e.target.value.length === 1) {
                submitPin();
            }
        });
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                pinInputs[index - 1].focus();
            }
        });
    });

    // Participant Code Flow
    const otpInputs = document.querySelectorAll('.otp-input');
    if (otpInputs.length > 0) {
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', (e) => {
                if (e.target.value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
                updateFinalValue();
            });
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Backspace' && !e.target.value && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
            input.addEventListener('paste', (e) => {
                e.preventDefault();
                const pasteData = e.clipboardData.getData('text').toUpperCase().slice(0, 6);
                pasteData.split('').forEach((char, i) => {
                    if (otpInputs[i]) otpInputs[i].value = char;
                });
                updateFinalValue();
            });
        });
    }
});
</script>

<?php include "includes/footer.php"; ?>
