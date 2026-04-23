<?php
include '../connection/dbconnection.php';

$username = $_SESSION['username'];
$profileId = $_SESSION['profile_id'];
$userid = $_SESSION['id'];

// Get current page
$currentPage = basename($_SERVER['PHP_SELF']);

// Query to get the user based on the session username
$sql = "SELECT * FROM user WHERE username = '$username'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $centerId = $user['center_Id'];

    // Query to get the center details based on centerId
    $center_sql = "SELECT * FROM center WHERE Id = '$centerId'";
    $center_result = mysqli_query($conn, $center_sql);

    if (mysqli_num_rows($center_result) > 0) {
        $center = mysqli_fetch_assoc($center_result);

        // Get center details, including the document_status
        $centerName = isset($center['center_name']) ? $center['center_name'] : 'No Center Name';
        $centerLogo = isset($center['logo']) ? $center['logo'] : 'default-logo.png';
        $documentStatus = isset($center['document_status']) ? $center['document_status'] : 'pending';

        // ✅ Disable all nav links if rejected
        $disableLinks = ($documentStatus === 'rejected');

    } else {
        echo "Center not found!";
        exit;
    }
} else {
    echo "User not found!";
    exit;
}
?>

<div class="bg-white">
    <div class="container mx-auto px-3 py-3 flex items-center justify-between">
        <div class="flex items-center">
            <img src="../images/Jema.png" alt="Logo" class="w-12 h-auto">
            <div class="ml-3">
                <h1 class="text-[24px] font-semibold text-[#1C3E43]">MajeCare</h1>
            </div>
        </div>
        <div>
            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'index.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?> <?= $disableLinks ? 'pointer-events-none opacity-40' : '' ?>" 
               href="<?= $disableLinks ? '#' : '../pages/index.php' ?>">Home</a>

            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'center_dashboard.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?> <?= $disableLinks ? 'pointer-events-none opacity-40' : '' ?>" 
               href="<?= $disableLinks ? '#' : '../pages/center_dashboard.php' ?>">Dashboard</a>

            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'center_appointment.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?> <?= $disableLinks ? 'pointer-events-none opacity-40' : '' ?>" 
               href="<?= $disableLinks ? '#' : '../pages/center_appointment.php' ?>">Appointments</a>

            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'center_employees.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?> <?= $disableLinks ? 'pointer-events-none opacity-40' : '' ?>" 
               href="<?= $disableLinks ? '#' : '../pages/center_employees.php' ?>">Analysts</a>

            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'center_progress_tracking.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?> <?= $disableLinks ? 'pointer-events-none opacity-40' : '' ?>" 
               href="<?= $disableLinks ? '#' : '../pages/center_progress_tracking.php' ?>">Progress Tracking</a>
        </div>
        <div>
            <div class="relative inline-block text-center">
                <div class="flex justify-between items-center">
                    <img class="h-[50px] w-[50px] rounded-full border border-black border-opacity-50 mr-[5px]" src="<?php echo $centerLogo; ?>" alt="image" id="menu-button" aria-expanded="false" aria-haspopup="true">
                    <h1 class="text-[14px] font-bold"><?php echo $centerName; ?></h1>
                </div>

                <!-- Dropdown menu -->
                <div class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-tl-lg rounded-bl-lg rounded-br-lg bg-white ring-1 shadow-lg ring-black/5 focus:outline-hidden hidden" id="dropdown-menu" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                    <div class="py-1" role="none">
                        <a href="center_help.php" class="block w-full px-4 py-2 text-left no-underline text-sm text-gray-700" role="menuitem" tabindex="-1">Help & Support</a>
                        <a href="../pages/center_settings.php" class="block w-full px-4 py-2 text-left no-underline text-sm text-gray-700" role="menuitem" tabindex="-1">Setting & Privacy</a>
                        <a href="../controller/logout.php" class="block w-full px-4 py-2 text-left no-underline text-sm text-gray-700 border-t border-gray-500 border-opacity-25" role="menuitem" tabindex="-1">Sign out</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// STATUS BANNERS
if ($documentStatus == 'accepted') {
    // no banner
} elseif ($documentStatus == 'pending') {
    include '../components/verification_banner.php';
} elseif ($documentStatus == 'rejected') {
    include '../components/rejected_banner.php';
}

// ============================
// BOOKING LIMIT CHECK FOR CENTER
// ============================

// DEFAULT LIMIT (FREE PLAN)
$centerBookingLimit = 5;

// Fetch subscription
$subStmt = $conn->prepare("
    SELECT plan, isPaid
    FROM subscriptions
    WHERE user_id = ?
    AND end_date >= CURDATE()
    LIMIT 1
");
$subStmt->bind_param("i", $userid);
$subStmt->execute();
$subResult = $subStmt->get_result();

if ($subResult && $subResult->num_rows > 0) {
    $sub = $subResult->fetch_assoc();

    if ((int)$sub['isPaid'] === 1) {
        $plan = strtolower(trim($sub['plan'] ?? ''));

        if ($plan === 'monthly' || $plan === 'month') {
            $centerBookingLimit = 10;
        } elseif (in_array($plan, ['annual', 'annually', 'year', 'yearly'])) {
            $centerBookingLimit = PHP_INT_MAX;
        }
    }
}

// Count bookings created today
$countCenterStmt = $conn->prepare("
    SELECT COUNT(*) AS total_bookings
    FROM appointments
    WHERE centerId = ?
      AND DATE(created_at) = CURDATE()
      AND LOWER(appointment_status) IN ('pending','confirmed','paid','booked')
");
$countCenterStmt->bind_param("i", $centerId);
$countCenterStmt->execute();
$countResult = $countCenterStmt->get_result();
$row = $countResult->fetch_assoc();
$todayBookingsCenter = (int)($row['total_bookings'] ?? 0);
$countCenterStmt->close();

// If limit reached, show banner
if ($centerBookingLimit !== PHP_INT_MAX && $todayBookingsCenter >= $centerBookingLimit) {
    include '../components/subscription_limit_banner.php';
}
?>

<?php include '../pages/subscription.php'; ?>

<script>
const menuButton = document.getElementById('menu-button');
const dropdownMenu = document.getElementById('dropdown-menu');

menuButton.addEventListener('click', (e) => {
  e.stopPropagation();
  const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
  dropdownMenu.classList.toggle('hidden', isExpanded);
  menuButton.setAttribute('aria-expanded', !isExpanded);
});

dropdownMenu.addEventListener('click', (e) => {
  e.stopPropagation();
});

document.addEventListener('click', () => {
  dropdownMenu.classList.add('hidden');
  menuButton.setAttribute('aria-expanded', 'false');
});
</script>
