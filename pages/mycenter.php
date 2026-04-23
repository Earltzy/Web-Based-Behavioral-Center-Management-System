<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../pages/login.php");
    exit();
}

include '../connection/dbconnection.php';

// Get current logged-in user
$username = $_SESSION['username'];

// Fetch user info (Analyst)
$userQuery = "
    SELECT 
        u.id, 
        u.first_name, 
        u.last_name, 
        u.center_Id, 
        c.center_name, 
        c.contact_number, 
        c.facebook_page, 
        c.description, 
        c.logo,
        a.street, 
        a.city, 
        a.state, 
        a.postal_code
    FROM user u
    INNER JOIN center c ON u.center_Id = c.id
    INNER JOIN address a ON c.address_id = a.id
    WHERE u.username = ? AND u.profile_id = 4
";
$stmt = $conn->prepare($userQuery);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$userData = $result->fetch_assoc();

if (!$userData) {
    die("No center data found for this user.");
}

// Count patients assigned to this analyst
$countQuery = "SELECT COUNT(*) AS total_patients FROM appointments WHERE assignedTo = ?";
$stmt2 = $conn->prepare($countQuery);
$stmt2->bind_param("i", $userData['id']);
$stmt2->execute();
$countResult = $stmt2->get_result()->fetch_assoc();
$totalPatients = $countResult['total_patients'] ?? 0;

// Fetch other analysts from the same center
$analystQuery = "
    SELECT CONCAT(first_name, ' ', last_name) AS full_name 
    FROM user 
    WHERE center_Id = ? AND profile_id = 4 AND username != ?
";
$stmt3 = $conn->prepare($analystQuery);
$stmt3->bind_param("is", $userData['center_Id'], $username);
$stmt3->execute();
$analystResult = $stmt3->get_result();
$otherAnalysts = $analystResult->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Center</title>
    <?php include '../components/header.php'; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        main {
            flex: 1;
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <!-- Navbar -->
    <?php include '../components/navbar_therapist.php'; ?>

    <!-- Main Content -->
    <main class="flex-grow max-w-6xl mx-auto py-24 px-6">
        <!-- Center Header -->
        <div class="flex items-center gap-4 mb-10">
            <img src="<?= !empty($userData['logo']) ? '../Uploads/' . htmlspecialchars($userData['logo']) : 'https://via.placeholder.com/80'; ?>" 
                 alt="Center Logo" 
                 class="w-20 h-20 rounded-full shadow">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    <?= htmlspecialchars($userData['center_name']); ?>
                </h2>
                <p class="text-gray-500">
                    Welcome, <?= htmlspecialchars($userData['first_name'] . ' ' . $userData['last_name']); ?>
                </p>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="grid md:grid-cols-3 gap-6">
            <!-- Contact Info -->
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center justify-center text-center">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Contact Information</h3>
                <p class="text-sm text-gray-600"><span class="font-medium">Address:</span> 
                    <?= htmlspecialchars($userData['street'] . ', ' . $userData['city'] . ', ' . $userData['state'] . ' ' . $userData['postal_code']); ?>
                </p>
                <p class="text-sm text-gray-600"><span class="font-medium">Phone:</span> <?= htmlspecialchars($userData['contact_number']); ?></p>
            </div>

            <!-- Patients -->
            <div class="bg-white rounded-2xl shadow p-6 flex flex-col items-center justify-center text-center">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">My Patients</h3>
                <p class="text-4xl font-bold text-[#21C4D7]"><?= $totalPatients; ?></p>
                <p class="text-gray-500 text-sm">Currently Assigned</p>
                <a href="therapist_session.php" 
                   class="mt-4 inline-block bg-[#21C4D7] text-white px-4 py-2 rounded-lg hover:bg-[#1CA5B6] transition">View Sessions</a>
            </div>

            <!-- Calendar -->
            <div class="bg-white rounded-2xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-700 mb-3">Calendar</h3>
                <div class="text-sm text-gray-600">
                    <div class="flex justify-between items-center mb-2 space-x-2">
                        <select id="monthSelect" class="border rounded px-2 py-1 text-gray-600">
                            <option value="0">January</option>
                            <option value="1">February</option>
                            <option value="2">March</option>
                            <option value="3">April</option>
                            <option value="4">May</option>
                            <option value="5">June</option>
                            <option value="6">July</option>
                            <option value="7">August</option>
                            <option value="8">September</option>
                            <option value="9">October</option>
                            <option value="10">November</option>
                            <option value="11">December</option>
                        </select>
                        <select id="yearSelect" class="border rounded px-2 py-1 text-gray-600">
                            <!-- Years will be populated dynamically -->
                        </select>
                        <div class="flex space-x-2">
                            <button id="prevMonth" class="text-gray-500 hover:text-gray-700">&larr; Prev</button>
                            <button id="nextMonth" class="text-gray-500 hover:text-gray-700">Next &rarr;</button>
                        </div>
                    </div>
                    <div class="grid grid-cols-7 gap-1 text-center">
                        <div class="font-semibold">Sun</div>
                        <div class="font-semibold">Mon</div>
                        <div class="font-semibold">Tue</div>
                        <div class="font-semibold">Wed</div>
                        <div class="font-semibold">Thu</div>
                        <div class="font-semibold">Fri</div>
                        <div class="font-semibold">Sat</div>
                    </div>
                    <div id="calendarDays" class="grid grid-cols-7 gap-1 text-center" style="min-height: 180px;"></div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer (Fixed at Bottom) -->
    <?php include '../components/footer.php'; ?>

    <!-- JavaScript for Calendar -->
    <script>
        const monthSelect = document.getElementById('monthSelect');
        const yearSelect = document.getElementById('yearSelect');
        const calendarDays = document.getElementById('calendarDays');
        const prevMonth = document.getElementById('prevMonth');
        const nextMonth = document.getElementById('nextMonth');
        let currentDate = new Date();

        // Populate year dropdown (current year ± 10 years)
        function populateYears() {
            const currentYear = new Date().getFullYear();
            for (let i = currentYear - 10; i <= currentYear + 10; i++) {
                const option = document.createElement('option');
                option.value = i;
                option.textContent = i;
                yearSelect.appendChild(option);
            }
        }

        function renderCalendar() {
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const firstDay = new Date(year, month, 1).getDay();
            const lastDate = new Date(year, month + 1, 0).getDate();
            
            monthSelect.value = month;
            yearSelect.value = year;
            calendarDays.innerHTML = '';

            // Empty cells before first day
            for (let i = 0; i < firstDay; i++) {
                calendarDays.innerHTML += '<div></div>';
            }

            // Days of the month
            for (let day = 1; day <= lastDate; day++) {
                const today = new Date();
                const isToday = day === today.getDate() && month === today.getMonth() && year === today.getFullYear();
                const todayClass = isToday ? 'bg-blue-100 text-blue-700 font-bold' : '';
                calendarDays.innerHTML += `<div class="${todayClass} p-1 rounded-full hover:bg-gray-100 cursor-pointer">${day}</div>`;
            }

            // Fill remaining cells
            const totalCells = Math.ceil((firstDay + lastDate) / 7) * 7;
            const remainingCells = totalCells - (firstDay + lastDate);
            for (let i = 0; i < remainingCells; i++) {
                calendarDays.innerHTML += '<div></div>';
            }
        }

        // Event Listeners
        monthSelect.addEventListener('change', () => {
            currentDate.setMonth(parseInt(monthSelect.value));
            renderCalendar();
        });

        yearSelect.addEventListener('change', () => {
            currentDate.setFullYear(parseInt(yearSelect.value));
            renderCalendar();
        });

        prevMonth.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar();
        });

        nextMonth.addEventListener('click', () => {
            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar();
        });

        // Initialize
        populateYears();
        renderCalendar();
    </script>

    <?php include 'message.php'; ?>
</body>
</html>