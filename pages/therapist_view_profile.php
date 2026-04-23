<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Profile</title>
    <?php include '../components/header.php'; ?>
</head>
<body>
    <?php include '../components/navbar_therapist.php'; ?>
    <div class="max-w-6xl mx-auto bg-white p-5 rounded-lg shadow-md mt-24 mb-4">
        <!-- Title -->
        <h1 class="text-3xl font-bold text-center mb-3">Therapist Profile</h1>


        <!-- Tab Content -->
        <div id="tabContent1" class="tab-content">
            <?php include 'therapist_profile_details.php'; ?>
        </div>
        <!-- <div id="tabContent2" class="tab-content hidden"    >
        </div> -->
    </div>
    </div>

<?php include '../components/footer.php'; ?>

    <input type="file" id="file-upload" class="hidden" />
    <button class="hidden" onclick="uploadPhoto ()">Upload</button>
    <div style="margin-top: 10px;">
    <img id="uploaded-photo" style="display:none; max-width: 300px;"  />
   
    <script>
        // Script for Selection of tabs

        // Get the tab buttons and content divs
        const tab1 = document.getElementById('tab1');
        const tab2 = document.getElementById('tab2');
        const tabContent1 = document.getElementById('tabContent1');
        const tabContent2 = document.getElementById('tabContent2');

        // Add click event listeners for the tabs
        tab1.addEventListener('click', () => {
            // Show tabContent1 and hide tabContent2
            tabContent1.classList.remove('hidden');
            tabContent2.classList.add('hidden');
            
            // Add active styling for tab1 and remove from tab2
            tab1.classList.add('text-[#44525D]', 'border-b-2', 'border-[#44525D]');
            tab1.classList.remove('text-gray-600', 'border-b-0');
            tab2.classList.add('text-gray-600', 'border-b-0');
            tab2.classList.remove('text-[#44525D]', 'border-b-2', 'border-[#44525D]');
        });

        tab2.addEventListener('click', () => {
            // Show tabContent2 and hide tabContent1
            tabContent2.classList.remove('hidden');
            tabContent1.classList.add('hidden');
            
            // Add active styling for tab2 and remove from tab1
            tab2.classList.add('text-[#44525D]', 'border-b-2', 'border-[#44525D]');
            tab2.classList.remove('text-gray-600', 'border-b-0');
            tab1.classList.add('text-gray-600', 'border-b-0');
            tab1.classList.remove('text-[#44525D]', 'border-b-2', 'border-[#44525D]');
        });

        // Optionally, set the first tab as active by default
        tab1.click();
    </script>

</body>
</html>
