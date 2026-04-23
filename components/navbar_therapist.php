<?php
// if (session_status() == PHP_SESSION_NONE) {
//     session_start();
// }

include '../connection/dbconnection.php';

$username = $_SESSION['username'] ?? '';

if ($username) {
    $sql = "SELECT * FROM user WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $userid = $user['id'];

        $therapistName = $user['first_name'] ?? 'Behavioral Analyst';
        $userPhoto    = $user['photo'] ?? '../images/static-resources/no-profile-icon.jpg';
    }
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="bg-white fixed top-0 left-0 w-full bg-white z-50">
    <div class="container mx-auto px-3 py-3 flex items-center justify-between">
        <!-- Logo -->
        <div class="flex items-center">
            <img src="../images/Jema.png" alt="Logo" class="w-12 h-auto">
            <div class="ml-3">
                <h1 class="text-[24px] font-semibold text-[#1C3E43]">MajeCare</h1>
            </div>
        </div>

        <!-- Navigation Links -->
        <div> 
            <a class="text-[#1C3E43] text-[16px] no-underline transition duration-200 mr-4 
                <?php echo ($currentPage == 'mycenter.php') ? 'font-bold text-[#21C4D7]' : 'hover:text-[#21C4D7] hover:font-bold'; ?>" 
                href="../pages/mycenter.php">
                My Center
            </a>

            <a class="text-[#1C3E43] text-[16px] no-underline transition duration-200 mr-4 
                <?php echo ($currentPage == 'therapist_session.php') ? 'font-bold text-[#21C4D7]' : 'hover:text-[#21C4D7] hover:font-bold'; ?>" 
                href="../pages/therapist_session.php">
                Session
            </a>
            
            <a class="text-[#1C3E43] text-[16px] no-underline transition duration-200 mr-4 
                <?php echo ($currentPage == 'patient_progress.php') ? 'font-bold text-[#21C4D7]' : 'hover:text-[#21C4D7] hover:font-bold'; ?>" 
                href="../pages/patient_progress.php">
                Progress Tracking
            </a>
        </div>
        
        <!-- Profile + Dropdown -->
        <div class="relative inline-block text-center">
            <div class="flex justify-between items-center">
                <!-- Profile picture -->
                <img class="h-[50px] w-[50px] rounded-full border border-black border-opacity-50 mr-[5px]" 
                     src="<?php echo htmlspecialchars($userPhoto); ?>" 
                     alt="Analyst Photo" 
                     id="menu-button" 
                     aria-expanded="false" 
                     aria-haspopup="true">

                <!-- **NEW** : Therapist name next to the icon -->
                <h1 class="text-[14px]"><?php echo htmlspecialchars($therapistName); ?></h1>
            </div>

            <!-- Dropdown menu -->
            <div class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-tl-lg rounded-bl-lg rounded-br-lg bg-white ring-1 shadow-lg ring-black/5 focus:outline-hidden hidden" 
                 id="dropdown-menu" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                <div class="py-1" role="none">
                    <a href="../pages/analyst_help.php" class="block w-full no-underline px-4 py-2 text-left text-sm text-gray-700" role="menuitem">Help & Support</a>
                    <a href="../pages/analyst_settings.php" class="block w-full no-underline px-4 py-2 text-left text-sm text-gray-700" role="menuitem">Settings & Privacy</a>
                    <a href="../controller/logout.php" class="block w-full no-underline px-4 py-2 text-left text-sm text-gray-700 border-t border-gray-500 border-opacity-25" role="menuitem">Sign out</a>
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