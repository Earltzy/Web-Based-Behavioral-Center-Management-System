<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

include '../connection/dbconnection.php';
include '../components/header.php';
include '../components/navbar_center.php';

// ✅ Get center ID from logged-in user
$username = $_SESSION['username'];
$getCenter = $conn->prepare("SELECT center_Id FROM user WHERE username = ?");
$getCenter->bind_param("s", $username);
$getCenter->execute();
$resCenter = $getCenter->get_result();
$centerId = 0;
if ($resCenter->num_rows > 0) {
    $centerId = $resCenter->fetch_assoc()['center_Id'];
}
$getCenter->close();

// ✅ Fetch progress for this center
$sqlProgress = "SELECT 
    pp.Id,
    a.patient_name,
    pp.Date,
    pp.Details,
    pp.appointment_id,
    u.first_name AS therapist_first_name,
    u.last_name AS therapist_last_name
FROM patient_progress pp
LEFT JOIN appointments a ON pp.appointment_id = a.id
LEFT JOIN user u ON pp.therapist_id = u.id
WHERE a.centerId = ?
ORDER BY pp.Date DESC";

$stmtProgress = $conn->prepare($sqlProgress);
$stmtProgress->bind_param("i", $centerId);
$stmtProgress->execute();
$resultProgress = $stmtProgress->get_result();

$patientProgress = [];
if ($resultProgress->num_rows > 0) {
    while ($row = $resultProgress->fetch_assoc()) {
        $patientProgress[] = $row;
    }
}
$stmtProgress->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Center Patient Progress Tracking</title>
    <style>
        .print-btn {
            background-color: #556673 !important;
            color: white !important;
            padding: 5px 10px !important;
            border: none !important;
            border-radius: 3px !important;
            cursor: pointer !important;
            font-size: 12px !important;
            text-decoration: none !important;
            display: inline-block !important;
        }
        .print-btn:hover {
            background-color: #445161 !important;
        }
        .download-btn {
            background-color: #21C4D7 !important;
            color: white !important;
            padding: 5px 10px !important;
            border: none !important;
            border-radius: 3px !important;
            cursor: pointer !important;
            font-size: 12px !important;
            text-decoration: none !important;
            display: inline-block !important;
        }
        .download-btn:hover {
            background-color: #1ba9b9 !important;
        }
        .no-results {
            display: none;
        }
        /* New styles for separated columns matching the reference */
        .activity-column {
            max-width: 200px;
            word-wrap: break-word;
        }
        .score-column {
            max-width: 80px;
            text-align: center;
            word-wrap: break-word;
        }
        .dealing-column {
            max-width: 200px;
            word-wrap: break-word;
        }
        .behavior-column {
            max-width: 200px;
            word-wrap: break-word;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        .progress-details-column {
            word-wrap: break-word;
            overflow-wrap: break-word;
            padding: 8px;
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

<main class="flex-1">
<div class="w-3/4 bg-white shadow p-6 rounded-lg mb-8 mx-auto mt-6">
    <h3 class="text-xl font-semibold text-gray-800 mb-4">Patient Progress Tracking</h3>

    <!-- Search Bar -->
    <div class="relative mb-4 w-full">
        <input type="text" id="searchInput" class="w-full border border-gray-300 rounded-lg py-2 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Search patients, activities, scores, behaviors...">
        <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
    </div>

    <!-- Data Table -->
    <table id="progressTable" class="w-full border border-gray-300 text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-3 py-2">Patient Name</th>
                <th class="border px-3 py-2">Date</th>
                <th class="border px-3 py-2 activity-column">Activity</th>
                <th class="border px-3 py-2 score-column">Score</th>
                <th class="border px-3 py-2 dealing-column">Dealing</th>
                <th class="border px-3 py-2 behavior-column">Behavior</th>
                <th class="border px-3 py-2">Actions</th>
            </tr>
        </thead>
        <tbody id="progressBody">
            <?php if (!empty($patientProgress)): ?>
                <?php foreach ($patientProgress as $progress) : ?>
                    <?php
                    $details = json_decode($progress['Details'], true);
                    if (!is_array($details)) {
                        $details = [['activity' => $progress['Details']]];
                    }
                    $hasValidDetails = false;
                    foreach ($details as $item) {
                        if (!empty($item['activity']) || !empty($item['score']) || !empty($item['dealing']) || !empty($item['behavior'])) {
                            $hasValidDetails = true;
                            break;
                        }
                    }
                    ?>
                    <?php if ($hasValidDetails): ?>
                        <?php foreach ($details as $index => $item): ?>
                            <?php if (!empty($item['activity']) || !empty($item['score']) || !empty($item['dealing']) || !empty($item['behavior'])): ?>
                                <tr class="progress-row border-b hover:bg-gray-50">
                                    <?php if ($index === 0): ?>
                                        <td class="border px-3 py-2 patient-name" rowspan="<?= count($details) ?>">
                                            <?= htmlspecialchars($progress['patient_name']); ?>
                                        </td>
                                        <td class="border px-3 py-2 progress-date" rowspan="<?= count($details) ?>">
                                            <?= htmlspecialchars($progress['Date'] ?: $progress['appointment_date']); ?>
                                        </td>
                                    <?php endif; ?>
                                    <td class="border px-3 py-2 align-top progress-details-column activity-column">
                                        <div class="detail-activity"><?= htmlspecialchars($item['activity'] ?? ''); ?></div>
                                    </td>
                                    <td class="border px-3 py-2 align-top progress-details-column score-column">
                                        <div class="detail-score"><?= htmlspecialchars($item['score'] ?? ''); ?></div>
                                    </td>
                                    <td class="border px-3 py-2 align-top progress-details-column dealing-column">
                                        <div class="detail-dealing"><?= htmlspecialchars($item['dealing'] ?? ''); ?></div>
                                    </td>
                                    <td class="border px-3 py-2 align-top progress-details-column behavior-column">
                                        <div class="detail-behavior"><?= htmlspecialchars($item['behavior'] ?? ''); ?></div>
                                    </td>
                                    <?php if ($index === 0): ?>
                                        <td class="border px-3 py-2" rowspan="<?= count($details) ?>">
                                            <div class="action-buttons">
                                                <button type="button"
                                                        class="print-btn"
                                                        onclick="printProgress(this)"
                                                        data-patient="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                                        data-date="<?= htmlspecialchars($progress['Date'] ?: $progress['appointment_date'], ENT_QUOTES); ?>"
                                                        data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                                        data-therapist="<?= htmlspecialchars($progress['therapist_first_name'] . ' ' . $progress['therapist_last_name'], ENT_QUOTES); ?>">
                                                    Print
                                                </button>
                                                <button type="button"
                                                        class="download-btn"
                                                        onclick="downloadProgress(this)"
                                                        data-patient="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                                        data-date="<?= htmlspecialchars($progress['Date'] ?: $progress['appointment_date'], ENT_QUOTES); ?>"
                                                        data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                                        data-therapist="<?= htmlspecialchars($progress['therapist_first_name'] . ' ' . $progress['therapist_last_name'], ENT_QUOTES); ?>">
                                                    Download
                                                </button>
                                            </div>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr class="progress-row border-b hover:bg-gray-50">
                            <td class="border px-3 py-2 patient-name"><?= htmlspecialchars($progress['patient_name']); ?></td>
                            <td class="border px-3 py-2 progress-date"><?= htmlspecialchars($progress['Date'] ?: $progress['appointment_date']); ?></td>
                            <td class="border px-3 py-2 progress-details-column activity-column">No data</td>
                            <td class="border px-3 py-2 progress-details-column score-column">No data</td>
                            <td class="border px-3 py-2 progress-details-column dealing-column">No data</td>
                            <td class="border px-3 py-2 progress-details-column behavior-column">No data</td>
                            <td class="border px-3 py-2">
                                <div class="action-buttons">
                                    <button type="button"
                                            class="print-btn"
                                            onclick="printProgress(this)"
                                            data-patient="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                            data-date="<?= htmlspecialchars($progress['Date'] ?: $progress['appointment_date'], ENT_QUOTES); ?>"
                                            data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                            data-therapist="<?= htmlspecialchars($progress['therapist_first_name'] . ' ' . $progress['therapist_last_name'], ENT_QUOTES); ?>">
                                        Print
                                    </button>
                                    <button type="button"
                                            class="download-btn"
                                            onclick="downloadProgress(this)"
                                            data-patient="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                            data-date="<?= htmlspecialchars($progress['Date'] ?: $progress['appointment_date'], ENT_QUOTES); ?>"
                                            data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                            data-therapist="<?= htmlspecialchars($progress['therapist_first_name'] . ' ' . $progress['therapist_last_name'], ENT_QUOTES); ?>">
                                        Download
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <tr class="progress-row">
                    <td colspan="7" class="text-center py-4 text-gray-500">No progress records found.</td>
                </tr>
            <?php endif; ?>
            
            <!-- No Results Row -->
            <tr id="noResults" class="no-results">
                <td colspan="7" class="text-center py-4 text-gray-500">No results found for your search.</td>
            </tr>
        </tbody>
    </table>
</div>
</main>

<?php include 'message.php'; ?>
<?php include '../components/footer.php'; ?>

<script>
// Search Filter
document.getElementById("searchInput").addEventListener("keyup", function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll("#progressBody .progress-row");
    const noResults = document.getElementById("noResults");
    
    let visibleCount = 0;
    
    rows.forEach(row => {
        // Skip the no results row in the search
        if (row.id === 'noResults') return;
        
        const text = row.textContent.toLowerCase();
        const isVisible = text.includes(filter);
        row.style.display = isVisible ? "" : "none";
        
        if (isVisible) visibleCount++;
    });
    
    // Show/hide no results message
    if (visibleCount === 0 && filter !== '') {
        noResults.style.display = '';
    } else {
        noResults.style.display = 'none';
    }
});

// Print function
function printProgress(btn) {
    const patient = btn.dataset.patient || '';
    const date = btn.dataset.date || '';
    const therapist = btn.dataset.therapist || '';
    let details = [];
    try { details = JSON.parse(atob(btn.dataset.details)); } catch { details = [{ activity: btn.dataset.details }]; }

    let html = `<html><head><title>Patient Progress</title></head><body style="font-family:Arial; padding:20px;">
        <h2 style="text-align:center;">Patient Progress Report</h2>
        <p><strong>Patient:</strong> ${patient}</p>
        <p><strong>Date:</strong> ${date}</p>
        <p><strong>Therapist:</strong> ${therapist}</p>
        <h3>Details:</h3><ul>`;
    details.forEach(item => {
        html += `<li><strong>Activity:</strong> ${item.activity ?? ''}<br>
                 <strong>Score:</strong> ${item.score ?? ''}<br>
                 <strong>Dealing:</strong> ${item.dealing ?? ''}<br>
                 <strong>Behavior:</strong> ${item.behavior ?? ''}</li>`;
    });
    html += `</ul><hr><p style="text-align:center;">Generated by System</p></body></html>`;
    const w = window.open('', '_blank', 'width=800,height=600');
    w.document.write(html);
    w.document.close();
    w.print();
}

// Download PDF
async function downloadProgress(btn) {
    if (!window.jspdf || !window.jspdf.jsPDF) { Swal.fire({icon:'error',title:'PDF library missing',text:'jsPDF not loaded.'}); return; }
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const patient = btn.dataset.patient || '';
    const date = btn.dataset.date || '';
    const therapist = btn.dataset.therapist || '';
    let details = [];
    try { details = JSON.parse(atob(btn.dataset.details)); } catch { details = [{ activity: btn.dataset.details }]; }

    doc.setFontSize(14);
    doc.text('Patient Progress Report', 105, 20, null, null, 'center');
    doc.setFontSize(11);
    let y = 34;
    doc.text(`Patient: ${patient}`, 14, y); y += 7;
    doc.text(`Date: ${date}`, 14, y); y += 7;
    doc.text(`Therapist: ${therapist}`, 14, y); y += 10;

    details.forEach(item => {
        const lines = doc.splitTextToSize(`Activity: ${item.activity ?? ''}\nScore: ${item.score ?? ''}\nDealing: ${item.dealing ?? ''}\nBehavior: ${item.behavior ?? ''}`, 180);
        doc.text(lines, 14, y);
        y += (lines.length * 6) + 6;
        if (y > 270) { doc.addPage(); y = 20; }
    });

    const safeName = (patient.replace(/\s+/g,'_') || 'patient') + (date ? '_' + date : '') + '_progress.pdf';
    doc.save(safeName);
}
</script>

</body>
</html>