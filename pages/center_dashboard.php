<?php
session_start();
include '../connection/dbconnection.php'; // $conn

// Ensure user is logged in
if (!isset($_SESSION['id'])) {
    header("Location: ../pages/login.php");
    exit();
}

$centerId = $_SESSION['id'];

// -------------------------------------
// 1️⃣ Fetch existing prices from appointment_prices table
// -------------------------------------
$appointmentTypes = ['Consultation', 'Session', 'Follow-up', 'Professional'];
$columnMap = [
    "Consultation" => "consultation_price",
    "Session" => "session_price",
    "Follow-up" => "followup_price",
    "Professional" => "professional_price"
];

$prices = [];
$professional_fee = 0.00;

$stmt = $conn->prepare("SELECT * FROM appointment_prices WHERE center_Id = ?");
$stmt->bind_param("i", $centerId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    foreach ($appointmentTypes as $type) {
        if ($type === 'Professional') {
            $professional_fee = $row[$columnMap[$type]] ?? 0.00;
        } else {
            $prices[$type] = ['price' => $row[$columnMap[$type]] ?? '0.00'];
        }
    }
} else {
    foreach ($appointmentTypes as $type) {
        if ($type === 'Professional') {
            $professional_fee = 0.00;
        } else {
            $prices[$type] = ['price' => '0.00'];
        }
    }
}
$stmt->close();

// -------------------------------------
// -------------------------------------
// 2️⃣ Fetch user population stats
// -------------------------------------
$result = mysqli_query($conn, "
    SELECT COUNT(*) as total,
           SUM(CASE WHEN gender = 'Male' THEN 1 ELSE 0 END) as male,
           SUM(CASE WHEN gender = 'Female' THEN 1 ELSE 0 END) as female
    FROM user
    WHERE center_Id = $centerId
");

$userStats = mysqli_fetch_assoc($result);
$totalUsers = $userStats['total'] ?? 0;
$totalMale = $userStats['male'] ?? 0;
$totalFemale = $userStats['female'] ?? 0;


// Fetch booking history 

$result = mysqli_query($conn, "
    SELECT a.*, c.gender
    FROM appointments a
    LEFT JOIN children c ON a.child_id = c.id
    WHERE a.centerId = $centerId
    ORDER BY a.appointment_date DESC
");

$bookingHistory = [];
while ($row = mysqli_fetch_assoc($result)) {
    $bookingHistory[] = $row;
}

// -------------------------------------
// 4️⃣ Dashboard calculations
// -------------------------------------
$successfulAppointments = 0;
$unsuccessfulAppointments = 0;

$dailyCounts = [];

foreach ($bookingHistory as $entry) {
    if ($entry['appointment_status'] === 'Arrived') {
        $successfulAppointments++;
        //$totalEarnings += $entry['amount'];
    } else if($entry['appointment_status'] === 'Not Arrived')  {
        $unsuccessfulAppointments++;
    }

    $date = $entry['appointment_date'];
    if (!isset($dailyCounts[$date])) $dailyCounts[$date] = 0;
    $dailyCounts[$date]++;
}

$totalBookedAppointments = count($bookingHistory);
$numDays = count($dailyCounts);
$averageAppointmentsPerDay = $numDays > 0 ? array_sum($dailyCounts) / $numDays : 0;

$successPercentage = $totalBookedAppointments > 0 ? ($successfulAppointments / $totalBookedAppointments) * 100 : 0;
$unsuccessPercentage = $totalBookedAppointments > 0 ? ($unsuccessfulAppointments / $totalBookedAppointments) * 100 : 0;

// Data for chart
$dates = array_keys($dailyCounts);
sort($dates);
$counts = [];
foreach ($dates as $date) {
    $counts[] = $dailyCounts[$date];
}



// Fetch transaction history

$result = mysqli_query($conn, "
    SELECT p.*, u.first_name, u.last_name
    FROM payment p
    JOIN user u ON p.guardianId = u.id
    WHERE p.centerId = $centerId
    ORDER BY p.payment_date DESC
");


$transactionHistory = [];
while ($row = mysqli_fetch_assoc($result)) {
    $transactionHistory[] = $row;
}

$totalEarnings = 0;


foreach ($transactionHistory as $transaction) {

    $totalEarnings += $transaction['service_price'] + $transaction['professional_fee'];
}


//fetch  analyst
$result = mysqli_query($conn, "SELECT * FROM `user` WHERE center_Id = $centerId AND profile_id = 4");

$totalAnalysts = 0;
$analyst = [];
while ($row = mysqli_fetch_assoc($result)) {
    $analyst[] = $row;
}

foreach ($transactionHistory as $transaction) {

    $totalAnalysts = count($analyst);
}

 // static or replace with query


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <?php include '../components/header.php'; ?>
    <title>Center Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <?php include '../components/navbar_center.php'; ?>

    <main class="max-w-7xl mx-auto px-6 py-10">

        <h2 class="text-3xl font-bold text-gray-800 mb-6">📊 Dashboard Overview</h2>

        <!-- Stat Cards -->
        <div class="grid gap-6 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 mb-10">
            <div class="bg-white shadow-md rounded-lg p-6 text-center hover:shadow-xl transition">
                <i class="fas fa-calendar-alt text-blue-500 text-3xl mb-2"></i>
                <h4 class="text-gray-600 text-sm">Total Booked Appointments</h4>
                <p class="text-3xl font-bold text-blue-600"><?= $totalBookedAppointments ?></p>
            </div>
            <div class="bg-white shadow-md rounded-lg p-6 text-center hover:shadow-xl transition">
                <i class="fas fa-calendar-check text-teal-500 text-3xl mb-2"></i>
                <h4 class="text-gray-600 text-sm">Avg. Appointments per Day</h4>
                <p class="text-3xl font-bold text-teal-600"><?= round($averageAppointmentsPerDay, 1) ?></p>
            </div>
            <div class="bg-white shadow-md rounded-lg p-6 text-center hover:shadow-xl transition">
                <i class="fas fa-check-circle text-green-500 text-3xl mb-2"></i>
                <h4 class="text-gray-600 text-sm">Successful Appointments</h4>
                <p class="text-3xl font-bold text-green-600"><?= $successfulAppointments ?></p>
            </div>
            <div class="bg-white shadow-md rounded-lg p-6 text-center hover:shadow-xl transition">
                <i class="fas fa-times-circle text-red-500 text-3xl mb-2"></i>
                <h4 class="text-gray-600 text-sm">Unsuccessful Appointments</h4>
                <p class="text-3xl font-bold text-red-600"><?= $unsuccessfulAppointments ?></p>
            </div>
            <div class="bg-white shadow-md rounded-lg p-6 text-center hover:shadow-xl transition">
                <i class="fas fa-money-bill-wave text-green-500 text-3xl mb-2"></i>
                <h4 class="text-gray-600 text-sm">Total Payments</h4>
                <p class="text-3xl font-bold text-green-600">₱<?= number_format($totalEarnings, 2) ?></p>
            </div>
            <div class="bg-white shadow-md rounded-lg p-6 text-center hover:shadow-xl transition">
                <i class="fas fa-users-cog text-orange-500 text-3xl mb-2"></i>
                <h4 class="text-gray-600 text-sm">Total Analysts</h4>
                <p class="text-3xl font-bold text-orange-600"><?= $totalAnalysts ?></p>
            </div>
        </div>

       <!-- Performance Ratios and Chart Side by Side -->
<div class="grid gap-6 lg:grid-cols-2 mb-10">

    <!-- Performance Ratios -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-xl font-semibold text-gray-700 mb-4">📏Booking Performance Ratios</h3>

        <?php
        $scales = [
            ['label' => 'Success Rate', 'color' => 'green', 'value' => $successPercentage],
            ['label' => 'Unsuccess Rate', 'color' => 'red', 'value' => $unsuccessPercentage],
        ];

        foreach ($scales as $scale): ?>
            <div class="mb-4">
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-medium text-<?= $scale['color'] ?>-600"><?= $scale['label'] ?></span>
                    <span><?= round($scale['value'], 1) ?>%</span>
                </div>
                <div class="bg-<?= $scale['color'] ?>-100 rounded-full h-4">
                    <div class="bg-<?= $scale['color'] ?>-500 h-4 rounded-full transition-all duration-700"
                        style="width: <?= $scale['value'] ?>%;"></div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- ✅ Population Profile section inside same card -->
        <div class="mt-8">
            <h4 class="text-lg font-semibold text-gray-700 mb-3">👥 Population Profile</h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-center">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <p class="text-gray-600 text-sm">Male</p>
                    <p class="text-3xl font-bold text-blue-600"><?= $totalMale ?></p>
                </div>

                <div class="bg-pink-50 border border-pink-200 rounded-lg p-4">
                    <p class="text-gray-600 text-sm">Female</p>
                    <p class="text-3xl font-bold text-pink-600"><?= $totalFemale ?></p>
                </div>
            </div>
        </div>
    </div>

            
            <!-- Appointments Per Day Chart -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-semibold text-gray-700 mb-4">📅 Appointments Per Day</h3>
                <canvas id="appointmentsChart" width="600" height="400"></canvas>
            </div>
        </div>

           <!-- 💰 Appointment Type Prices -->
<div class="bg-white shadow-md rounded-lg p-6 mb-10">
    <h3 class="text-xl font-semibold text-gray-700 mb-4">💰 Set Appointment Prices</h3>

    <form id="priceForm" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-6">
        <!-- Consultation -->
        <div class="bg-gray-50 border rounded-lg p-4">
            <label class="block text-gray-700 font-semibold mb-2">Consultation</label>
            <div class="flex items-center mb-3">
                <span class="text-gray-500 mr-2">₱</span>
                <input type="number" step="0.01" name="prices[Consultation]"
                       value="<?= htmlspecialchars($prices['Consultation']['price'] ?? '0.00') ?>"
                       class="w-full focus:outline-none border-b p-1"
                       required>
                <span class="ml-2 text-sm text-gray-600">Price</span>
            </div>
        </div>

        <!-- Session -->
        <div class="bg-gray-50 border rounded-lg p-4">
            <label class="block text-gray-700 font-semibold mb-2">Session</label>
            <div class="flex items-center mb-3">
                <span class="text-gray-500 mr-2">₱</span>
                <input type="number" step="0.01" name="prices[Session]"
                       value="<?= htmlspecialchars($prices['Session']['price'] ?? '0.00') ?>"
                       class="w-full focus:outline-none border-b p-1"
                       required>
                <span class="ml-2 text-sm text-gray-600">Price</span>
            </div>
        </div>

        <!-- Follow-Up -->
        <div class="bg-gray-50 border rounded-lg p-4">
            <label class="block text-gray-700 font-semibold mb-2">Follow-Up</label>
            <div class="flex items-center mb-3">
                <span class="text-gray-500 mr-2">₱</span>
                <input type="number" step="0.01" name="prices[Follow-up]"
                       value="<?= htmlspecialchars($prices['Follow-up']['price'] ?? '0.00') ?>"
                       class="w-full focus:outline-none border-b p-1"
                       required>
                <span class="ml-2 text-sm text-gray-600">Price</span>
            </div>
        </div>

        <!-- Professional Fee (beside Follow-Up) -->
        <div class="bg-gray-50 border rounded-lg p-4">
            <label class="block text-gray-700 font-semibold mb-2">Professional Fee</label>
            <div class="flex items-center mb-3">
                <span class="text-gray-500 mr-2">₱</span>
                <input type="number" step="0.01" name="professional_fee"
                       value="<?= htmlspecialchars($professional_fee ?? '0.00') ?>"
                       class="w-full focus:outline-none border-b p-1"
                       required>
                <span class="ml-2 text-sm text-gray-600">Fee</span>
            </div>
        </div>
    </form>

    <div class="mt-6 text-right">
        <button id="savePricesBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow">
            Save Prices
        </button>
    </div>
</div>



        <!-- Booking History -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-700">📜 Booking History</h3>
                <div class="relative w-full max-w-xs">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </span>
                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Search Appointment type, gender, status..."
                        class="pl-10 pr-4 py-2 w-full border rounded-md focus:outline-none focus:ring focus:border-blue-400"
                    >
                </div>
            </div>

                    <div class="overflow-x-auto max-h-72 overflow-y-scroll">
                <table class="w-full table-auto text-left border" id="bookingTable">
                    <thead class="bg-blue-100 text-blue-800 text-sm">
                        <tr>
                            <th class="p-3">Appointment Type</th>
                            <th class="p-3">Patient Name</th>
                            <th class="p-3">Gender</th>
                            <th class="p-3">Appointment Date</th>
                            <th class="p-3">Booking Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookingHistory as $entry): ?>
                            <tr class="border-t text-sm hover:bg-gray-50">
                                <td class="p-3"><?= htmlspecialchars($entry['appointment_type'] ?? '') ?></td>
                                <td class="p-3"><?= htmlspecialchars($entry['patient_name'] ?? '') ?></td>
                                <td class="p-3"><?= htmlspecialchars($entry['gender']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($entry['appointment_date'] ?? '') ?></td>
                                <td class="p-3"><?= htmlspecialchars($entry['appointment_status'] ?? '') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>




                <!-- transaction History -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-semibold text-gray-700">📜 Transaction History</h3>
                <div class="relative w-full max-w-xs">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </span>
                    <input type="text" id="transactionSearch" placeholder="Search payment, guardian..."
                      class="pl-10 pr-4 py-2 w-full border rounded-md focus:outline-none focus:ring focus:border-blue-400"
                    >
                </div>
            </div>

                        <div class="overflow-x-auto max-h-72 overflow-y-scroll">
                <table class="w-full table-auto text-left border" id="transactionTable">
                    <thead class="bg-blue-100 text-blue-800 text-sm">
                        <tr>
                            <th class="p-3">Guardian Name</th>
                            <th class="p-3">Payment</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transactionHistory as $transaction): ?>
                            <tr class="border-t text-sm hover:bg-gray-50">
                                <td class="p-3"><?= htmlspecialchars($transaction['first_name'] . ' ' . $transaction['last_name']) ?></td>
                                <td class="p-3">₱<?= number_format(($transaction['service_price'] ?? 0) + ($transaction['professional_fee'] ?? 0), 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

    </main>

    <!-- JS Search Filter -->
   <script>
    // ------------ Booking History Search ------------
    const searchInput = document.getElementById('searchInput');
    const bookingRows = document.querySelectorAll('#bookingTable tbody tr');

    searchInput.addEventListener('input', function () {
        const query = this.value.toLowerCase();

        bookingRows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(query) ? '' : 'none';
        });
    });


    // ------------ Transaction History Search ------------
    const transactionSearch = document.getElementById('transactionSearch');
    const transactionRows = document.querySelectorAll('#transactionTable tbody tr');

    transactionSearch.addEventListener('input', function () {
        const query = this.value.toLowerCase();
        transactionRows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
        });
    });
</script>


    <!-- Chart.js Script -->
    <script>
        const ctx = document.getElementById('appointmentsChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($dates) ?>,
                datasets: [{
                    label: 'Appointments per Day',
                    data: <?= json_encode($counts) ?>,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: false,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Number of Appointments'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    title: {
                        display: true,
                        text: 'Daily Appointment Counts'
                    }
                },
                layout: {
                    padding: 20
                }
            }
        });
    </script>

    
    <!-- 💾 Save Prices and Professional Fee -->
<script>
$(document).ready(function() {
    $('#savePricesBtn').on('click', function(e) {
        e.preventDefault();

        // Show confirmation first
        Swal.fire({
            title: "Are you sure?",
            text: "Are you sure you want to save these changes?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, Save",
            cancelButtonText: "Cancel",
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33"
        }).then((result) => {

            if (result.isConfirmed) {

                // Collect all price inputs (Consultation, Session, Follow-up)
                const prices = {};
                $('#priceForm input[name^="prices"]').each(function() {
                    const key = $(this).attr('name').match(/prices\[(.*?)\]/)[1];
                    prices[key] = parseFloat($(this).val()) || 0.00;
                });

                // Get professional fee input
                const professional_fee = parseFloat($('input[name="professional_fee"]').val()) || 0.00;
                prices['Professional'] = professional_fee;

                // Send via AJAX only if confirmed
                $.ajax({
                    url: '../controller/update_prices.php',
                    type: 'POST',
                    data: { prices: prices },
                    success: function(response) {
                        try {
                            if (typeof response === 'string') response = JSON.parse(response);

                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Changes saved successfully!',
                                    text: response.message,
                                    confirmButtonColor: '#3085d6'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: response.message || 'Failed to update prices.',
                                    confirmButtonColor: '#d33'
                                });
                            }
                        } catch (err) {
                            console.error('Invalid JSON:', response);
                            Swal.fire('Error', 'Unexpected response from server.', 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Connection failed. Please try again.', 'error');
                    }
                });

            } else {
                // Cancel pressed — do nothing
                Swal.close();
            }
        });
    });
});
</script>
 <?php
  include 'message.php';
  include '../components/footer.php';
  ?>
</body>
</html>