<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../connection/dbconnection.php';


$username = $_SESSION['username'] ?? '';
$profileId =  $_SESSION['profile_id'];
$userid = $_SESSION['id'];

// Get current page
$currentPage = basename($_SERVER['PHP_SELF']);

if ($username) {
    // Use prepared statement to avoid SQL injection
    
    $sql = "SELECT * FROM user WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $userid = $user['id'];

        $guardianName = $user['first_name'] ?? 'Guardian';
        $userPhoto = $user['photo'] ?? '../images/static-resources/no-profile-icon.jpg';
    }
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
            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'index.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?>" href="../pages/index.php">Home</a>
            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'center.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?>" href="../pages/center.php">Find a Center</a>
            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'guardian_appointment.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?>" href="../pages/guardian_appointment.php">Appointments</a>
            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'guardian_progress_tracking.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?>" href="../pages/guardian_progress_tracking.php">Progress Tracking</a>
            <a class="text-[16px] mr-4 transition duration-200 no-underline <?= $currentPage == 'guardian_transaction.php' ? 'text-[#21C4D7] font-semibold' : 'text-[#1C3E43] hover:text-[#21C4D7]' ?>" href="../pages/guardian_transaction.php">Transactions</a>
        </div>

        <div class="relative inline-block text-center">
            <div class="flex justify-between items-center">
                <img class="h-[50px] w-[50px] rounded-full border border-black border-opacity-50 mr-[5px]"
                     src="<?php echo htmlspecialchars($userPhoto); ?>"
                     alt="Guardian Photo"
                     id="menu-button"
                     aria-expanded="false"
                     aria-haspopup="true">
                <h1 class="text-[14px]"><?php echo htmlspecialchars($guardianName); ?></h1>
            </div>

            <!-- Dropdown menu -->
            <div class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-tl-lg rounded-bl-lg rounded-br-lg bg-white ring-1 shadow-lg ring-black/5 focus:outline-hidden hidden" id="dropdown-menu" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                <div class="py-1" role="none">
                    <a href="../pages/help.php" class="block w-full px-4 py-2 text-left text-sm text-gray-700" role="menuitem">Help & Support</a>
                    <a href="../pages/guardian_settings.php" class="block w-full px-4 py-2 text-left text-sm text-gray-700" role="menuitem">Setting & Privacy</a>
                    <a href="../controller/logout.php" class="block w-full px-4 py-2 text-left text-sm text-gray-700 border-t border-gray-500 border-opacity-25" role="menuitem">Sign out</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
  const menuButton = document.getElementById('menu-button');
  const dropdownMenu = document.getElementById('dropdown-menu');

  menuButton.addEventListener('click', () => {
    const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
    dropdownMenu.classList.toggle('hidden', isExpanded);
    menuButton.setAttribute('aria-expanded', !isExpanded);
  });

  document.addEventListener('click', (event) => {
    if (!menuButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
      dropdownMenu.classList.add('hidden');
      menuButton.setAttribute('aria-expanded', 'false');
    }
  });
</script>



