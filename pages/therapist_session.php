<?php
session_start();
if (!isset($_SESSION['username'])) { //stoping to direct navigating this page if the session is not set already.
    header('Location: login.php');
    exit();
}
include '../components/header.php';
include '../connection/dbconnection.php';
include '../components/navbar_therapist.php';

$therapists = [];
if ($userid) {
    $stmt = $conn->prepare("
        SELECT id, first_name, last_name
        FROM user
        WHERE id = ? AND profile_id = 4
    ");
    $stmt->bind_param("i", $userid);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $therapists[] = $row;
    }

    $stmt->close();
}

$sql = "
    SELECT 
    user.first_name AS guardian_first_name,
    user.last_name AS guardian_last_name,
    appointments.id,
    appointments.age,
    appointments.patient_name,
    appointments.appointment_date,
    appointments.start_time,
    appointments.end_time,
    appointments.appointment_type,
    appointments.concern,
    appointments.relationship,
    appointments.appointment_status,
    appointments.assignedTo,
    appointments.consultation_photo,
    appointments.additional_file_1,
    appointments.additional_file_2,
    therapists.first_name AS therapist_first_name,
    therapists.last_name AS therapist_last_name
    FROM appointments 
    JOIN user ON appointments.guardianId = user.id
    LEFT JOIN user AS therapists ON appointments.assignedTo = therapists.id
    WHERE appointments.assignedTo = '$userid'
    ORDER BY appointments.appointment_date ASC, appointments.start_time ASC
    
";


$result = $conn->query($sql);
$appointments = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Upcoming Appointments</title>
    <?php include '../components/header.php'; ?>
</head>
<style>
    main .bg-white {
        background-color: #ffffff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        border-radius: 10px;
        padding: 24px;
    }

    .main h1 {
        font-size: 30px;
        font-weight: 600;
        color: #333;
        margin-bottom: 5px;
    }

    main {
        margin-top: 100px; /* Added top margin to separate card from navbar */
    }

    main p {
        font-size: 12px;
        color: #555;
        margin-bottom: 12px;
    }

    table {
        width: 100%;
        text-align: left;
        border-collapse: collapse;
    }

    thead {
        background-color: #F8FAFC;
    }

    th, td {
        padding: 12px 15px;
        border-bottom: 1px solid #E5E7EB;
    }

    th {
        text-transform: uppercase;
        font-size: 12px;
        color: #4B5563;
        font-weight: 600;
    }

    td {
        font-size: 14px;
        color: #111827;
    }

    tr:nth-child(even) {
        background-color: #F9FAFB;
    }

    tr:hover {
        background-color: #F1F5F9;
    }

    a {
        color: #3B82F6;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    .btn-primary {
        background-color: #2563EB;
        color: white;
        padding: 10px 30px;
        font-size: 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-primary:hover {
        background-color: #1E40AF;
    }

    /* Tabbed Interface Styles */
    .tab {
        border-bottom: 1px solid #E5E7EB;
        margin-bottom: 1rem;
    }

    .tab button {
        background-color: inherit;
        float: left;
        border: none;
        outline: none;
        cursor: pointer;
        padding: 14px 16px;
        transition: 0.3s;
        font-size: 14px;
        font-weight: 500;
        color: #4B5563;
    }

    .tab button:hover {
        background-color: #F1F5F9;
    }

    .tab button.active {
        background-color: #F8FAFC;
        color: #2563EB;
        border-bottom: 2px solid #2563EB;
    }

    .tabcontent {
        display: none;
        padding: 6px 12px;
        animation: fadeEffect 0.5s;
    }

    .tabcontent.active {
        display: block;
    }

    @keyframes fadeEffect {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Scrollable Modal Styles */
    .modal-content {
        max-height: 70vh; /* Set max height to 70% of viewport height */
        -webkit-overflow-scrolling: touch; /* Smooth scrolling on touch devices */
    }

    /* Ensure iframe and images don't exceed modal width */
    .modal-content iframe,
    .modal-content img {
        max-width: 100%;
    }
</style>
<body class="bg-[#aef0f6] min-h-screen flex flex-col">
    <!-- Main Content -->
    <main class="flex-grow flex items-start justify-center p-6 font-sans">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-7xl p-6">
            <h1 class="text-black text-xl font-semibold mb-1">Upcoming Appointments</h1>

            <table class="w-full text-sm text-gray-700 border-separate border-spacing-y-2">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-xs uppercase tracking-wide">
                        <th class="py-3 px-4 text-left font-medium">GUARDIAN NAME</th>
                        <th class="py-3 px-4 text-left font-medium">PATIENT NAME</th>
                        <th class="py-3 px-4 text-left font-medium">AGE</th>
                        <th class="py-3 px-4 text-left font-medium">DATE</th>
                        <th class="py-3 px-4 text-left font-medium">START TIME</th>
                        <th class="py-3 px-4 text-left font-medium">END TIME</th>
                        <th class="py-3 px-4 text-left font-medium">APPOINTMENT TYPE</th>
                        <th class="py-3 px-4 text-left font-medium">STATUS</th>
                        <th class="py-3 px-4 text-left font-medium">ASSIGNED TO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($appointments)): ?>
                        <?php foreach ($appointments as $appointment): ?>
                            <tr onclick="openModal(<?= $appointment['id'] ?>)" class="cursor-pointer hover:bg-gray-200">
                                <td><?= htmlspecialchars($appointment['guardian_first_name'].' '.$appointment['guardian_last_name']) ?></td>
                                <td><?= htmlspecialchars($appointment['patient_name']) ?></td>
                                <td><?= htmlspecialchars($appointment['age']) ?></td>
                                <td><?= htmlspecialchars($appointment['appointment_date']) ?></td>
                                <td><?= date('h:i A', strtotime($appointment['start_time'])) ?></td>
                                <td><?= date('h:i A', strtotime($appointment['end_time'])) ?></td>
                                <td><?= htmlspecialchars($appointment['appointment_type']) ?></td>
                                <td>
                                    <span id="status-<?= $appointment['id'] ?>" class="px-2 py-1 rounded-full text-xs font-semibold <?php
                                        $status = htmlspecialchars($appointment['appointment_status']);
                                        if ($status === 'Booked') {
                                            echo 'bg-blue-100 text-blue-600';
                                        } elseif ($status === 'Arrived') {
                                            echo 'bg-blue-500 text-white';
                                        } elseif ($status === 'Not Arrived') {
                                            echo 'bg-red-500 text-white';
                                        } else {
                                            echo 'bg-gray-200 text-gray-800';
                                        }
                                    ?>">
                                        <?= $status ?>
                                    </span>
                                </td>
                                <td>
                                    <?php
                                        if ($appointment['assignedTo']) {
                                            echo htmlspecialchars($appointment['therapist_first_name'] . ' ' . $appointment['therapist_last_name']);
                                        } else {
                                            echo 'Not Assigned';
                                        }
                                    ?>
                                </td>
                            </tr>

                            <!-- MODAL OVERLAY -->
                            <div id="modal-<?= $appointment['id'] ?>" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
                                <!-- MODAL BOX -->
                                <div class="relative bg-white p-8 rounded-lg shadow-lg w-full max-w-3xl mx-4">
                                    <div class="modal-content">
                                        <div class="flex items-start space-x-3 mb-4 mt-2">
                                            <img src="../images/appointment.png" alt="Appointment Icon" class="h-10 w-10 mt-1">
                                            <div class="flex flex-col justify-center">
                                                <h2 class="text-sm text-gray-500 font-semibold">Appointment</h2>
                                                <span class="text-black text-xl font-bold leading-5">APPT-<?= htmlspecialchars($appointment['id']) ?></span>
                                            </div>
                                        </div>
                                        <hr class="border-t-2 border-gray-400 mb-4">
                                        
                                        <button id="closeBtn-<?= $appointment['id'] ?>" class="absolute top-2 right-4 text-gray-500 hover:text-gray-700 text-xl font-bold" aria-label="Close modal" type="button">&times;</button>

                                        <!-- Tabbed Interface -->
                                        <div class="tab">
                                            <button class="tablinks active" onclick="openTab(event, 'Details-<?= $appointment['id'] ?>')">Details</button>
                                            <button class="tablinks" onclick="openTab(event, 'Diagnosis-<?= $appointment['id'] ?>')">Medical Diagnosis</button>
                                        </div>

                                        <!-- Tab Content: Details -->
                                        <div id="Details-<?= $appointment['id'] ?>" class="tabcontent active max-h-[400px] overflow-y-auto">
                                            <div class="grid grid-cols-[120px_1fr] gap-x-4 gap-y-3 text-[10px] text-gray-900 mt-2">
                                                <span class="text-gray-500 text-sm font-normal mb-3">Patient Name:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= htmlspecialchars($appointment['patient_name']) ?></span>
                                                <span class="text-gray-500 text-sm font-normal mb-3">Appointment Type:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= htmlspecialchars($appointment['appointment_type']) ?></span>
                                                <span class="text-gray-500 text-sm font-normal mb-3">Age:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= htmlspecialchars($appointment['age']) ?></span>
                                                <span class="text-gray-500 text-sm font-normal mb-3">Relationship:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= htmlspecialchars($appointment['relationship']) ?></span>
                                                <span class="text-gray-500 text-sm font-normal mb-3">Guardian Name:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= htmlspecialchars($appointment['guardian_first_name'].' '.$appointment['guardian_last_name']) ?></span>
                                                <span class="text-gray-500 text-sm font-normal mb-3">Date:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= htmlspecialchars($appointment['appointment_date']) ?></span>
                                                <span class="text-gray-500 text-sm font-normal mb-3">Start Time:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= date('h:i A', strtotime($appointment['start_time'])) ?></span>
                                                <span class="text-gray-500 text-sm font-normal mb-3">End Time:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= date('h:i A', strtotime($appointment['end_time'])) ?></span>
                                                <span class="text-gray-500 text-sm font-normal mb-3">Status:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= htmlspecialchars($appointment['appointment_status']) ?></span>
                                                <span class="text-gray-500 text-sm font-normal mb-3">Concern:</span>
                                                <span class="text-gray-800 text-sm font-semibold mb-3"><?= htmlspecialchars($appointment['concern']) ?></span>
                                            </div>
                                        </div>

                                        <!-- Tab Content: Medical Diagnosis -->
                                        <!-- Tab Content: Medical Diagnosis -->
                                            <div id="Diagnosis-<?= $appointment['id'] ?>" class="tabcontent max-h-[400px] overflow-y-auto">
                                            <?php
                                            $files = [$appointment['consultation_photo'], $appointment['additional_file_1'], $appointment['additional_file_2']];
                                            $hasFile = false;
                                            foreach ($files as $idx => $file):
                                                if (!empty($file)):
                                                    $hasFile = true;
                                                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                            ?>
                                                <div class="mb-4">
                                                    <span class="block text-xs text-gray-500 font-medium mb-1"><?= $idx === 0 ? 'Consultation Photo' : 'Additional File ' . $idx ?></span>
                                                    <?php if ($ext === 'pdf'): ?>
                                                        <iframe src="<?= htmlspecialchars($file) ?>" width="100%" height="300px"></iframe>
                                                    <?php else: ?>
                                                        <img src="<?= htmlspecialchars($file) ?>" class="max-w-full h-auto rounded-lg border border-gray-300 shadow-sm">
                                                    <?php endif; ?>
                                                </div>
                                            <?php
                                                endif;
                                            endforeach;
                                            if (!$hasFile): ?>
                                                <p class="text-gray-500 italic mb-4">No consultation or additional files uploaded.</p>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Centered Action Buttons -->
                                        <?php if ($appointment['appointment_status'] === 'Booked'): ?>
                                            <div class="w-full flex justify-center space-x-4 mt-6">
                                                <button id="arrivedBtn-<?= $appointment['id'] ?>" class="bg-green-500 text-white py-2 px-6 rounded-md text-sm font-semibold hover:bg-green-600">
                                                    Arrived
                                                </button>
                                                <button id="notArrivedBtn-<?= $appointment['id'] ?>" class="bg-red-500 text-white py-2 px-6 rounded-md text-sm font-semibold hover:bg-red-600">
                                                    Not Arrived
                                                </button>
                                            </div>
                                        <?php else: ?>
                                            <div class="w-full flex justify-center mt-6">
                                                <span class="text-gray-500 text-sm font-medium italic">
                                                    Status already marked as <strong><?= htmlspecialchars($appointment['appointment_status']) ?></strong>.
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center py-4">No appointments found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../functions/alert.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    function openTab(evt, tabName) {
        // Hide all tabcontent
        var tabcontent = document.getElementsByClassName("tabcontent");
        for (var i = 0; i < tabcontent.length; i++) {
            tabcontent[i].classList.remove("active");
        }

        // Remove active class from all tablinks
        var tablinks = document.getElementsByClassName("tablinks");
        for (var i = 0; i < tablinks.length; i++) {
            tablinks[i].classList.remove("active");
        }

        // Show the current tab and add active class to the button
        document.getElementById(tabName).classList.add("active");
        evt.currentTarget.classList.add("active");
    }

    function updateAppointmentStatus(appointmentId, status, reason = '') {
        Swal.fire({
            title: 'Updating...',
            html: 'Please wait while we update the status.',
            didOpen: () => Swal.showLoading(),
            allowOutsideClick: false,
        });

        $.ajax({
            url: '../controller/change_status.php',
            type: 'POST',
            data: { appointmentId, status, reason },
            success: function(response) {
                Swal.close();
                if (response.trim() === "success") {
                    Swal.fire({
                        icon: 'success',
                        title: `Appointment marked as ${status}`,
                        showConfirmButton: false,
                        timer: 1500
                    });

                    // Update the status in the table
                    const statusSpan = document.getElementById(`status-${appointmentId}`);
                    if (statusSpan) {
                        statusSpan.textContent = status;
                        // Update status classes
                        statusSpan.className = 'px-2 py-1 rounded-full text-xs font-semibold';
                        if (status === 'Arrived') {
                            statusSpan.classList.add('bg-blue-500', 'text-white');
                        } else if (status === 'Not Arrived') {
                            statusSpan.classList.add('bg-red-500', 'text-white');
                        } else {
                            statusSpan.classList.add('bg-gray-200', 'text-gray-800');
                        }
                    }

                    // Hide both buttons and show status message
                    const arrivedBtn = document.getElementById(`arrivedBtn-${appointmentId}`);
                    const notArrivedBtn = document.getElementById(`notArrivedBtn-${appointmentId}`);
                    const modal = document.getElementById(`modal-${appointmentId}`);
                    const buttonContainer = arrivedBtn?.parentElement;
                    if (buttonContainer) {
                        buttonContainer.innerHTML = `
                            <span class="text-gray-500 text-sm font-medium italic">
                                Status already marked as <strong>${status}</strong>.
                            </span>
                        `;
                    }
                    // Optionally close the modal
                    if (modal) {
                        modal.classList.add('hidden');
                    }
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'There was an error updating the appointment status.',
                    });
                }
            },
            error: function() {
                Swal.close();
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred while updating the appointment status.',
                });
            }
        });
    }

    // Open modal
    function openModal(appointmentId) {
        document.querySelectorAll('[id^="modal-"]').forEach(modal => modal.classList.add('hidden'));
        document.getElementById('modal-' + appointmentId).classList.remove('hidden');
    }

    // Close modals
    <?php foreach ($appointments as $appointment): ?>
    const closeBtn<?= $appointment['id'] ?> = document.getElementById('closeBtn-<?= $appointment['id'] ?>');
    closeBtn<?= $appointment['id'] ?>.addEventListener('click', () => {
        document.getElementById('modal-<?= $appointment['id'] ?>').classList.add('hidden');
    });
    <?php endforeach; ?>

    // Attach event listeners
    <?php foreach ($appointments as $appointment): ?>
    const arrivedBtn<?= $appointment['id'] ?> = document.getElementById('arrivedBtn-<?= $appointment['id'] ?>');
    const notArrivedBtn<?= $appointment['id'] ?> = document.getElementById('notArrivedBtn-<?= $appointment['id'] ?>');

    if (arrivedBtn<?= $appointment['id'] ?>) {
        arrivedBtn<?= $appointment['id'] ?>.addEventListener('click', function() {
            Swal.fire({
                title: 'Confirm Arrival',
                text: "Are you sure you want to mark this appointment as Arrived?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, mark as Arrived',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    updateAppointmentStatus(<?= $appointment['id'] ?>, 'Arrived');
                }
            });
        });
    }

    if (notArrivedBtn<?= $appointment['id'] ?>) {
        notArrivedBtn<?= $appointment['id'] ?>.addEventListener('click', function() {
            Swal.fire({
                title: 'Confirm Non-Arrival',
                text: "Are you sure you want to mark this appointment as Not Arrived?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Reason for absence',
                        input: 'textarea',
                        inputLabel: 'Please provide a reason why the patient did not arrive',
                        inputPlaceholder: 'Enter reason here...',
                        inputAttributes: { 'aria-label': 'Reason for absence' },
                        showCancelButton: true,
                        confirmButtonText: 'Submit Reason',
                        cancelButtonText: 'Cancel',
                        preConfirm: (reason) => {
                            if (!reason) {
                                Swal.showValidationMessage('Reason is required.');
                            }
                            return reason;
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Confirm Submission',
                                text: "Are you sure you want to submit this reason for non-arrival?",
                                icon: 'question',
                                showCancelButton: true,
                                confirmButtonText: 'Yes, submit',
                                cancelButtonText: 'Cancel'
                            }).then((confirmResult) => {
                                if (confirmResult.isConfirmed) {
                                    updateAppointmentStatus(<?= $appointment['id'] ?>, 'Not Arrived', result.value);
                                }
                            });
                        }
                    });
                }
            });
        });
    }
    <?php endforeach; ?>
    </script>

<?php
include 'message.php';
include '../components/footer.php';
?>
</body>
</html>