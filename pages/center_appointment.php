<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}


include '../connection/dbconnection.php';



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
</style>

<body class="bg-[#aef0f6] min-h-screen flex flex-col">
<?php
include '../components/navbar_center.php';

$therapists = [];
if ($centerId) {
    $stmt = $conn->prepare("
        SELECT id, first_name, last_name
        FROM user
        WHERE center_Id = ? AND profile_id = 4
    ");
    $stmt->bind_param("i", $centerId);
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
        appointments.consultation_photo,
        appointments.additional_file_1,
        appointments.additional_file_2,
        appointments.appointment_status,
        appointments.assignedTo,
        therapists.first_name AS therapist_first_name,
        therapists.last_name AS therapist_last_name
    FROM appointments 
    JOIN user ON appointments.guardianId = user.id
    LEFT JOIN user AS therapists ON appointments.assignedTo = therapists.id
    WHERE appointments.centerId = '$centerId'
";

$result = $conn->query($sql);
$appointments = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $appointments[] = $row;
    }
}
?>  

<main class="flex-grow flex items-start justify-center p-6 font-sans">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-7xl p-6" style="height: 600px; max-height: 90vh; display: flex; flex-direction: column;">
        <h1 class="text-black text-xl font-semibold mb-1">Upcoming Appointments</h1>

        <div style="flex: 1 1 auto; overflow-y: auto;">
            <table class="w-full text-sm text-gray-700 border-separate border-spacing-y-2">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-xs uppercase tracking-wide">
                        <th class="py-3 px-4 text-left font-medium">GUARDIAN NAME</th>
                        <th class="py-3 px-4 text-left font-medium">PATIENT NAME</th>
                        <th class="py-3 px-4 text-left font-medium">STATUS</th>
                        <th class="py-3 px-4 text-left font-medium">ASSIGNED TO</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($appointments)): ?>
                        <?php foreach ($appointments as $appointment): ?>
                            <tr onclick="openAppointmentModal(<?= $appointment['id'] ?>)" class="cursor-pointer hover:bg-gray-200">
                                <td><?= htmlspecialchars($appointment['guardian_first_name'].' '.$appointment['guardian_last_name']) ?></td>
                                <td><?= htmlspecialchars($appointment['patient_name']) ?></td>
                                <td>
                                    <?php
                                        $status = htmlspecialchars($appointment['appointment_status']);
                                        $statusClasses = '';

                                        if ($status === 'Booked') {
                                            $statusClasses = 'bg-blue-100 text-blue-600';
                                        } elseif ($status === 'Arrived') {
                                            $statusClasses = 'bg-blue-500 text-white';
                                        } elseif ($status === 'Not Arrived') {
                                            $statusClasses = 'bg-red-500 text-white';
                                        } else {
                                            $statusClasses = 'bg-gray-200 text-gray-800';
                                        }
                                    ?>
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $statusClasses ?>">
                                        <?= $status ?>
                                    </span>
                                </td>
                                <td id="assigned-to-<?= $appointment['id'] ?>">
                                    <?php
                                        if ($appointment['assignedTo']) {
                                            echo htmlspecialchars($appointment['therapist_first_name'] . ' ' . $appointment['therapist_last_name']);
                                        } else {
                                            echo 'Not Assigned';
                                        }
                                    ?>
                                </td>
                            </tr>

                            <!-- MODAL -->
                            <div id="modal-<?= $appointment['id'] ?>" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
                                <!-- MODAL BOX -->
                                <div class="relative bg-white p-8 rounded-lg shadow-lg w-full max-w-3xl mx-4">
                                    <!-- Close Button -->
                                    <button id="closeBtn-<?= $appointment['id'] ?>" 
                                            class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 text-2xl font-bold" 
                                            aria-label="Close modal" 
                                            type="button"
                                            onclick="document.getElementById('modal-<?= $appointment['id'] ?>').classList.add('hidden')">
                                        &times;
                                    </button>

                                    <div class="flex items-start space-x-3 mb-4 mt-2">
                                        <img src="../images/appointment.png" alt="Appointment Icon" class="h-10 w-10 mt-1">
                                        <div class="flex flex-col justify-center">
                                            <h2 class="text-sm text-gray-500 font-semibold">Appointment</h2>
                                            <span class="text-black text-xl font-bold leading-5">APPT-<?= htmlspecialchars($appointment['id']) ?></span>
                                        </div>
                                    </div>
                                    <hr class="border-t-2 border-gray-400 mb-4">

                                    <!-- Modal Content with Tabs -->
                                    <div class="text-sm text-gray-900 max-h-[70vh] overflow-y-auto pr-2">
                                        <!-- Tabs Header -->
                                        <div class="flex border-b mb-4">
                                            <button class="tab-btn px-4 py-2 text-sm font-medium text-blue-600 border-b-2 border-blue-600"
                                                data-tab="details-<?= $appointment['id'] ?>" data-appt="<?= $appointment['id'] ?>">Details</button>
                                            <button class="tab-btn px-4 py-2 text-sm font-medium text-gray-500 hover:text-blue-600"
                                                data-tab="diagnosis-<?= $appointment['id'] ?>" data-appt="<?= $appointment['id'] ?>">Medical Diagnosis</button>
                                            <button class="tab-btn px-4 py-2 text-sm font-medium text-gray-500 hover:text-blue-600"
                                                data-tab="assign-<?= $appointment['id'] ?>" data-appt="<?= $appointment['id'] ?>">Assign Analyst</button>
                                        </div>

                                        <!-- Tab Content -->
                                        <div id="tab-details-<?= $appointment['id'] ?>" class="tab-content">
                                            <div class="grid grid-cols-2 gap-x-6 gap-y-3">
                                                <div><span class="block text-xs text-gray-500 font-medium">Patient Name</span>
                                                    <span class="block text-lg font-bold text-gray-900"><?= htmlspecialchars($appointment['patient_name']) ?></span>
                                                </div>
                                                <div><span class="block text-xs text-gray-500 font-medium">Appointment Type</span>
                                                    <span class="block text-lg font-bold text-gray-900"><?= htmlspecialchars($appointment['appointment_type']) ?></span>
                                                </div>
                                                <div><span class="block text-xs text-gray-500 font-medium">Age</span>
                                                    <span class="block text-lg font-bold text-gray-900"><?= htmlspecialchars($appointment['age']) ?></span>
                                                </div>
                                                <div><span class="block text-xs text-gray-500 font-medium">Relationship</span>
                                                    <span class="block text-lg font-bold text-gray-900"><?= htmlspecialchars($appointment['relationship']) ?></span>
                                                </div>
                                                <div><span class="block text-xs text-gray-500 font-medium">Guardian Name</span>
                                                    <span class="block text-lg font-bold text-gray-900"><?= htmlspecialchars($appointment['guardian_first_name'].' '.$appointment['guardian_last_name']) ?></span>
                                                </div>
                                                <div><span class="block text-xs text-gray-500 font-medium">Date</span>
                                                    <span class="block text-lg font-bold text-gray-900"><?= htmlspecialchars($appointment['appointment_date']) ?></span>
                                                </div>
                                                <div><span class="block text-xs text-gray-500 font-medium">Start Time</span>
                                                    <span class="block text-lg font-bold text-gray-900"><?= date('h:i A', strtotime($appointment['start_time'])) ?></span>
                                                </div>
                                                <div><span class="block text-xs text-gray-500 font-medium">End Time</span>
                                                    <span class="block text-lg font-bold text-gray-900"><?= date('h:i A', strtotime($appointment['end_time'])) ?></span>
                                                </div>
                                                <div><span class="block text-xs text-gray-500 font-medium">Status</span>
                                                    <span class="block text-lg font-bold text-gray-900"><?= htmlspecialchars($appointment['appointment_status']) ?></span>
                                                </div>
                                                <div class="col-span-2">
                                                    <span class="block text-xs text-gray-500 font-medium">Concern</span>
                                                    <p class="mt-1 text-lg font-bold text-gray-900 bg-gray-100 p-3 rounded-lg"><?= htmlspecialchars($appointment['concern']) ?></p>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="tab-diagnosis-<?= $appointment['id'] ?>" class="tab-content hidden">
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

                                        <!-- UPDATED ASSIGN SECTION -->
                                        <div id="tab-assign-<?= $appointment['id'] ?>" class="tab-content hidden">
                                            <label for="assign_therapist_<?= $appointment['id'] ?>" class="block text-xs text-gray-500 font-medium mb-2">Assign To</label>
                                            <select id="assign_therapist_<?= $appointment['id'] ?>" 
                                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2"
                                                    style="--tw-ring-color: #21C4D7;">
                                                <option value="">Select Therapist</option>
                                                <?php foreach ($therapists as $therapist): ?>
                                                    <option value="<?= htmlspecialchars($therapist['id']) ?>">
                                                        <?= htmlspecialchars($therapist['first_name'] . ' ' . $therapist['last_name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <div class="w-full flex justify-center mt-4">
                                                <button class="text-white py-2 px-6 rounded-md text-sm font-semibold transition duration-200"
                                                        style="background-color: #21C4D7;"
                                                        onmouseover="this.style.backgroundColor='#1BB0C1'"
                                                        onmouseout="this.style.backgroundColor='#21C4D7'"
                                                        onclick="saveTherapistAssignment(<?= $appointment['id'] ?>)">
                                                    Save
                                                </button>
                                            </div>
                                        </div>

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
    </div>
</main>

<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const apptId = btn.dataset.appt;
        document.querySelectorAll(`#modal-${apptId} .tab-btn`).forEach(b => {
            b.classList.remove('text-blue-600', 'border-blue-600', 'border-b-2');
            b.classList.add('text-gray-500');
        });
        document.querySelectorAll(`#modal-${apptId} .tab-content`).forEach(c => c.classList.add('hidden'));
        btn.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
        document.getElementById('tab-' + btn.dataset.tab).classList.remove('hidden');
    });
});

function saveTherapistAssignment(appointmentId) {
    const selectEl = document.getElementById('assign_therapist_' + appointmentId);
    const therapistId = selectEl.value;
    const typedName = selectEl.options[selectEl.selectedIndex]?.text || '';

    if (therapistId) {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Are you sure you want to assign it?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#21C4D7',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, assign it!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Assigning...',
                    text: 'Please wait while we assign the therapist.',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                const data = { therapistId: therapistId, appointmentId: appointmentId };

                fetch('../controller/save_therapist_controller.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        document.getElementById('assigned-to-' + appointmentId).innerText = typedName;
                        document.getElementById('modal-' + appointmentId).classList.add('hidden');
                        Swal.fire({
                            icon: 'success',
                            title: 'Therapist Assigned!',
                            text: 'The behavioral analyst has been successfully assigned.',
                            timer: 5000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Failed', text: 'Failed to assign behavioral analyst. Please try again.' });
                    }
                })
                .catch(error => {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'An error occurred. Please try again.' });
                    console.error('Error:', error);
                });
            }
        });
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'No therapist selected',
            text: 'Please select a therapist from the dropdown.'
        });
    }
}

function openAppointmentModal(appointmentId) {
    document.querySelectorAll('[id^="modal-"]').forEach(modal => modal.classList.add('hidden'));
    document.getElementById('modal-' + appointmentId).classList.remove('hidden');
}

<?php foreach ($appointments as $appointment): ?>
const closeBtn<?= $appointment['id'] ?> = document.getElementById('closeBtn-<?= $appointment['id'] ?>');
closeBtn<?= $appointment['id'] ?>.addEventListener('click', () => {
    document.getElementById('modal-<?= $appointment['id'] ?>').classList.add('hidden');
});
<?php endforeach; ?>

document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        document.querySelectorAll('[id^="modal-"]').forEach(modal => modal.classList.add('hidden'));
    }
});
</script>
 <?php
  include 'message.php';
  include '../components/footer.php';
  ?>
</body>
</html>
