<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../connection/dbconnection.php';

// Get profile_id from session
$profileId = $_SESSION['profile_id'] ?? null;
$profileName = 'USER';

if ($profileId) {
    $profileStmt = $conn->prepare("SELECT Name FROM profile WHERE Id = ?");
    $profileStmt->bind_param("i", $profileId);
    $profileStmt->execute();
    $profileStmt->bind_result($profile);
    if ($profileStmt->fetch()) {
        $profileName = $profile;
    }
    $profileStmt->close();
}
?>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="bg-[#44525D] min-h-screen w-[300px] flex flex-col justify-between py-6  text-white">
      <!-- Top Logo -->
      <div>
        <div class="flex items-center justify-center mb-6">
        <img src="../images/Jema.png" alt="Logo"class="w-[50px] h-[40px]">
          <span class="text-lg font-semibold">Majecare</span>
        </div>

         <!-- Profile -->
    <div class="flex flex-col items-center text-center mb-6">
      <img src="../images/static-resources/admin-photo-icon.png" alt="Admin User" class="w-20 h-20 rounded-full border-4 border-white mb-3 bg-white">
      <p class="text-sm font-bold">Hello!</p>
      <span class="text-xs text-gray-200"><?= htmlspecialchars($profileName) ?></span>
    </div>
    
        <!-- Nav Items -->
        <ul class="space-y-3">
        <li class="px-5 py-2 rounded <?= ($activePage === 'admin_dashboard') ? 'bg-gray-400 bg-opacity-30' : 'hover:bg-gray-400 hover:bg-opacity-30' ?>">
          <a href="../pages/admin_dashboard.php" class="flex items-center gap-2">
          <i class="bi bi-speedometer2"></i> Dashboard
          </a>
        </li>

        <?php if ($profileId != 5): ?>
        <li class="px-5 py-2 rounded <?= ($activePage === 'admin_guardians') ? 'bg-gray-400 bg-opacity-30' : 'hover:bg-gray-400 hover:bg-opacity-30' ?>">
          <a href="../pages/admin_guardians.php" class="flex items-center gap-2">
          <i class="bi bi-people"></i> Guardians
          </a>
        </li>
        <?php endif; ?>
        
                <li class="px-5 py-2 rounded <?= ($activePage === 'admin_centers') ? 'bg-gray-400 bg-opacity-30' : 'hover:bg-gray-400 hover:bg-opacity-30' ?>">
          <a href="../pages/admin_centers.php" class="flex items-center gap-2">
            <i class="bi bi-hospital"></i> Centers
          </a>
        </li>

        <li class="px-5 py-2 rounded <?= ($activePage === 'admin_subscription') ? 'bg-gray-400 bg-opacity-30' : 'hover:bg-gray-400 hover:bg-opacity-30' ?>">
          <a href="../pages/admin_subscription.php" class="flex items-center gap-2">
            <i class="bi bi-credit-card"></i> Subscription
          </a>
        </li>

        </ul>
      </div>

      <!-- Bottom Sign Out -->
      <div class="px-5 py-2 hover:bg-gray-400 hover:bg-opacity-30 rounded cursor-pointer">
      <a href="../controller/logout.php" class="flex items-center gap-2">
        <i class="bi bi-power"></i> Sign Out
      </a>
      </div>
    </div>
