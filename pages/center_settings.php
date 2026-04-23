<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

include '../components/header.php';
include '../connection/dbconnection.php';

$username = $_SESSION['username'];
$sql = "SELECT * FROM user WHERE username = '$username'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
} else {
    header('Location: login.php');
    exit();
}

// Fetch center data using center_Id from user
$centerId = $user['center_Id'];
$sql = "SELECT * FROM center WHERE Id = '$centerId'";
$centerResult = mysqli_query($conn, $sql);
if (mysqli_num_rows($centerResult) > 0) {
    $center = mysqli_fetch_assoc($centerResult);
    $centerName = $center['center_name'];
    $centerLogo = $center['logo'] ? '../images/center-logo/' . $center['logo'] : '../images/default-logo.png';
} else {
    $center = [];
    $centerName = 'Unknown Center';
    $centerLogo = '../images/default-logo.png';
}

$error = '';
$success = '';

if (isset($_GET['error'])) {
    $errorCode = $_GET['error'];
    $error = match ($errorCode) {
        'missing_fields' => 'Please fill in all fields.',
        'password_mismatch' => 'New passwords do not match.',
        'incorrect_old_password' => 'The old password is incorrect.',
        'update_failed' => 'Failed to update the password. Please try again.',
        'user_not_found' => 'User not found.',
        default => 'An unknown error occurred.',
    };
} elseif (isset($_GET['success'])) {
    if ($_GET['success'] === 'password') {
        $success = "Your password has been successfully updated.";
    } elseif ($_GET['success'] === 'profile') {
        $success = "Your profile has been successfully updated.";
    } elseif ($_GET['success'] === 'photo') {
        $success = "Your photo has been successfully uploaded.";
    } elseif ($_GET['success'] === 'hours') {
        $success = "Operating hours have been successfully updated.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Settings and Privacy</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }

        .btn-custom {
            background-color: #44525D !important;
            color: white !important;
            border: none;
        }

        .btn-custom:hover {
            background-color: #21C4D7 !important;
            color: white !important;
        }

        .nav-tabs .nav-link {
            background-color: #44525D;
            color: white;
            border: none;
            margin-right: 4px;
            border-radius: 4px 4px 0 0;
        }

        .nav-tabs .nav-link:hover {
            background-color: #21C4D7;
            color: white;
        }

        .nav-tabs .nav-link.active {
            background-color: #21C4D7 !important;
            color: white !important;
        }

        .tab-content {
            background-color: #f8f9fa;
            border-radius: 0 0 6px 6px;
        }

        @media (max-width: 768px) {
            .form-control,
            .form-check-label {
                width: 100%;
            }
        }

        .password-container {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6B7280;
        }

        .password-requirements {
            font-size: 0.8rem;
            color: #6B7280;
            margin-top: 0.5rem;
        }

        .requirement {
            display: flex;
            align-items: center;
            margin-bottom: 0.25rem;
        }

        .requirement i {
            margin-right: 0.5rem;
            font-size: 0.75rem;
        }

        .valid {
            color: #10B981;
        }

        .invalid {
            color: #6B7280;
        }

        .switch {
            position: relative;
            display: inline-block;
            width: 34px;
            height: 20px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 20px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 2px;
            bottom: 2px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .slider {
            background-color: #44525D;
        }

        input:checked + .slider:before {
            transform: translateX(14px);
        }
    </style>
</head>
<body>

<?php include '../components/navbar_center.php'; ?>

<main class="container my-5">
    <ul class="flex justify-center mb-6 space-x-4" id="settingsTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button
                class="nav-link active font-bold text-lg drop-shadow-lg px-4 py-2 rounded-t bg-[#44525D] text-white hover:bg-[#21C4D7]"
                id="profile-tab"
                data-bs-toggle="tab"
                data-bs-target="#profile"
                type="button"
                role="tab">
                View Profile
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button
                class="nav-link font-bold text-lg drop-shadow-lg px-4 py-2 rounded-t bg-[#44525D] text-white hover:bg-[#21C4D7]"
                id="password-tab"
                data-bs-toggle="tab"
                data-bs-target="#password"
                type="button"
                role="tab">
                Change Password
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button
                class="nav-link font-bold text-lg drop-shadow-lg px-4 py-2 rounded-t bg-[#44525D] text-white hover:bg-[#21C4D7]"
                id="operating-hours-tab"
                data-bs-toggle="tab"
                data-bs-target="#operating-hours"
                type="button"
                role="tab">
                Operating Hours
            </button>
        </li>
    </ul>

    <div class="tab-content p-4 border border-top-0" id="settingsTabsContent">
        <div class="tab-pane fade show active" id="profile" role="tabpanel">
            <div class="max-w-6xl mx-auto bg-white p-5 rounded-lg shadow-md mt-4 mb-4">
                <h1 class="text-3xl font-bold text-center mb-3">My Profile</h1>

                <?php 
                    $centerEmail = $user['email'];
                    $centerAddressId = $center['address_id'] ?? $user['address_id'];
                    $address_sql = "SELECT * FROM address WHERE Id = '$centerAddressId'";
                    $address_result = mysqli_query($conn, $address_sql);
                    $address = mysqli_fetch_assoc($address_result) ?? [];
                    $centerStreet = $address['street'] ?? '';
                    $centerState = $address['state'] ?? '';
                    $centerCity = $address['city'] ?? '';
                    $centerPostalCode = $address['postal_code'] ?? '';
                    $centerDescription = $center['description'] ?? '';
                    $center_contact_number = $center['contact_number'] ?? $user['mobile_number'];
                ?>

                <!-- Content -->
                <div class="flex flex-col md:flex-row">
                    <!-- Left Section: Profile Image -->
                    <div class="w-full md:w-1/3 flex justify-center items-center">
                        <div class="flex flex-col items-center">
                            <div class="p-[5px]">
                                <img class="h-[200px] w-[200px] rounded-full border border-black border-opacity-50 object-cover"  
                                    src="<?php echo htmlspecialchars($centerLogo); ?>" 
                                    alt="Center Logo" 
                                    id="menu-button"
                                    aria-expanded="false" 
                                    aria-haspopup="true">
                            </div>
                            <div class="p-[5px] h-[30px] w-[160px] border border-gray-500 border-opacity-25 rounded-3 flex justify-center items-center">
                                <button onclick="document.getElementById('file-upload').click();" class="text-sm text-gray-700 hover:underline">
                                    Upload Photo
                                </button>
                                <input type="file" id="file-upload" class="hidden" onchange="uploadPhoto()"/>
                            </div>
                        </div>
                    </div>  

                    <!-- Right Section: Center Information -->
                    <div class="w-full md:w-2/3 text-left p-4 text-black">
                        <!-- Edit Button -->
                        <div class="flex justify-end mb-6 -mt-6">
                            <button onclick="document.getElementById('editModal').classList.remove('hidden')" 
                                    class="bg-[#44525D] hover:bg-[#556673] text-white px-4 py-1 rounded-full font-medium">
                                Edit Center
                            </button>
                        </div>

                        <!-- Center Info -->
                        <div class="mb-6">
                            <!-- Center Name -->
                            <div class="mb-3 pl-6 flex items-center">
                                <label class="text-sm text-gray-600 block w-1/2 pr-3">Center Name</label>
                                <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                                    <?php echo htmlspecialchars($centerName); ?>
                                </div>
                            </div>

                            <!-- Center Email -->
                            <div class="mb-3 pl-6 flex items-center">
                                <label class="text-sm text-gray-600 block w-1/2 pr-3">Center Email</label>
                                <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                                    <?php echo htmlspecialchars($centerEmail); ?>
                                </div>
                            </div>

                            <!-- Center Mobile -->
                            <div class="mb-3 pl-6 flex items-center">
                                <label class="text-sm text-gray-600 block w-1/2 pr-3">Center Contact Number</label>
                                <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                                    <?php echo htmlspecialchars($center_contact_number); ?>
                                </div>
                            </div>

                            <!-- Street -->
                            <div class="mb-3 pl-6 flex items-center">
                                <label class="text-sm text-gray-600 block w-1/2 pr-3">Street Name, Building, House No</label>
                                <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                                    <?php echo htmlspecialchars($centerStreet); ?>
                                </div>
                            </div>

                            <!-- City -->
                            <div class="mb-3 pl-6 flex items-center">
                                <label class="text-sm text-gray-600 block w-1/2 pr-3">City</label>
                                <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                                    <?php echo htmlspecialchars($centerCity); ?>
                                </div>
                            </div>

                            <!-- State -->
                            <div class="mb-3 pl-6 flex items-center">
                                <label class="text-sm text-gray-600 block w-1/2 pr-3">State</label>
                                <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                                    <?php echo htmlspecialchars($centerState); ?>
                                </div>
                            </div>

                            <!-- Postal Code -->
                            <div class="mb-3 pl-6 flex items-center">
                                <label class="text-sm text-gray-600 block w-1/2 pr-3">Postal Code</label>
                                <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                                    <?php echo htmlspecialchars($centerPostalCode); ?>
                                </div>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mt-6 pl-6">
                            <div class="text-sm text-gray-600 block mb-1">Description</div>
                            <div class="p-4 h-[200px] w-full text-sm text-gray-700 font-semibold border border-gray-300 bg-white rounded-lg overflow-y-auto">
                                <?php echo nl2br(htmlspecialchars($centerDescription)); ?>
                            </div>
                        </div>
                    </div>
                </div>

              <!-- Edit Center Modal -->
                <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
                    <div class="bg-white rounded-lg border border-gray-400 w-[926px] max-h-[90vh] p-1 shadow-lg overflow-y-auto relative">
                        
                        <!-- Close Button -->
                        <button onclick="document.getElementById('editModal').classList.add('hidden')" 
                                class="absolute top-0 right-0 text-gray-600 hover:text-black text-xl font-bold p-2">&times;</button>

                        <form id="editCenterForm" action="../controller/edit_center_controller.php" method="POST" enctype="multipart/form-data" class="pt-6 px-6 pb-6">
                            <input type="hidden" name="center_id" value="<?php echo htmlspecialchars($centerId); ?>">

                            <!-- Modal Header -->
                            <div class="flex items-center mb-4 border-b border-gray-300 pb-2">
                                <img src="../images/head.png" alt="logo" class="h-6 w-6 mr-2 rounded-full border border-gray-400">
                                <h2 class="text-lg font-semibold">Edit Center</h2>
                            </div>

                            <!-- Modal Body -->
                            <div class="flex flex-col md:flex-row gap-6">
                                <!-- Left Section -->
                                <div class="w-full md:w-1/2">
                                    <h3 class="font-bold text-gray-700 mb-2">Center Information</h3>

                                    <div class="mb-3">
                                        <label class="text-sm text-gray-600 block mb-1">Center Name</label>
                                        <input type="text" name="center_name" id="center_name" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" 
                                            value="<?php echo htmlspecialchars($centerName); ?>">
                                        <span id="center_name_error" class="text-red-500 text-sm block mt-1 hidden"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label class="text-sm text-gray-600 block mb-1">Center Email</label>
                                        <input type="text" name="email" id="email" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" 
                                            value="<?php echo htmlspecialchars($centerEmail); ?>">
                                        <span id="email_error" class="text-red-500 text-sm block mt-1 hidden"></span>
                                    </div>

                                    <div class="mb-3">
                                        <label class="text-sm text-gray-600 block mb-1">Center Contact Number</label>
                                        <input type="text" name="center_contact_number" id="center_contact_number" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" 
                                            value="<?php echo htmlspecialchars($center_contact_number); ?>">
                                        <span id="center_contact_number_error" class="text-red-500 text-sm block mt-1 hidden"></span>
                                    </div>

                                    <h3 class="font-bold text-gray-700 mt-4 mb-2">Address Details</h3>

                                    <div class="mb-2">
                                        <label class="text-sm text-gray-600 block mb-1">Street Name, Building, House No</label>
                                        <input type="text" name="street" id="street" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" 
                                            value="<?php echo htmlspecialchars($centerStreet); ?>">
                                        <span id="street_error" class="text-red-500 text-sm block mt-1 hidden"></span>
                                    </div>

                                    <div class="mb-2">
                                        <label class="text-sm text-gray-600 block mb-1">City</label>
                                        <input type="text" name="city" id="city" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" 
                                            value="<?php echo htmlspecialchars($centerCity); ?>">
                                        <span id="city_error" class="text-red-500 text-sm block mt-1 hidden"></span>
                                    </div>

                                    <div class="mb-2">
                                        <label class="text-sm text-gray-600 block mb-1">State</label>
                                        <input type="text" name="state" id="state" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" 
                                            value="<?php echo htmlspecialchars($centerState); ?>">
                                        <span id="state_error" class="text-red-500 text-sm block mt-1 hidden"></span>
                                    </div>

                                    <div class="mb-2">
                                        <label class="text-sm text-gray-600 block mb-1">Postal</label>
                                        <input type="text" name="postal_code" id="postal_code" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" 
                                            value="<?php echo htmlspecialchars($centerPostalCode); ?>">
                                        <span id="postal_code_error" class="text-red-500 text-sm block mt-1 hidden"></span>
                                    </div>
                                </div>

                                <!-- Right Section -->
                                <div class="w-full md:w-1/2">
                                    <h3 class="font-bold text-gray-700 mb-2">Description</h3>
                                    <textarea name="description" id="description" rows="24" class="w-full border border-gray-300 rounded px-3 py-2 text-sm resize-none"><?php echo htmlspecialchars($centerDescription); ?></textarea>
                                    <span id="description_error" class="text-red-500 text-sm block mt-1 hidden"></span>
                                </div>
                            </div>

                            <!-- Modal Footer -->
                            <div class="flex justify-center mt-6">
                                <button type="submit" class="bg-[#44525D] hover:bg-[#556673] text-white px-6 py-2 rounded-full font-medium">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const urlParams = new URLSearchParams(window.location.search);
                        if (urlParams.has('success') && urlParams.get('success') == 'profile') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Center Updated',
                                text: 'Your Center is Succesfully updated!',
                                confirmButtonColor: '#44525D'
                            }).then(() => {
                                const newUrl = window.location.origin + window.location.pathname;
                                window.history.replaceState({}, document.title, newUrl);
                            });
                        } else if (urlParams.has('success') && urlParams.get('success') == 'photo') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Photo Uploaded',
                                text: 'Your photo has been successfully uploaded!',
                                confirmButtonColor: '#44525D'
                            }).then(() => {
                                const newUrl = window.location.origin + window.location.pathname;
                                window.history.replaceState({}, document.title, newUrl);
                            });
                        }
                    });
                </script>

                <input type="file" id="file-upload" class="hidden"/>
                <button onclick="uploadPhoto()" class="hidden">Upload</button>
                <div style="margin-top: 10px;">
                    <img id="uploaded-photo" style="display:none; max-width: 300px;" />
                </div>

                <script>
                    
                    const nameRegex = /^[A-Za-z\s\-'.]+$/;
                    const emailRegex = /^[^\s@]+@[^\s@]+\.com$/;
                    const mobileRegex = /^09\d{9}$/;
                    const postalRegex = /^\d{4}$/;

                    const fields = [
                        { id: 'center_name', validate: value => nameRegex.test(value.trim()), error: 'Center name should only contain letters, spaces, -, \'.' },
                        { id: 'email', validate: value => emailRegex.test(value.trim()), error: 'Email must be a valid .com email with a single @ (e.g., example@gmail.com).' },
                        { id: 'center_contact_number', validate: value => mobileRegex.test(value), error: 'Contact number must be 11 digits and start with 09.' },
                        { id: 'street', validate: value => value.trim() !== '', error: 'Street is required.' },
                        { id: 'city', validate: value => value.trim() !== '', error: 'City is required.' },
                        { id: 'state', validate: value => value.trim() !== '', error: 'State is required.' },
                        { id: 'postal_code', validate: value => postalRegex.test(value), error: 'Postal Code must be 4 digits.' },
                        { id: 'description', validate: value => value.trim() !== '', error: 'Description is required.' }
                    ];

                    fields.forEach(field => {
                        const input = document.getElementById(field.id);
                        if (!input) return;
                        const errorSpan = document.getElementById(`${field.id}_error`);
                        input.addEventListener('input', () => {
                            if (!field.validate(input.value)) {
                                errorSpan.textContent = field.error;
                                errorSpan.classList.remove('hidden');
                            } else {
                                errorSpan.textContent = '';
                                errorSpan.classList.add('hidden');
                            }
                        });
                    });

                    document.getElementById('editCenterForm').addEventListener('submit', function(e) {
                        e.preventDefault();
                        let hasError = false;

                        fields.forEach(field => {
                            const input = document.getElementById(field.id);
                            const errorSpan = document.getElementById(`${field.id}_error`);
                            if (!field.validate(input.value)) {
                                errorSpan.textContent = field.error;
                                errorSpan.classList.remove('hidden');
                                hasError = true;
                            } else {
                                errorSpan.textContent = '';
                                errorSpan.classList.add('hidden');
                            }
                        });

                        if (hasError) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: 'Please correct the errors in the form before submitting.',
                                confirmButtonColor: '#44525D'
                            });
                            return; // prevent submission
                        }

                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'Do you want to save the changes?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#44525D',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes',
                            cancelButtonText: 'Cancel',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('editCenterForm').submit();
                            }
                        });
                    });

                    function uploadPhoto() {
                        const fileInput = document.getElementById('file-upload');
                        const file = fileInput.files[0];

                        if (!file) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'No File Selected',
                                text: 'Please choose a photo to upload.',
                            });
                            return;
                        }

                        Swal.fire({
                            title: 'Upload Photo?',
                            text: 'Are you sure you want to upload this photo?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#44525D',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, upload it!',
                            cancelButtonText: 'Cancel',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                const formData = new FormData();
                                formData.append("photo", file);
                                formData.append("center_id", '<?php echo htmlspecialchars($centerId); ?>');

                                Swal.fire({
                                    title: 'Uploading...',
                                    text: 'Please wait while we upload your photo.',
                                    allowOutsideClick: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                    }
                                });

                                fetch('../controller/upload_photo_controller.php', {
                                    method: 'POST',
                                    body: formData,
                                })
                                .then(response => response.text())
                                .then(data => {
                                    Swal.close();
                                    const uploadedImage = document.getElementById('uploaded-photo');

                                    if (data.includes(".jpg") || data.includes(".jpeg") || data.includes(".png")) {
                                        uploadedImage.src = `../images/center-logo/${data}`;
                                        uploadedImage.style.display = 'block';

                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Upload Successful!',
                                            text: 'Your photo has been uploaded.',
                                            showConfirmButton: false,
                                            timer: 2000,
                                        }).then(() => {
                                            window.location.href = '../pages/center_settings.php?success=photo';
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Upload Failed',
                                            text: data,
                                        });
                                    }
                                })
                                .catch(error => {
                                    console.error('Error uploading photo:', error);
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Upload Error',
                                        text: 'There was a problem uploading your photo.',
                                    });
                                });
                            }
                        });
                    }
                </script>
            </div>
        </div>

        <!-- Change Password -->
        <div class="tab-pane fade" id="password" role="tabpanel">
            <h1 class="mb-4 text-center font-bold text-2xl md:text-3xl text-gray-800">Change Password</h1>
            <?php if (!empty($error)): ?>
                <div class="bg-danger bg-opacity-10 border border-danger text-danger px-4 py-3 rounded mb-4">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="bg-success bg-opacity-10 border border-success text-success px-4 py-3 rounded mb-4">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            <form action="../controller/change_password_controller.php" method="POST" id="passwordForm" novalidate>
                <div class="mb-3">
                    <label for="old_password" class="form-label">Current Password</label>
                    <div class="password-container">
                        <input type="password" id="old_password" name="old_password" class="form-control" required />
                        <span class="password-toggle" onclick="togglePassword('old_password')">
                            <i class="far fa-eye-slash"></i>
                        </span>
                    </div>
                    <div id="old_password_error" class="text-danger text-sm mt-1 d-none"></div>
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">New Password</label>
                    <div class="password-container">
                        <input type="password" id="new_password" name="new_password" class="form-control" required />
                        <span class="password-toggle" onclick="togglePassword('new_password')">
                            <i class="far fa-eye-slash"></i>
                        </span>
                    </div>
                    <div id="new_password_error" class="text-danger text-sm mt-1 d-none"></div>
                    <div class="password-requirements mt-2">
                        <div class="requirement" id="length">
                            <i class="fas fa-circle"></i>
                            <span>At least 8 characters</span>
                        </div>
                        <div class="requirement" id="uppercase">
                            <i class="fas fa-circle"></i>
                            <span>At least one uppercase letter</span>
                        </div>
                        <div class="requirement" id="lowercase">
                            <i class="fas fa-circle"></i>
                            <span>At least one lowercase letter</span>
                        </div>
                        <div class="requirement" id="number">
                            <i class="fas fa-circle"></i>
                            <span>At least one number</span>
                        </div>
                        <div class="requirement" id="special">
                            <i class="fas fa-circle"></i>
                            <span>At least one special character</span>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirm New Password</label>
                    <div class="password-container">
                        <input type="password" id="confirm_password" name="confirm_password" class="form-control" required />
                        <span class="password-toggle" onclick="togglePassword('confirm_password')">
                            <i class="far fa-eye-slash"></i>
                        </span>
                    </div>
                    <div id="confirm_password_error" class="text-danger text-sm mt-1 d-none"></div>
                </div>
                <button type="submit" class="btn btn-custom w-100">Update Password</button>
            </form>
            <script>
                // SweetAlert for relogin after password change
                <?php if (isset($_GET['success']) && $_GET['success'] === 'password'): ?>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            title: 'Password Changed!',
                            text: 'Do you want to relogin for security?',
                            icon: 'success',
                            showCancelButton: true,
                            confirmButtonText: 'Relogin',
                            cancelButtonText: 'Stay',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    title: 'Please wait...',
                                    text: 'Redirecting to login page.',
                                    allowOutsideClick: false,
                                    allowEscapeKey: false,
                                    didOpen: () => {
                                        Swal.showLoading();
                                        setTimeout(function() {
                                            window.location.href = "../pages/login.php";
                                        }, 1200);
                                    }
                                });
                            }
                        });
                    });
                <?php endif; ?>

                document.addEventListener('DOMContentLoaded', () => {
                    const requirements = [lengthReq, uppercaseReq, lowercaseReq, numberReq, specialReq];
                    requirements.forEach(req => {
                        req.classList.add('invalid');
                    });
                });

                function togglePassword(fieldId) {
                    const field = document.getElementById(fieldId);
                    const icon = field.parentElement.querySelector('.password-toggle i');
                    const isVisible = field.type === 'text';
                    field.type = isVisible ? 'password' : 'text';
                    icon.classList.toggle('fa-eye-slash', isVisible);
                    icon.classList.toggle('fa-eye', !isVisible);
                }

                const form = document.getElementById('passwordForm');
                const oldPassword = document.getElementById('old_password');
                const newPassword = document.getElementById('new_password');
                const confirmPassword = document.getElementById('confirm_password');

                const lengthReq = document.getElementById('length');
                const uppercaseReq = document.getElementById('uppercase');
                const lowercaseReq = document.getElementById('lowercase');
                const numberReq = document.getElementById('number');
                const specialReq = document.getElementById('special');

                function validatePasswordStrength(password) {
                    const check = (regex, el) => {
                        if (regex.test(password)) {
                            el.classList.add('valid');
                            el.classList.remove('invalid');
                            el.querySelector('i').classList.add('fa-check-circle');
                            el.querySelector('i').classList.remove('fa-circle');
                        } else {
                            el.classList.remove('valid');
                            el.classList.add('invalid');
                            el.querySelector('i').classList.remove('fa-check-circle');
                            el.querySelector('i').classList.add('fa-circle');
                        }
                    };

                    check(/.{8,}/, lengthReq);
                    check(/[A-Z]/, uppercaseReq);
                    check(/[a-z]/, lowercaseReq);
                    check(/[0-9]/, numberReq);
                    check(/[^A-Za-z0-9]/, specialReq);
                }

                newPassword.addEventListener('input', () => {
                    validatePasswordStrength(newPassword.value);
                    if (confirmPassword.value && confirmPassword.value !== newPassword.value) {
                        document.getElementById('confirm_password_error').textContent = "Your new password and confirmation do not match";
                        document.getElementById('confirm_password_error').classList.remove('d-none');
                    } else {
                        document.getElementById('confirm_password_error').classList.add('d-none');
                    }
                });

                confirmPassword.addEventListener('input', () => {
                    if (confirmPassword.value !== newPassword.value) {
                        document.getElementById('confirm_password_error').textContent = "Your new password and confirmation do not match";
                        document.getElementById('confirm_password_error').classList.remove('d-none');
                    } else {
                        document.getElementById('confirm_password_error').classList.add('d-none');
                    }
                });

                form.addEventListener('submit', (e) => {
                    e.preventDefault();

                    let isValid = true;

                    if (!oldPassword.value.trim()) {
                        document.getElementById('old_password_error').textContent = "Please enter your current password";
                        document.getElementById('old_password_error').classList.remove('d-none');
                        isValid = false;
                    } else {
                        document.getElementById('old_password_error').classList.add('d-none');
                    }

                    if (!newPassword.value.trim()) {
                        document.getElementById('new_password_error').textContent = "Please enter a new password";
                        document.getElementById('new_password_error').classList.remove('d-none');
                        isValid = false;
                    } else {
                        document.getElementById('new_password_error').classList.add('d-none');
                    }

                    if (!confirmPassword.value.trim() || confirmPassword.value !== newPassword.value) {
                        document.getElementById('confirm_password_error').textContent = "Passwords do not match";
                        document.getElementById('confirm_password_error').classList.remove('d-none');
                        isValid = false;
                    } else {
                        document.getElementById('confirm_password_error').classList.add('d-none');
                    }

                    if (isValid) {
                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'Do you want to change your password?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonText: 'Yes, change it!',
                            cancelButtonText: 'No, cancel!',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                form.submit();
                            }
                        });
                    }
                });
            </script>
        </div>

        <!-- Operating Hours -->
        <div class="tab-pane fade" id="operating-hours" role="tabpanel">
            <h1 class="mb-4 text-center font-bold text-2xl md:text-3xl text-gray-800">Set Center Operating Hours</h1>
            <?php
            // Fetch operating hours data
            $sql = "SELECT id, day_of_week, start_time, end_time, isActive,close_reason FROM operating_hours WHERE centerId = '$centerId'";
            $result = mysqli_query($conn, $sql);

            // Initialize operating hours array
            $operating_hours = [];
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $operating_hours[] = $row;
                }
            } else {
                // If no records, initialize with default days
                $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
                foreach ($days as $day) {
                    $operating_hours[] = [
                        'id' => null,
                        'day_of_week' => $day,
                        'start_time' => '09:00:00',
                        'end_time' => '17:00:00',
                        'isActive' => 0,
                        'close_reason' => null
                        
                    ];
                }
            }

            // Function to generate time options
            function generate_time_options($selected_time = '') {
                $times = [];
                $start_time = strtotime('12:00 AM');
                $end_time = strtotime('11:30 PM');

                while ($start_time <= $end_time) {
                    $formatted_time = date('h:i A', $start_time);
                    $times[] = $formatted_time;
                    $start_time = strtotime('+30 minutes', $start_time);
                }

                $options = '';
                foreach ($times as $time) {
                    $selected = (trim($time) == trim($selected_time)) ? 'selected' : '';
                    $options .= "<option value='$time' $selected>$time</option>";
                }

                return $options;
            }
            ?>

            <?php if (!empty($success) && $_GET['success'] === 'hours'): ?>
                <div class="bg-success bg-opacity-10 border border-success text-success px-4 py-3 rounded mb-4">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <div class="overflow-x-auto">
                <table id="operatingHoursTable" class="min-w-full bg-white shadow-md rounded-lg">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">Day of the Week</th>
                            <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">Start Time</th>
                            <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">End Time</th>
                            <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">Active</th>
                            <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">Close Reason</th>
                            <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($operating_hours as $hour): ?>
                            <tr data-id="<?php echo htmlspecialchars($hour['id'] ?? ''); ?>" class="hover:bg-gray-50">
                                <td class="px-4 py-2 border-b text-sm text-gray-800"><?php echo htmlspecialchars($hour['day_of_week']); ?></td>
                                <td class="px-4 py-2 border-b text-sm text-gray-800">
                                    <select class="start-time select-time w-full border border-gray-300 rounded px-2 py-1">
                                        <?php echo generate_time_options(date('h:i A', strtotime($hour['start_time']))); ?>
                                    </select>
                                </td>
                                <td class="px-4 py-2 border-b text-sm text-gray-800">
                                    <select class="end-time select-time w-full border border-gray-300 rounded px-2 py-1">
                                        <?php echo generate_time_options(date('h:i A', strtotime($hour['end_time']))); ?>
                                    </select>
                                </td>
                                
                                <td class="px-4 py-2 border-b text-sm text-gray-800">
                                    <label class="switch">
                                        <input type="checkbox" class="isActiveToggle" <?php echo $hour['isActive'] ? 'checked' : ''; ?>>
                                        <span class="slider round"></span>
                                    </label>
                                </td>
                                <td class="px-4 py-2 border-b text-sm text-gray-800 w-64 break-words">
                                    <?php echo !empty($hour['close_reason']) ? htmlspecialchars($hour['close_reason']) : 'N/A'; ?>
                                </td>
                                <td class="px-4 py-2 border-b text-sm">
                                    <button class="saveBtn bg-[#44525D] rounded-full text-white px-4 py-1 text-sm hover:bg-[#4A5A66]">Save</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Modal -->
            <div id="closeReasonModal" class="fixed inset-0 bg-gray-900 bg-opacity-60 hidden items-center justify-center z-50 transition-opacity duration-300">
                <div class="bg-white rounded-xl shadow-xl w-96 p-6 relative transform transition-transform duration-300 scale-95">
                    <!-- Close button -->
                    <button id="closeModalBtn" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <!-- Header -->
                    <div class="flex items-center mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#44525D] mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                        </svg>
                        <h2 class="text-lg font-semibold text-gray-800">Enter Close Reason</h2>
                    </div>

                    <!-- Textarea -->
                    <textarea id="closeReasonInput" placeholder="Type your reason here..." rows="4"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 mb-5 focus:outline-none focus:ring-2 focus:ring-[#44525D] focus:border-[#44525D] transition-all duration-200 resize-none"></textarea>

                    <!-- Buttons -->
                    <div class="flex justify-end space-x-3">
                        <button id="cancelReasonBtn" class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors duration-200">Cancel</button>
                        <button id="saveReasonBtn" class="bg-[#44525D] text-white px-4 py-2 rounded-lg hover:bg-[#4A5A66] transition-colors duration-200">Save</button>
                    </div>
                </div>
            </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('closeReasonModal');
            const input = document.getElementById('closeReasonInput');
            const saveBtn = document.getElementById('saveReasonBtn');
            const cancelBtn = document.getElementById('cancelReasonBtn');
            const closeBtn = document.getElementById('closeModalBtn');
            let currentRow = null; // store the current row being edited

            // Handle toggle
            document.querySelectorAll('.isActiveToggle').forEach(toggle => {
                toggle.addEventListener('change', function() {
                    const row = this.closest('tr');
                    const statusCell = row.querySelector('td:nth-child(5)');

                    if (!this.checked) {
                        // Show modal when turning off
                        currentRow = row;
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                        input.value = ''; // clear input
                        input.focus();
                    } else {
                        // Set as Active immediately
                        statusCell.textContent = 'N/A';
                    }
                });
            });

            // Function to close modal and optionally revert toggle
            function closeModal(revertToggle = false) {
                if (revertToggle && currentRow) {
                    const toggle = currentRow.querySelector('.isActiveToggle');
                    toggle.checked = true; // revert toggle ON
                }

                modal.classList.add('hidden');
                modal.classList.remove('flex');
                currentRow = null;
            }

            // Save reason button (with validation)
            saveBtn.addEventListener('click', function() {
                if (!currentRow) return;

                const reasonText = input.value.trim();

                if (reasonText === '') {
                    // Show error message if empty
                    Swal.fire({
                        icon: 'warning',
                        title: 'Reason Required',
                        text: 'Please enter a reason before saving.',
                        confirmButtonColor: '#44525D'
                    });
                    return; // Don't close modal
                }

                // Save reason to cell
                const reasonCell = currentRow.querySelector('td:nth-child(5)');
                reasonCell.textContent = reasonText;

                // Close modal (toggle stays off)
                closeModal(false);
            });

            // Cancel button → revert toggle ON
            cancelBtn.addEventListener('click', function() {
                closeModal(true);
            });

            // Close (X) button → revert toggle ON
            closeBtn.addEventListener('click', function() {
                closeModal(true);
            });
        });
        </script>


        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.saveBtn').forEach(button => {
                    button.addEventListener('click', function() {
                        const row = this.closest('tr');
                        const id = row.getAttribute('data-id');
                        const day_of_week = row.querySelector('td').textContent.trim();
                        let start_time = row.querySelector('.start-time').value;
                        let end_time = row.querySelector('.end-time').value;
                        const isActive = row.querySelector('.isActiveToggle').checked ? 1 : 0;

                        // NEW: Get Close Reason from the 5th column (adjust if your column index changes)
                        const closeReasonCell = row.querySelector('td:nth-child(5)');
                        const closeReason = closeReasonCell ? closeReasonCell.textContent.trim() : '';

                        // Validate times
                        const startTimeDate = new Date(`1970-01-01 ${start_time}`);
                        const endTimeDate = new Date(`1970-01-01 ${end_time}`);
                        if (startTimeDate >= endTimeDate) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Time',
                                text: 'End time must be after start time.',
                                confirmButtonColor: '#44525D'
                            });
                            return;
                        }

                        // Convert to 24-hour format
                        function convertToMilitaryTime(time) {
                            const [hoursMinutes, period] = time.split(' ');
                            let [hours, minutes] = hoursMinutes.split(':').map(Number);
                            if (period === 'PM' && hours !== 12) hours += 12;
                            if (period === 'AM' && hours === 12) hours = 0;
                            return `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:00`;
                        }

                        start_time = convertToMilitaryTime(start_time);
                        end_time = convertToMilitaryTime(end_time);

                        // NEW: Include closeReason in the data sent to the server
                        const data = {
                            id: id || '',
                            center_id: '<?php echo htmlspecialchars($centerId); ?>',
                            day_of_week,
                            start_time,
                            end_time,
                            isActive,
                            close_reason: closeReason // <-- new field
                        };

                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'Do you want to save the operating hours for ' + day_of_week + '?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#44525D',
                            cancelButtonColor: '#d33',
                            confirmButtonText: 'Yes, save it!',
                            cancelButtonText: 'Cancel'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.fire({
                                    title: 'Saving...',
                                    text: 'Please wait while we save the operating hours.',
                                    allowOutsideClick: false,
                                    didOpen: () => Swal.showLoading()
                                });

                                fetch('../controller/save_operating_hours.php', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify(data)
                                })
                                .then(response => response.json())
                                .then(data => {
                                    Swal.close();
                                    if (data.success) {
                                        if (!id) {
                                            row.setAttribute('data-id', data.id);
                                        }
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Saved!',
                                            text: 'Operating hours for ' + day_of_week + ' have been saved successfully.',
                                            confirmButtonColor: '#44525D'
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error',
                                            text: data.message || 'Failed to save operating hours.',
                                            confirmButtonColor: '#44525D'
                                        });
                                    }
                                })
                                .catch(error => {
                                    console.error('Error:', error);
                                    Swal.close();
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: 'An unexpected error occurred.',
                                        confirmButtonColor: '#44525D'
                                    });
                                });
                            }
                        });
                    });
                });
            });
        </script>

        </div>
    </div>
</main>

<?php include '../components/footer.php'; ?>
</body>
</html>