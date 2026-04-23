<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div class="bg-bg   w-full bg-white  z-30">
    <div class="container mx-auto px-3 py-3 flex items-center justify-between">
        <div class="flex items-center">
            <img src="../images/Jema.png" alt="Logo" class="w-12 h-auto">
            <div class="ml-3">
                <h1 class="text-[24px] font-semibold text-[#1C3E43]">MajeCare</h1>
            </div>
        </div>
        <div > 
                <a class="text-[#1C3E43] text-[16px] no-underline hover:text-[#21C4D7] transition duration-200 mr-4 <?php echo ($currentPage == 'landing_home.php') ? 'font-bold' : ''; ?>" style="<?php echo ($currentPage == 'landing_home.php') ? 'color:#21C4D7;' : ''; ?>" href="../pages/landing_home.php">Home</a>
                
                <a class="text-[#1C3E43] text-[16px] no-underline hover:text-[#21C4D7] transition duration-200 mr-4 <?php echo ($currentPage == 'center.php') ? 'font-bold' : ''; ?>" style="<?php echo ($currentPage == 'center.php') ? 'color:#21C4D7;' : ''; ?>" href="../pages/center.php">Center</a>
                
                <a class="text-[#1C3E43] text-[16px] no-underline hover:text-[#21C4D7] transition duration-200 mr-4 <?php echo ($currentPage == 'about.php') ? 'font-bold' : ''; ?>" style="<?php echo ($currentPage == 'about.php') ? 'color:#21C4D7;' : ''; ?>" href="../pages/about.php">About</a>
        </div>
        <div>
            
            <a class="text-[#1C3E43] text-[16px] no-underline hover:text-[#21C4D7] transition duration-200 mr-2 <?php echo ($currentPage == 'login.php') ? 'font-bold' : ''; ?>" style="<?php echo ($currentPage == 'login.php') ? 'color:#21C4D7;' : ''; ?>" href="../pages/login.php">Login</a>
     
            <div class="relative inline-block text-center">
                <div>
                    <button type="button" class="text-white text-[15px] no-underline hover:bg-[#556673] transition duration-200 bold bg-[#44525D] px-2 py-1" style="font-weight:bold;" id="menu-button" aria-expanded="false" aria-haspopup="true">
                        Join Now
                    </button>
                </div>

            <!-- Dropdown menu -->
                <div class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-tl-lg rounded-bl-lg rounded-br-lg bg-white ring-1 shadow-lg ring-black/5 focus:outline-hidden hidden" id="dropdown-menu" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
                    <div class="py-1" role="none">
                    <a href="../pages/initial_registration.php?type=guardian" class="block w-full px-4 py-2 text-left text-sm text-gray-700" role="menuitem" tabindex="-1" id="menu-item-0">Join as Guardian</a>
                    <a href="../pages/initial_registration.php?type=center" class="block w-full px-4 py-2 text-left text-sm text-gray-700" role="menuitem" tabindex="-1" id="menu-item-1">Join as Behavioral Center</a>
                   
                    </div>
                </div>
            </div>
   
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const menuButton = document.getElementById('menu-button');
    const dropdownMenu = document.getElementById('dropdown-menu');

    menuButton.addEventListener('click', function (e) {
        e.stopPropagation();
        dropdownMenu.classList.toggle('hidden');
    });

    // Optional: Close dropdown when clicking outside
    document.addEventListener('click', function (e) {
        if (!dropdownMenu.classList.contains('hidden')) {
            dropdownMenu.classList.add('hidden');
        }
    });

    // Prevent closing when clicking inside the dropdown
    dropdownMenu.addEventListener('click', function (e) {
        e.stopPropagation();
    });
});
</script>
