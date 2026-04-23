<?php 
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

include '../connection/dbconnection.php';
include '../components/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Progress Tracking</title>
    
    <!-- Add PDF libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <!-- Add Chart.js and jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Add SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* Space above content to avoid sticking to navbar */
        .content-wrapper {
            margin-top: 80px; /* Adjust based on your navbar height */
            padding: 20px 0;
        }
        
        /* Stacked layout - form on top, table below */
        .stacked-layout {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        
        .form-section {
            width: 100%;
        }
        
        .table-section {
            width: 100%;
        }

        /* Make page fill height and fix footer to bottom */
        html, body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1 0 auto;
        }

        footer {
            flex-shrink: 0;
            width: 100%;
        }

        /* Search bar styling */
        .search-container {
            position: relative;
            margin-bottom: 1rem;
        }
        
        .search-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .search-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 4px 4px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: none;
        }
        
        .search-result-item {
            padding: 10px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .search-result-item:hover {
            background-color: #f5f5f5;
        }
        
        .search-result-item:last-child {
            border-bottom: none;
        }
        
        /* Action buttons in table - UPDATED TO MATCH GUARDIAN */
        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        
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
        
        .print-btn:hover {
            background-color: #445161 !important;
        }
        
        .download-btn:hover {
            background-color: #1ba9b9 !important;
        }

        /* Global buttons styling */
        .global-btn {
            padding: 8px 16px !important;
            border: none !important;
            border-radius: 4px !important;
            cursor: pointer !important;
            font-size: 14px !important;
            color: white !important;
            text-decoration: none !important;
            display: inline-block !important;
        }
        
        /* Highlight search matches */
        .highlight {
            background-color: yellow;
            font-weight: bold;
        }
        
        /* No results message */
        .no-results {
            text-align: center;
            padding: 20px;
            font-style: italic;
            color: #666;
            display: none;
            background-color: #f9f9f9;
        }
        
        .table-container {
            position: relative;
        }

        /* SweetAlert custom styles */
        .swal2-popup {
            border-radius: 12px !important;
        }

        .swal2-confirm {
            border-radius: 6px !important;
        }

        .swal2-cancel {
            border-radius: 6px !important;
        }

        /* New styles for separated columns */
        .progress-details-column {
            max-width: 250px;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        
        .activity-column {
            max-width: 200px;
        }
        
        .score-column {
            max-width: 80px;
            text-align: center;
        }
        
        .dealing-column, .behavior-column {
            max-width: 200px;
        }
        
        .detail-item {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #e0e0e0;
        }
        
        .detail-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
    </style>
</head>
<body>

<?php include '../components/navbar_therapist.php'; ?>

<?php
// Fetch Appointments assigned to therapist
$sql = "SELECT 
            a.id AS appointment_id,
            a.appointment_type, a.patient_name, a.age, a.relationship, 
            a.appointment_date, a.start_time, a.end_time, a.concern, 
            a.centerId, a.guardianId, a.appointment_status, a.consultation_photo, 
            a.patient_birth_date, a.assignedTo, 
            c.center_name,
            c.id AS center_id
        FROM `appointments` a
        INNER JOIN `center` c ON a.centerId = c.id
        WHERE a.assignedTo = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userid);
$stmt->execute();
$result = $stmt->get_result();

$appointments = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
}
$stmt->close();

// Fetch Progress Records
$sqlProgress = "SELECT 
                    pp.Id,
                    a.patient_name,
                    pp.Date,
                    pp.Details,
                    pp.userId,
                    pp.center,
                    pp.appointment_id,
                    pp.therapist_id
                FROM `patient_progress` pp
                LEFT JOIN `appointments` a ON pp.appointment_id = a.id
                WHERE pp.therapist_id = ?";

$stmtProgress = $conn->prepare($sqlProgress);
$stmtProgress->bind_param("i", $userid);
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

<div class="main-content">
    <div class="container mx-auto px-4 content-wrapper">
        <?php
        if (isset($_GET['status'])) {
            echo "<script>";
            if ($_GET['status'] === 'success') {
                echo "Swal.fire({ icon: 'success', title: 'Success!', text: 'Progress saved successfully.' });";
            } elseif ($_GET['status'] === 'error' && isset($_GET['message'])) {
                $msg = htmlspecialchars($_GET['message']);
                echo "Swal.fire({ icon: 'error', title: 'Error', text: '$msg' });";
            }
            echo "</script>";
        }
        ?>

        <!-- Stacked Layout - Form on top, Table below -->
        <div class="stacked-layout">

            <!-- Top: Add New Progress Entry -->
            <div class="form-section bg-white shadow p-6 rounded-lg">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Add New Progress Entry</h3>
                <form id="progressForm" action="../controller/patient_progress_controller.php" method="POST">
                    <!-- Date -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Date</label>
                        <input type="date" name="date" class="w-full border border-gray-300 rounded px-4 py-2" required>
                    </div>

                    <!-- Appointment Dropdown -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Appointments</label>
                        <select name="appointmentId" id="appointmentSelect" class="w-full border border-gray-300 rounded px-4 py-2" required>
                            <option value="">Select Appointment</option>
                            <?php foreach ($appointments as $appointment) : ?>
                                <option 
                                    value="<?= htmlspecialchars($appointment['appointment_id']); ?>" 
                                    data-centerid="<?= htmlspecialchars($appointment['centerId']); ?>">
                                    APPT-<?= htmlspecialchars($appointment['appointment_id']); ?> - <?= htmlspecialchars($appointment['patient_name']); ?> (<?= htmlspecialchars($appointment['center_name']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <input type="hidden" name="centerId" id="centerIdInput">

                    <!-- Progress Details -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-1">Progress Details</label>
                        <div id="progressRows" class="space-y-4"></div>

                        <button type="button" onclick="addRow()" 
                                class="px-4 py-2 text-white rounded mb-4" 
                                style="background-color: #44525D;">
                            Add Row
                        </button>
                        <input type="hidden" name="details" id="detailsInput" required>
                    </div>

                    <!-- Submit -->
                    <div class="flex justify-center">
                        <button type="submit" id="submitBtn" 
                                class="px-6 py-2 text-white rounded" 
                                style="background-color: #44525D;">
                            Save Progress
                        </button>
                    </div>
                </form>
            </div>

            <!-- Bottom: Progress Tracking Table -->
            <div class="table-section bg-white shadow p-6 rounded-lg">
                <!-- REMOVED: The flex container with Download All and Print All buttons -->
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Patient Progress Tracking</h3>

                <!-- Search Bar -->
                <div class="search-container mb-4">
                    <input type="text" id="searchInput" class="search-input" placeholder="Search patients, activities, scores, behaviors...">
                    <div id="searchResults" class="search-results"></div>
                </div>

                <div class="table-container">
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
                        <tbody id="progressTableBody">
                            <?php foreach ($patientProgress as $progress) : ?>
                                <?php
                                $details = json_decode($progress['Details'], true);
                                if (is_array($details) && count($details) > 0) {
                                    // Display each detail item in separate columns
                                    foreach ($details as $index => $item) {
                                        if (!empty($item['activity']) || !empty($item['score']) || !empty($item['dealing']) || !empty($item['behavior'])) {
                                ?>
                                            <tr data-id="<?= htmlspecialchars($progress['Id']); ?>" class="detail-row">
                                                <?php if ($index === 0): ?>
                                                    <td class="border px-3 py-2 patient-name" rowspan="<?= count($details) ?>">
                                                        <?= htmlspecialchars($progress['patient_name']); ?>
                                                    </td>
                                                    <td class="border px-3 py-2 progress-date" rowspan="<?= count($details) ?>">
                                                        <?= htmlspecialchars($progress['Date']); ?>
                                                    </td>
                                                <?php endif; ?>
                                                <td class="border px-3 py-2 align-top progress-details-column activity-column">
                                                    <div class="detail-activity"><?= htmlspecialchars($item['activity']); ?></div>
                                                </td>
                                                <td class="border px-3 py-2 align-top progress-details-column score-column">
                                                    <div class="detail-score"><?= htmlspecialchars($item['score']); ?></div>
                                                </td>
                                                <td class="border px-3 py-2 align-top progress-details-column dealing-column">
                                                    <div class="detail-dealing"><?= htmlspecialchars($item['dealing']); ?></div>
                                                </td>
                                                <td class="border px-3 py-2 align-top progress-details-column behavior-column">
                                                    <div class="detail-behavior"><?= htmlspecialchars($item['behavior']); ?></div>
                                                </td>
                                                <?php if ($index === 0): ?>
                                                    <td class="border px-3 py-2" rowspan="<?= count($details) ?>">
                                                        <div class="action-buttons">
                                                            <!-- UPDATED BUTTONS TO MATCH GUARDIAN -->
                                                            <button type="button"
                                                                    class="print-btn"
                                                                    onclick="printProgress(this)"
                                                                    data-patient="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                                                    data-date="<?= htmlspecialchars($progress['Date'], ENT_QUOTES); ?>"
                                                                    data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                                                    data-therapist="<?= htmlspecialchars($_SESSION['username'], ENT_QUOTES); ?>">
                                                                Print
                                                            </button>
                                                            <button type="button"
                                                                    class="download-btn"
                                                                    onclick="downloadProgress(this)"
                                                                    data-patient="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                                                    data-date="<?= htmlspecialchars($progress['Date'], ENT_QUOTES); ?>"
                                                                    data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                                                    data-therapist="<?= htmlspecialchars($_SESSION['username'], ENT_QUOTES); ?>">
                                                                Download
                                                            </button>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
                                            </tr>
                                <?php 
                                        }
                                    }
                                } else {
                                ?>
                                    <tr data-id="<?= htmlspecialchars($progress['Id']); ?>">
                                        <td class="border px-3 py-2 patient-name"><?= htmlspecialchars($progress['patient_name']); ?></td>
                                        <td class="border px-3 py-2 progress-date"><?= htmlspecialchars($progress['Date']); ?></td>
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
                                                        data-date="<?= htmlspecialchars($progress['Date'], ENT_QUOTES); ?>"
                                                        data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                                        data-therapist="<?= htmlspecialchars($_SESSION['username'], ENT_QUOTES); ?>">
                                                    Print
                                                </button>
                                                <button type="button"
                                                        class="download-btn"
                                                        onclick="downloadProgress(this)"
                                                        data-patient="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                                        data-date="<?= htmlspecialchars($progress['Date'], ENT_QUOTES); ?>"
                                                        data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                                        data-therapist="<?= htmlspecialchars($_SESSION['username'], ENT_QUOTES); ?>">
                                                    Download
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php
                                }
                                ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <!-- No results message - placed after the table -->
                    <div id="noResultsMessage" class="no-results">
                        No results found for your search.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize jsPDF
const { jsPDF } = window.jspdf;

document.getElementById('appointmentSelect').addEventListener('change', function () {
    const selectedOption = this.options[this.selectedIndex];
    const centerId = selectedOption.getAttribute('data-centerid');
    document.getElementById('centerIdInput').value = centerId;
});


function addRow() {
    const container = document.getElementById('progressRows');
    const entry = document.createElement('div');
    entry.className = "border p-4 rounded-lg bg-gray-50 space-y-4 relative progress-entry";

    entry.innerHTML = `
        <div class="flex flex-col">
            <label class="block text-gray-700 text-sm font-medium mb-1">Activity</label>
            <input type="text" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Enter activity">
        </div>

        <div class="flex flex-col">
            <label class="block text-gray-700 text-sm font-medium mb-1">Score</label>
            <select class="w-full border border-gray-300 rounded px-3 py-2">
                <option value="">Select Score</option>
                ${[...Array(10)].map((_, i) => `<option value="${i + 1}">${i + 1}</option>`).join('')}
            </select>
        </div>

        <div class="flex flex-col">
            <label class="block text-gray-700 text-sm font-medium mb-1">Dealing</label>
            <input type="text" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Enter dealing details">
        </div>

        <div class="flex flex-col">
            <label class="block text-gray-700 text-sm font-medium mb-1">Behavior</label>
            <input type="text" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="Enter observed behavior">
        </div>

        <div class="absolute top-2 right-2 flex space-x-2">
            <button type="button" class="text-yellow-600 hover:text-yellow-800" onclick="editRow(this)">
                Edit
            </button>
            <button type="button" class="text-red-600 hover:text-red-800" onclick="confirmRemove(this)">
                Delete
            </button>
        </div>
    `;

    container.appendChild(entry);
}

// ✅ Delete confirmation now correctly removes the entire entry
function confirmRemove(btn) {
    Swal.fire({
        title: 'Remove Entry?',
        text: 'Are you sure you want to remove this row?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#aaa',
        confirmButtonText: 'Yes, remove it'
    }).then((result) => {
        if (result.isConfirmed) {
            const row = btn.closest('.progress-entry');
            if (row) row.remove();
        }
    });
}

// ✅ Edit now toggles the disabled state for inputs in that row
function editRow(btn) {
    const row = btn.closest('.progress-entry');
    const inputs = row.querySelectorAll('input, select');

    const currentlyEditable = !inputs[0].disabled;
    inputs.forEach(input => input.disabled = currentlyEditable);

    btn.textContent = currentlyEditable ? 'Edit' : 'Lock';
}

// Ensure inputs are always enabled when a new row is added
function enableInputs(row) {
    const inputs = row.querySelectorAll('input, select');
    inputs.forEach(input => input.disabled = false);
}

document.getElementById('progressForm').addEventListener('submit', function (e) {
    e.preventDefault();

    const rows = document.querySelectorAll('#progressRows > div');
    const data = [];

    rows.forEach(row => {
        const inputs = row.querySelectorAll('input, select');
        if (inputs.length === 4) {
            data.push({
                activity: inputs[0].value.trim(),
                score: inputs[1].value.trim(),
                dealing: inputs[2].value.trim(),
                behavior: inputs[3].value.trim()
            });
        }
    });

    if (data.length === 0) {
        Swal.fire({ icon: 'warning', title: 'Empty Table', text: 'Please add at least one progress entry.' });
        return;
    }

    document.getElementById('detailsInput').value = JSON.stringify(data);

    Swal.fire({
        title: 'Save Progress?',
        text: 'Are you sure you want to submit this progress report?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#44525D',
        cancelButtonColor: '#aaa',
        confirmButtonText: 'Yes, save it!'
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});

// 🖨️ Print & Download Logic - UPDATED TO MATCH GUARDIAN
function printProgress(btn) {
    const patient = btn.getAttribute('data-patient') || '';
    const date = btn.getAttribute('data-date') || '';
    const therapist = btn.getAttribute('data-therapist') || '';
    let details = [];

    const detailsRaw = btn.getAttribute('data-details') || '';
    if (detailsRaw) {
        try { 
            details = JSON.parse(atob(detailsRaw)); 
        } catch (e) { 
            console.error('Error parsing details:', e);
            details = [{ activity: 'Unable to parse details' }]; 
        }
    }

    let html = `
        <html>
        <head>
            <title>Patient Progress Report</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
                h2 { color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; }
                .detail-item { background: #f9f9f9; padding: 10px; margin: 10px 0; border-left: 4px solid #007cba; }
                .footer { margin-top: 30px; padding-top: 10px; border-top: 1px solid #ccc; text-align: center; color: #666; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; }
            </style>
        </head>
        <body>
            <h2>Patient Progress Report</h2>
            <p><strong>Patient:</strong> ${patient}</p>
            <p><strong>Date:</strong> ${date}</p>
            <p><strong>Therapist:</strong> ${therapist}</p>
            <h3>Session Details:</h3>
            <table>
                <thead>
                    <tr>
                        <th>Activity</th>
                        <th>Score</th>
                        <th>Dealing</th>
                        <th>Behavior</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    if (details.length > 0) {
        details.forEach(item => {
            html += `
                <tr>
                    <td>${item.activity || 'N/A'}</td>
                    <td>${item.score || 'N/A'}</td>
                    <td>${item.dealing || 'N/A'}</td>
                    <td>${item.behavior || 'N/A'}</td>
                </tr>
            `;
        });
    } else {
        html += '<tr><td colspan="4">No details available for this session.</td></tr>';
    }
    
    html += `
                </tbody>
            </table>
            <div class="footer">
                <p>Generated by MajeCare Platform on ${new Date().toLocaleDateString()}</p>
            </div>
        </body>
        </html>
    `;

    const printWindow = window.open('', '_blank', 'width=800,height=600');
    printWindow.document.write(html);
    printWindow.document.close();
    printWindow.focus();
    
    // Wait for content to load before printing
    printWindow.onload = function() {
        printWindow.print();
        // printWindow.close(); // Uncomment to auto-close after printing
    };
}

async function downloadProgress(btn) {
    // Check if jsPDF is available
    if (typeof jspdf === 'undefined' || !jspdf.jsPDF) {
        console.error('jsPDF not loaded');
        alert('PDF generation library not available. Please try printing instead.');
        return;
    }

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const patient = btn.getAttribute('data-patient') || '';
    const date = btn.getAttribute('data-date') || '';
    const therapist = btn.getAttribute('data-therapist') || '';
    let details = [];

    const detailsRaw = btn.getAttribute('data-details') || '';
    if (detailsRaw) {
        try { 
            details = JSON.parse(atob(detailsRaw)); 
        } catch (e) { 
            console.error('Error parsing details:', e);
            details = [{ activity: 'Unable to parse details' }]; 
        }
    }

    // Set up PDF document
    doc.setFontSize(16);
    doc.setTextColor(40);
    doc.text('Patient Progress Report', 105, 20, null, null, 'center');
    
    doc.setFontSize(11);
    let yPosition = 40;
    
    // Patient information
    doc.text(`Patient: ${patient}`, 20, yPosition);
    yPosition += 8;
    doc.text(`Date: ${date}`, 20, yPosition);
    yPosition += 8;
    doc.text(`Therapist: ${therapist}`, 20, yPosition);
    yPosition += 15;
    
    // Session details header
    doc.setFontSize(12);
    doc.text('Session Details:', 20, yPosition);
    yPosition += 10;
    
    // Table headers
    doc.setFontSize(10);
    doc.setFont(undefined, 'bold');
    doc.text('Activity', 20, yPosition);
    doc.text('Score', 80, yPosition);
    doc.text('Dealing', 100, yPosition);
    doc.text('Behavior', 160, yPosition);
    yPosition += 8;
    
    // Table content
    doc.setFont(undefined, 'normal');
    if (details.length > 0) {
        details.forEach((item, index) => {
            // Check if we need a new page
            if (yPosition > 270) {
                doc.addPage();
                yPosition = 20;
                // Redraw headers on new page
                doc.setFont(undefined, 'bold');
                doc.text('Activity', 20, yPosition);
                doc.text('Score', 80, yPosition);
                doc.text('Dealing', 100, yPosition);
                doc.text('Behavior', 160, yPosition);
                yPosition += 8;
                doc.setFont(undefined, 'normal');
            }
            
            // Draw table row with background
            doc.setFillColor(240, 240, 240);
            doc.rect(15, yPosition - 4, 180, 8, 'F');
            
            // Draw row content
            doc.text(item.activity || 'N/A', 20, yPosition);
            doc.text(item.score || 'N/A', 80, yPosition);
            
            // Split long text for dealing and behavior
            const dealingLines = doc.splitTextToSize(item.dealing || 'N/A', 50);
            const behaviorLines = doc.splitTextToSize(item.behavior || 'N/A', 50);
            
            const maxLines = Math.max(dealingLines.length, behaviorLines.length);
            
            // Draw dealing text
            doc.text(dealingLines, 100, yPosition);
            
            // Draw behavior text
            doc.text(behaviorLines, 160, yPosition);
            
            yPosition += (maxLines * 5) + 5;
        });
    } else {
        doc.text('No details available for this session.', 20, yPosition);
        yPosition += 10;
    }
    
    // Footer
    yPosition += 10;
    doc.setFontSize(8);
    doc.setTextColor(100);
    doc.text(`Generated by MajeCare Platform on ${new Date().toLocaleDateString()}`, 105, yPosition, null, null, 'center');
    
    // Save the PDF
    const fileName = `Progress_${patient}_${date.replace(/[/\\?%*:|"<>]/g, '-')}.pdf`;
    doc.save(fileName);
}

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase().trim();
    const resultsContainer = document.getElementById('searchResults');
    const noResultsMessage = document.getElementById('noResultsMessage');
    const tableBody = document.getElementById('progressTableBody');
    
    // Clear previous results
    resultsContainer.innerHTML = '';
    resultsContainer.style.display = 'none';
    
    // Remove previous highlights
    removeHighlights();
    
    if (searchTerm.length === 0) {
        // Show all rows if search is empty
        document.querySelectorAll('#progressTableBody tr').forEach(row => {
            row.style.display = '';
        });
        noResultsMessage.style.display = 'none';
        return;
    }
    
    // Search through table rows
    const matchingRows = [];
    document.querySelectorAll('#progressTableBody tr').forEach(row => {
        const rowText = row.textContent.toLowerCase();
        if (rowText.includes(searchTerm)) {
            matchingRows.push(row);
            
            // Highlight matching text
            highlightText(row, searchTerm);
        }
    });
    
    // Update search results dropdown
    if (matchingRows.length > 0) {
        matchingRows.forEach(row => {
            const patientName = row.querySelector('.patient-name').textContent;
            const date = row.querySelector('.progress-date').textContent;
            
            const resultItem = document.createElement('div');
            resultItem.className = 'search-result-item';
            resultItem.textContent = `${patientName} - ${date}`;
            resultItem.addEventListener('click', function() {
                // Scroll to and highlight the row
                row.scrollIntoView({ behavior: 'smooth', block: 'center' });
                row.style.backgroundColor = '#fffacd';
                setTimeout(() => {
                    row.style.backgroundColor = '';
                }, 2000);
                
                // Hide search results
                resultsContainer.style.display = 'none';
                document.getElementById('searchInput').value = '';
                
                // Show all rows and hide no results message
                document.querySelectorAll('#progressTableBody tr').forEach(r => {
                    r.style.display = '';
                });
                noResultsMessage.style.display = 'none';
            });
            
            resultsContainer.appendChild(resultItem);
        });
        
        resultsContainer.style.display = 'block';
        noResultsMessage.style.display = 'none';
    } else {
        // Show no results message
        noResultsMessage.style.display = 'block';
        
        // Hide the dropdown results
        resultsContainer.style.display = 'none';
    }
    
    // Show/hide rows based on search
    document.querySelectorAll('#progressTableBody tr').forEach(row => {
        row.style.display = matchingRows.includes(row) ? '' : 'none';
    });
});

// Function to highlight matching text
function highlightText(element, searchTerm) {
    const walker = document.createTreeWalker(
        element,
        NodeFilter.SHOW_TEXT,
        null,
        false
    );
    
    const nodes = [];
    let node;
    while (node = walker.nextNode()) {
        if (node.textContent.toLowerCase().includes(searchTerm)) {
            nodes.push(node);
        }
    }
    
    nodes.forEach(node => {
        const span = document.createElement('span');
        span.className = 'highlight';
        span.textContent = node.textContent;
        node.parentNode.replaceChild(span, node);
    });
}

// Function to remove highlights
function removeHighlights() {
    document.querySelectorAll('.highlight').forEach(highlight => {
        const parent = highlight.parentNode;
        parent.replaceChild(document.createTextNode(highlight.textContent), highlight);
        parent.normalize();
    });
}

// Close search results when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.search-container')) {
        document.getElementById('searchResults').style.display = 'none';
    }
});
</script>

<?php
include 'message.php';
?>
<?php include '../components/footer.php'; ?>

</body>
</html>