<?php
require_once "dbconfig.php";

/**
 * IFC 2026 - Search Registry (AJAX)
 * Searches the Master Registry for Access Control.
 */

$query = sanitize($_GET['q'] ?? '');

if (empty($query)) {
    exit('<div class="py-10 text-center text-slate-300 font-bold uppercase text-[9px] tracking-widest">No search keywords.</div>');
}

// 1. Search Master Registry (submission_values)
$sql = "SELECT id, participant_id, firstname, lastname, email_address, organisation, options 
        FROM submission_values 
        WHERE (firstname LIKE '%$query%' 
        OR lastname LIKE '%$query%' 
        OR CONCAT(firstname, ' ', lastname) LIKE '%$query%'
        OR email_address LIKE '%$query%' 
        OR phone_number LIKE '%$query%'
        OR participant_id LIKE '%$query%')
        AND options = 1 
        LIMIT 10";

$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $fullName = $row['firstname'] . ' ' . $row['lastname'];
        $id = $row['participant_id'];
        
        // 2. Check Admittance Status
        $checkQuery = "SELECT id FROM attendance WHERE participant_id = '$id' LIMIT 1";
        $checkResult = mysqli_query($con, $checkQuery);
        $isAdmitted = (mysqli_num_rows($checkResult) > 0);
        
        echo '
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center p-8 bg-white rounded-[4px] mb-6 shadow-sm border-l-8 ' . ($isAdmitted ? 'border-emerald-500' : 'border-indigo') . ' transition-all hover:translate-x-2 animate-fade-in group">
            <div class="mb-6 sm:mb-0">
                <h4 class="text-midnight font-black text-xl uppercase tracking-tighter">' . $fullName . '</h4>
                <div class="flex items-center gap-3 mt-2">
                    <span class="font-mono text-[10px] text-indigo font-black tracking-widest">' . $id . '</span>
                    <span class="text-[9px] text-slate-300 font-black uppercase tracking-widest">' . $row['organisation'] . '</span>
                </div>
            </div>
            <div class="w-full sm:w-auto">
                ' . ($isAdmitted ? 
                    '<div class="flex items-center gap-2 px-6 py-3 bg-emerald-50 text-emerald-500 rounded-[4px] text-[10px] font-black tracking-widest uppercase">
                        <i class="fas fa-check-circle"></i> Already Admitted
                    </div>' : 
                    '<button class="w-full sm:w-auto px-8 py-4 bg-midnight text-white hover:bg-indigo hover:text-midnight text-[10px] font-black uppercase tracking-widest rounded-[4px] shadow-lg shadow-indigo/20 transition-all flex items-center justify-center gap-3" 
                             onclick="confirmCheckin(\'' . $id . '\', \'' . addslashes($fullName) . '\')">
                        Confirm Admittance <i class="fas fa-arrow-right-long text-[8px]"></i>
                    </button>'
                ) . '
            </div>
        </div>';
    }
} else {
    echo '
    <div class="py-20 text-center opacity-40 animate-fade-in">
        <div class="text-6xl mb-6 text-indigo"><i class="fas fa-user-xmark"></i></div>
        <p class="font-heading font-black text-midnight uppercase tracking-widest text-xs">Record Not Found</p>
        <p class="text-sm text-slate-400 mt-2">Please verify the Participant ID or Email address matches the registry.</p>
    </div>';
}
?>
