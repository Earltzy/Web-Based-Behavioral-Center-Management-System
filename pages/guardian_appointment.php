
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

include '../components/header.php';
include '../connection/dbconnection.php';

// Get logged-in guardian ID from session
$userid = $_SESSION['id'] ?? 0;

$sql = "
    SELECT 
        a.id,
        a.appointment_type,
        a.patient_name,
        a.age,
        a.relationship,
        a.appointment_date,
        a.start_time,
        a.end_time,
        a.concern,
        a.centerId,
        a.guardianId,
        a.appointment_status,
        c.center_name,
        c.logo,
        c.address_id,
        c.description
    FROM appointments a
    JOIN center c ON a.centerId = c.Id
    WHERE a.guardianId = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userid);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Get unique patients for dropdown
$patients = array_unique(array_column($appointments, 'patient_name'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments</title>
    <?php include '../components/header.php'; ?>

    <style>
        main .bg-white {
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,.1);
            border-radius: 10px;
            padding: 24px;
        }
        table {
            width: 100%;
            text-align: left;
            border-collapse: collapse;
        }
        thead { background: #F8FAFC; }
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
        tr:nth-child(even) { background: #F9FAFB; }
        tr:hover { background: #F1F5F9; }

        /* Ensure modals and SweetAlert appear correctly */
        .swal2-container { z-index: 11000 !important; }
        .fixed.inset-0 { z-index: 10000; }

        /* Search and Filter Styles */
        .search-filter-container {
            display: flex;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            align-items: center;
        }
        .search-box {
            position: relative;
            flex: 1;
            min-width: 250px;
        }
        .search-input {
            width: 100%;
            padding: 10px 40px 10px 16px;
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            font-size: 14px;
        }
        .search-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6B7280;
        }
        .filter-dropdown {
            min-width: 200px;
        }
        .filter-select {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid #D1D5DB;
            border-radius: 8px;
            font-size: 14px;
            background-color: white;
        }

        /* Rebook modal styles */
        .readonly-field {
            background-color: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 12px;
            color: #6b7280;
            cursor: not-allowed;
        }

        /* Button Styles */
        .btn-view {
            background-color: #556673;
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-view:hover {
            background-color: #45525f;
        }
        .btn-rebook {
            background-color: #556673;
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-left: 4px;
        }
        .btn-rebook:hover {
            background-color: #45525f;
        }
        .btn-edit {
            background-color: #556673;
            color: white;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s;
            margin-left: 4px;
        }
        .btn-edit:hover {
            background-color: #45525f;
        }

        /* Modal Button Styles */
        .modal-btn-primary {
            background-color: #556673;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .modal-btn-primary:hover {
            background-color: #45525f;
        }
        .modal-btn-secondary {
            background-color: #9ca3af;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            border: none;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .modal-btn-secondary:hover {
            background-color: #6b7280;
        }
        .modal-btn-disabled {
            background-color: #d1d5db;
            color: #9ca3af;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 14px;
            border: none;
            cursor: not-allowed;
        }

        /* Modal Title Styles */
        .modal-title {
            color: #556673;
            font-weight: 600;
        }
        .modal-subtitle {
            color: #556673;
            font-weight: 500;
        }
    </style>
</head>

<body class="bg-[#aef0f6] min-h-screen flex flex-col">

    <?php include '../components/navbar_guardian.php'; ?>

    <main class="flex-grow flex items-start justify-center p-6 font-sans">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-7xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-black text-xl font-semibold">My Appointments</h1>
            </div>

            <!-- Search and Filter Section -->
            <div class="search-filter-container">
                <!-- Search Box -->
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="Search appointments..." class="search-input">
                    <svg class="search-icon w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>

                <!-- Patient Filter Dropdown -->
                <div class="filter-dropdown">
                    <select id="patientFilter" class="filter-select">
                        <option value="">All Patients</option>
                        <?php foreach ($patients as $patient): ?>
                            <option value="<?= htmlspecialchars($patient) ?>"><?= htmlspecialchars($patient) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Status Filter Dropdown -->
                <div class="filter-dropdown">
                    <select id="statusFilter" class="filter-select">
                        <option value="">All Status</option>
                        <option value="Booked">Booked</option>
                        <option value="Arrived">Arrived</option>
                        <option value="Not Arrive">Not Arrive</option>
                    </select>
                </div>
            </div>

            <table class="w-full text-sm text-gray-700 border-separate border-spacing-y-2" id="appointmentsTable">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-xs uppercase tracking-wide">
                        <th>PATIENT NAME</th>
                        <th>CENTER</th>
                        <th>DATE</th>
                        <th>START TIME</th>
                        <th>END TIME</th>
                        <th>APPOINTMENT TYPE</th>
                        <th>STATUS</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($appointments)): ?>
                        <?php foreach ($appointments as $appointment): ?>
                            <?php
                                $status = $appointment['appointment_status'];
                                $statusClass = '';
                                if ($status === 'Booked') {
                                    $statusClass = 'bg-blue-100 text-blue-600';
                                } elseif ($status === 'Arrived') {
                                    $statusClass = 'bg-green-100 text-green-600';
                                } elseif ($status === 'Not Arrive') {
                                    $statusClass = 'bg-red-100 text-red-600';
                                }
                            ?>

                            <tr class="appointment-row hover:bg-gray-50" data-patient="<?= htmlspecialchars($appointment['patient_name']) ?>" data-status="<?= htmlspecialchars($status) ?>">
                                <td><?= htmlspecialchars($appointment['patient_name']) ?></td>
                                <td><?= htmlspecialchars($appointment['center_name']) ?></td>
                                <td><?= htmlspecialchars($appointment['appointment_date']) ?></td>
                                <td class="start-time"><?= date('h:i A', strtotime($appointment['start_time'])) ?></td>
                                <td class="end-time"><?= date('h:i A', strtotime($appointment['end_time'])) ?></td>
                                <td><?= htmlspecialchars($appointment['appointment_type']) ?></td>
                                <td>
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?= $statusClass ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>
                                <td class="space-x-1">
                                    <!-- View Button - Always Visible -->
                                    <button onclick="openModal(<?= $appointment['id'] ?>)" 
                                            class="btn-view">
                                        View
                            </button>
                                    
                                    

                                    
                                    <!-- Edit Time Button - Only for Booked appointments more than 1 hour away -->
                                <?php
                                    $appointmentDateTime = strtotime($appointment['appointment_date'] . ' ' . $appointment['start_time']);
                                    $now = time();
                                    $hoursDifference = ($appointmentDateTime - $now) / 3600;
                                    $canEdit = $hoursDifference > 1 && $status === 'Booked';
                                ?>
                            </td>

                            <!-- VIEW MODAL -->
                            <div id="modal-<?= $appointment['id'] ?>" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
                                <div class="relative bg-white p-8 rounded-lg shadow-lg w-full max-w-3xl mx-4">
                                    
                                    <div class="flex items-start space-x-3 mb-4 mt-2">
                                        <img src="../images/appointment.png" alt="Appointment Icon" class="h-10 w-10 mt-1">
                                        <div>
                                            <h2 class="text-sm text-gray-500 font-semibold">Appointment</h2>
                                            <span class="text-black text-xl font-bold">APPT-<?= $appointment['id'] ?></span>
                                        </div>
                                    </div>

                                    <hr class="border-t-2 border-gray-400 mb-4">
                                    <button id="closeBtn-<?= $appointment['id'] ?>" class="absolute top-2 right-2 text-gray-500 hover:text-gray-700 text-xl font-bold">&times;</button>

                                    <div class="grid grid-cols-[120px_1fr] gap-x-4 gap-y-3 text-sm text-gray-900 mt-2">
                                        <span class="text-gray-500">Patient Name:</span>
                                        <span class="text-gray-800 font-semibold"><?= htmlspecialchars($appointment['patient_name']) ?></span>

                                        <span class="text-gray-500">Appointment Type:</span>
                                        <span class="text-gray-800 font-semibold"><?= htmlspecialchars($appointment['appointment_type']) ?></span>

                                        <span class="text-gray-500">Age:</span>
                                        <span class="text-gray-800 font-semibold"><?= htmlspecialchars($appointment['age']) ?></span>

                                        <span class="text-gray-500">Relationship:</span>
                                        <span class="text-gray-800 font-semibold"><?= htmlspecialchars($appointment['relationship']) ?></span>

                                        <span class="text-gray-500">Center Name:</span>
                                        <span class="text-gray-800 font-semibold"><?= htmlspecialchars($appointment['center_name']) ?></span>

                                        <span class="text-gray-500">Date:</span>
                                        <span class="text-gray-800 font-semibold"><?= htmlspecialchars($appointment['appointment_date']) ?></span>

                                        <span class="text-gray-500">Start Time:</span>
                                        <span class="text-gray-800 font-semibold modal-start"><?= date('h:i A', strtotime($appointment['start_time'])) ?></span>

                                        <span class="text-gray-500">End Time:</span>
                                        <span class="text-gray-800 font-semibold modal-end"><?= date('h:i A', strtotime($appointment['end_time'])) ?></span>

                                        <span class="text-gray-500">Status:</span>
                                        <span class="text-gray-800 font-semibold"><?= htmlspecialchars($appointment['appointment_status']) ?></span>

                                        <span class="text-gray-500">Concern:</span>
                                        <span class="text-gray-800 font-semibold"><?= nl2br(htmlspecialchars($appointment['concern'])) ?></span>
                                    </div>

                                    <?php
                                        $canEdit = $hoursDifference > 1 && $status === 'Booked';
                                    ?>

                                    <div class="mt-6 text-right">
                                        <?php if (!$canEdit): ?>
                                            <button disabled class="modal-btn-disabled">
                                                Edit Booking Hours (Disabled)
                                            </button>
                                            <p class="text-xs text-gray-500 mt-1">
                                                Editing allowed only if the appointment is more than 1 hour away and status is Booked.
                                            </p>
                                        <?php else: ?>
                                            <button onclick="openEdit(<?= $appointment['id'] ?>)"
                                                    class="modal-btn-primary">
                                                Edit Booking Hours
                                            </button>
                                        <?php endif; ?>
                                    </div>

                                    <!-- EDIT FORM -->
                                    <div id="edit-<?= $appointment['id'] ?>" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
                                        <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md mx-4">
                                            <h3 class="text-lg font-semibold mb-4 modal-title">Edit Booking Hours – APPT-<?= $appointment['id'] ?></h3>

                                            <form id="editForm-<?= $appointment['id'] ?>">
                                                <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">

                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium text-gray-700">Start Time</label>
                                                    <input type="time" name="start_time"
                                                           value="<?= substr($appointment['start_time'], 0, 5) ?>"
                                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                                </div>

                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium text-gray-700">End Time</label>
                                                    <input type="time" name="end_time"
                                                           value="<?= substr($appointment['end_time'], 0, 5) ?>"
                                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                                </div>

                                                <div class="flex justify-end space-x-2">
                                                    <button type="button" onclick="closeEdit(<?= $appointment['id'] ?>)"
                                                            class="modal-btn-secondary">
                                                        Cancel
                                                    </button>
                                                    <button type="submit"
                                                            class="modal-btn-primary">
                                                        Save
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- REBOOK MODAL -->
                            <div id="rebook-<?= $appointment['id'] ?>" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50">
                                <div class="bg-white p-8 rounded-lg shadow-xl w-[600px] max-w-full max-h-screen overflow-y-auto relative">
                                    <div class="modal-content bg-white p-6 rounded shadow-md max-w-xl mx-auto">
                                        <div class="flex justify-between items-center mb-6">
                                            <div class="flex items-center gap-2">
                                                <svg class="w-6 h-6 text-[#556673]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M8 7V3m8 4V3M3 11h18M5 19h14a2 2 0 002-2v-5H3v5a2 2 0 002 2z" />
                                                </svg>
                                                <h2 class="text-lg font-semibold modal-title">Rebook Appointment</h2>
                                            </div>
                                            <button type="button"
                                                class="text-gray-600 hover:text-red-500 text-2xl font-bold"
                                                onclick="closeRebook(<?= $appointment['id'] ?>)">×</button>
                                        </div>
                                        <form id="rebookForm-<?= $appointment['id'] ?>">
                                            <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">
                                            
                                            <div class="mb-6">
                                                <p style="text-align: center; padding-bottom: 20px; font-weight: bold; color: #556673;">Update Your Appointment Details</p>
                                                <p style="text-align: center; padding-bottom: 20px; color: #556673; font-weight: bold; font-size: 16px;">REBOOK APPOINTMENT</p>
                                                
                                                <!-- Non-editable fields (blocked) -->
                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Appointment Type</label>
                                                    <div class="readonly-field">
                                                        <?= htmlspecialchars($appointment['appointment_type']) ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Patient Full Name</label>
                                                    <div class="readonly-field">
                                                        <?= htmlspecialchars($appointment['patient_name']) ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Age</label>
                                                    <div class="readonly-field">
                                                        <?= htmlspecialchars($appointment['age']) ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="mb-4">
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Center Name</label>
                                                    <div class="readonly-field">
                                                        <?= htmlspecialchars($appointment['center_name']) ?>
                                                    </div>
                                                </div>

                                                <!-- Editable fields -->
                                                <div class="mb-4">
                                                    <label for="relationship-<?= $appointment['id'] ?>" class="block text-sm font-medium text-gray-700">Relationship</label>
                                                    <select id="relationship-<?= $appointment['id'] ?>" name="relationship"
                                                        class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#556673] focus:border-[#556673]" required>
                                                        <option value="">Select Relationship</option>
                                                        <option value="Legal Parent" <?= $appointment['relationship'] === 'Legal Parent' ? 'selected' : '' ?>>Legal Parent</option>
                                                        <option value="Sister" <?= $appointment['relationship'] === 'Sister' ? 'selected' : '' ?>>Sister</option>
                                                        <option value="Brother" <?= $appointment['relationship'] === 'Brother' ? 'selected' : '' ?>>Brother</option>
                                                        <option value="Others" <?= $appointment['relationship'] === 'Others' ? 'selected' : '' ?>>Others</option>
                                                    </select>
                                                </div>

                                                <div class="mb-4">
                                                    <label for="appointment_date-<?= $appointment['id'] ?>" class="block text-sm font-medium text-gray-700">Appointment Date</label>
                                                    <input type="date" id="appointment_date-<?= $appointment['id'] ?>" name="appointment_date" 
                                                           value="<?= htmlspecialchars($appointment['appointment_date']) ?>"
                                                           min="<?= date('Y-m-d') ?>"
                                                           class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#556673] focus:border-[#556673]" 
                                                           required>
                                                </div>

                                                <div class="mb-4 flex gap-4">
                                                    <div class="w-1/2">
                                                        <label for="start_time-<?= $appointment['id'] ?>" class="block text-sm font-medium text-gray-700">Start Time</label>
                                                        <input type="time" id="start_time-<?= $appointment['id'] ?>" name="start_time"
                                                               value="<?= substr($appointment['start_time'], 0, 5) ?>"
                                                               class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#556673] focus:border-[#556673]" 
                                                               required>
                                                    </div>
                                                    <div class="w-1/2">
                                                        <label for="end_time-<?= $appointment['id'] ?>" class="block text-sm font-medium text-gray-700">End Time</label>
                                                        <input type="time" id="end_time-<?= $appointment['id'] ?>" name="end_time"
                                                               value="<?= substr($appointment['end_time'], 0, 5) ?>"
                                                               class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#556673] focus:border-[#556673]" 
                                                               required>
                                                    </div>
                                                </div>

                                                <div class="mb-4">
                                                    <label for="concern-<?= $appointment['id'] ?>" class="block text-sm font-medium text-gray-700">Concern</label>
                                                    <textarea id="concern-<?= $appointment['id'] ?>" name="concern"
                                                              rows="4"
                                                              class="w-full p-3 border border-gray-300 rounded-md focus:ring-2 focus:ring-[#556673] focus:border-[#556673]" 
                                                              required><?= htmlspecialchars($appointment['concern']) ?></textarea>
                                                </div>

                                                <div class="flex justify-end space-x-2 mt-6">
                                                    <button type="button" onclick="closeRebook(<?= $appointment['id'] ?>)"
                                                            class="modal-btn-secondary">
                                                        Cancel
                                                    </button>
                                                    <button type="submit"
                                                            class="modal-btn-primary">
                                                        Rebook Appointment
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-gray-500">No appointments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- No Results Message -->
            <div id="noResults" class="hidden text-center py-8 text-gray-500">
                <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-lg">No appointments match your search criteria.</p>
                <p class="text-sm mt-2">Try adjusting your search or filters.</p>
            </div>
        </div>
    </main>

    <?php include '../components/footer.php'; ?>

    <script>
        // Search and Filter Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const patientFilter = document.getElementById('patientFilter');
            const statusFilter = document.getElementById('statusFilter');
            const appointmentRows = document.querySelectorAll('.appointment-row');
            const noResults = document.getElementById('noResults');

            function filterAppointments() {
                const searchTerm = searchInput.value.toLowerCase();
                const selectedPatient = patientFilter.value;
                const selectedStatus = statusFilter.value;

                let visibleCount = 0;

                appointmentRows.forEach(row => {
                    const patientName = row.getAttribute('data-patient').toLowerCase();
                    const status = row.getAttribute('data-status');
                    const rowText = row.textContent.toLowerCase();

                    const matchesSearch = rowText.includes(searchTerm);
                    const matchesPatient = !selectedPatient || patientName === selectedPatient.toLowerCase();
                    const matchesStatus = !selectedStatus || status === selectedStatus;

                    if (matchesSearch && matchesPatient && matchesStatus) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Show/hide no results message
                if (visibleCount === 0) {
                    noResults.classList.remove('hidden');
                } else {
                    noResults.classList.add('hidden');
                }
            }

            searchInput.addEventListener('input', filterAppointments);
            patientFilter.addEventListener('change', filterAppointments);
            statusFilter.addEventListener('change', filterAppointments);
        });

        // REBOOK FORM SUBMISSION
        document.querySelectorAll('form[id^="rebookForm-"]').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Rebook Appointment?',
                    text: 'This will create a new appointment with the updated details.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#556673',
                    cancelButtonColor: '#9ca3af',
                    confirmButtonText: 'Yes, rebook',
                    cancelButtonText: 'No, cancel'
                }).then(result => {
                    if (!result.isConfirmed) return;

                    const formData = new FormData(this);
                    const appointmentId = formData.get('appointment_id');

                    console.log('Sending rebook request for appointment:', appointmentId);
                    console.log('Form data:', Object.fromEntries(formData));

                    fetch('../controller/rebook_appointment_controller.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(r => {
                        console.log('Response status:', r.status);
                        if (!r.ok) {
                            throw new Error('Network response was not ok: ' + r.statusText);
                        }
                        return r.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);
                        if (!data.success) {
                            Swal.fire('Error', data.msg || 'Failed to rebook appointment', 'error');
                            return;
                        }

                        closeRebook(appointmentId);

                        Swal.fire({
                            title: 'Appointment Rebooked!',
                            text: 'Your appointment has been successfully rebooked.',
                            icon: 'success',
                            timer: 2000,
                            timerProgressBar: true,
                            willClose: () => location.reload()
                        });
                    })
                    .catch(err => {
                        console.error('Fetch error:', err);
                        Swal.fire('Network error', 'Please try again later. Error: ' + err.message, 'error');
                    });
                });
            });
        });

        // EXISTING EDIT FORM LOGIC (keep your current edit functionality)
        document.querySelectorAll('form[id^="rebookForm-"]').forEach(form => {
          form.addEventListener('submit', function (e) {
            e.preventDefault();

            Swal.fire({
            title: 'Rebook Appointment?',
            text: 'This will create a new appointment with the updated details.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#556673',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'Yes, rebook',
            cancelButtonText: 'No, cancel'
        }).then(result => {
            if (!result.isConfirmed) return;

            const formData = new FormData(this);
            const appointmentId = formData.get('appointment_id');

            fetch('../controller/rebook_appointment_controller.php', {
                method: 'POST',
                body: formData
            })
            .then(r => {
                if (!r.ok) {
                    throw new Error('Network response was not ok: ' + r.statusText);
                }
                return r.json();
            })
            .then(data => {
                if (!data.success) {
                    Swal.fire('Error', data.msg || 'Failed to rebook appointment', 'error');
                    return;
                }

                closeRebook(appointmentId);

                // ✅ FIXED: Show better success message with progress info
                let successMessage = 'Your appointment has been successfully rebooked.';
                if (data.copied_rows > 0) {
                    successMessage += ` ${data.copied_rows} progress records were copied.`;
                } else if (data.progress_created) {
                    successMessage += ' Progress tracking has been initialized.';
                }

                Swal.fire({
                    title: 'Appointment Rebooked!',
                    text: successMessage,
                    icon: 'success',
                    timer: 3000,
                    timerProgressBar: true,
                    willClose: () => location.reload()
                });
            })
            .catch(err => {
                console.error('Fetch error:', err);
                Swal.fire('Network error', 'Please try again later. Error: ' + err.message, 'error');
            });
        });
    });
});

        // MODAL FUNCTIONS
        function openModal(id) {
            document.querySelectorAll('[id^="modal-"]').forEach(m => m.classList.add('hidden'));
            document.getElementById('modal-' + id).classList.remove('hidden');
        }

        function openRebook(id) {
            event?.stopPropagation();
            document.getElementById('rebook-' + id).classList.remove('hidden');
        }

        function closeRebook(id) {
            document.getElementById('rebook-' + id).classList.add('hidden');
        }

        function openEdit(id) {
            event?.stopPropagation();
            document.getElementById('edit-' + id).classList.remove('hidden');
        }

        function closeEdit(id) {
            document.getElementById('edit-' + id).classList.add('hidden');
        }

        // Close modals when clicking outside
        document.querySelectorAll('.fixed.inset-0').forEach(modal => {
            modal.addEventListener('click', function (e) {
                if (e.target === this) this.classList.add('hidden');
            });
        });

        // Close buttons
        document.querySelectorAll('[id^="closeBtn-"]').forEach(btn => {
            btn.addEventListener('click', () => {
                btn.closest('[id^="modal-"]').classList.add('hidden');
            });
        });
    </script>

    <?php include 'message.php'; ?>
</body>
</html>