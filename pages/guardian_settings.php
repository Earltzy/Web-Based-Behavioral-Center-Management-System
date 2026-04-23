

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
        'child_add_failed' => 'Failed to add child. Please try again.',
        default => 'An unknown error occurred.',
    };
} elseif (isset($_GET['success'])) {
    if ($_GET['success'] === 'password') {
        $success = "Your password has been successfully updated.";
    } elseif ($_GET['success'] === 'profile') {
        $success = "Your profile has been successfully updated.";
    } elseif ($_GET['success'] === 'photo') {
        $success = "Your photo has been successfully uploaded.";
    } elseif ($_GET['success'] === 'child') {
        $success = "Child has been successfully added.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Settings and Privacy</title>
  <style>
    html, body { height: 100%; }
    body { display: flex; flex-direction: column; min-height: 100vh; }
    main { flex: 1; }
    .btn-custom { background-color: #44525D !important; color: white !important; border: none; }
    .btn-custom:hover { background-color: #21C4D7 !important; color: white !important; }
    .nav-tabs .nav-link { background-color: #44525D; color: white; border: none; margin-right: 4px; border-radius: 4px 4px 0 0; }
    .nav-tabs .nav-link:hover { background-color: #21C4D7; color: white; }
    .nav-tabs .nav-link.active { background-color: #21C4D7 !important; color: white !important; }
    .tab-content { background-color: #f8f9fa; border-radius: 0 0 6px 6px; }
    @media (max-width: 768px) {
      .form-control, .form-check-label { width: 100%; }
    }
    .password-container { position: relative; }
    .password-toggle { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6B7280; }
    .password-requirements { font-size: 0.8rem; color: #6B7280; margin-top: 0.5rem; }
    .requirement { display: flex; align-items: center; margin-bottom: 0.25rem; }
    .requirement i { margin-right: 0.5rem; font-size: 0.75rem; }
    .valid { color: #10B981; }
    .invalid { color: #6B7280; }
    .file-upload-container { margin-top: 10px; }
    .file-upload-label { display: block; margin-bottom: 5px; font-weight: 500; }
    .file-input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
  </style>
</head>
<body> 

  <?php include '../components/navbar_guardian.php'; ?>

  <main class="container my-5">
    <!-- Tabs -->
    <ul class="flex justify-center mb-6 space-x-4" id="settingsTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active font-bold text-lg text-gray-800 drop-shadow-lg px-4 py-2 rounded-t transition-colors duration-200 bg-[#44525D] text-white hover:bg-[#21C4D7]" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
          View Profile
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link font-bold text-lg text-gray-800 drop-shadow-lg px-4 py-2 rounded-t transition-colors duration-200 bg-[#44525D] text-white hover:bg-[#21C4D7]" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab">
          Change Password
        </button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link font-bold text-lg text-gray-800 drop-shadow-lg px-4 py-2 rounded-t transition-colors duration-200 bg-[#44525D] text-white hover:bg-[#21C4D7]" id="child-tab" data-bs-toggle="tab" data-bs-target="#child" type="button" role="tab">
          Add Child
        </button>
      </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content p-4 border border-top-0" id="settingsTabsContent">

      <!-- View Profile -->
      <div class="tab-pane fade show active" id="profile" role="tabpanel">
        <div class="max-w-6xl mx-auto bg-white p-5 rounded-lg shadow-md mt-4 mb-4">
          <h1 class="text-3xl font-bold text-center mb-3">My Profile</h1>
          <?php 
            $userEmail = $user['email'];
            $userProfileId = $user['id'];
            $userFirstName = $user['first_name'];
            $userMiddleName = $user['middle_name'];
            $userLastName = $user['last_name'];
            $userFullName = $userFirstName. " " . $userMiddleName. " " . $userLastName;
            $userGender = $user['gender'];
            $userMobileNumber = $user['mobile_number'];
            $userDateofbirth = $user['date_of_birth'];
            $userPhoto = $user['photo'] ?? '../images/static-resources/no-profile-icon.jpg';
            $addressId = $user['address_id'];
            $address_sql = "SELECT * FROM address WHERE id = '$addressId'";
            $address_result = mysqli_query($conn, $address_sql);
            $address = mysqli_fetch_assoc($address_result);
            $userStreet = $address['street'] ?? '';
            $userCity = $address['city'] ?? '';
            $userState = $address['state'] ?? '';
            $userPostalCode = $address['postal_code'] ?? '';
            $userid = $user['id'];
          ?>
          <div class="flex flex-col md:flex-row">
            <!-- Left Section: Profile Image -->
            <div class="w-full md:w-1/3 flex justify-center items-center">
              <div class="flex flex-col items-center">
                <div class="p-[5px]">
                  <img class="h-[200px] w-[200px] rounded-full border border-black border-opacity-50 object-cover"  
                    src="<?php echo  $userPhoto ?>" 
                    alt="image description" 
                    id="menu-button"
                    aria-expanded="false" 
                    aria-haspopup="true">
                </div>
                <div class="p-[5px] h-[30px] w-[160px] border border-gray-500 border-opacity-25 rounded-3 flex justify-center items-center">
                  <button onclick="document.getElementById('file-upload').click();" class="text-sm text-gray-700 hover:underline">Upload Photo</button>
                  <input type="file" id="file-upload" class="hidden" onchange="uploadPhoto()"/>
                </div>
              </div>
            </div>  
            <!-- Right Section: Center Information -->
            <div class="w-full md:w-2/3 text-left p-4 text-black">
              <div class="flex justify-end mb-6 -mt-6">
                <button onclick="document.getElementById('editModal').classList.remove('hidden')" 
                  class="bg-[#44525D] hover:bg-[#556673] text-white px-4 py-1 rounded-full font-medium">
                  Edit Profile
                </button>
              </div>
              <div class="mb-6">
                <div class="mb-3 pl-6 flex items-center">
                  <label class="text-sm text-gray-600 block w-1/2 pr-3">Full Name</label>
                  <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                    <?php echo htmlspecialchars($userFullName); ?>
                  </div>
                </div>
                <div class="mb-3 pl-6 flex items-center">
                  <label class="text-sm text-gray-600 block w-1/2 pr-3">Email</label>
                  <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                    <?php echo htmlspecialchars($userEmail); ?>
                  </div>
                </div>
                <div class="mb-3 pl-6 flex items-center">
                  <label class="text-sm text-gray-600 block w-1/2 pr-3">Mobile Number</label>
                  <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                    <?php echo htmlspecialchars($userMobileNumber); ?>
                  </div>
                </div>
                <div class="mb-3 pl-6 flex items-center">
                  <label class="text-sm text-gray-600 block w-1/2 pr-3">Gender</label>
                  <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                    <?php echo htmlspecialchars(ucfirst($userGender)); ?>
                  </div>
                </div>
                <div class="mb-3 pl-6 flex items-center">
                  <label class="text-sm text-gray-600 block w-1/2 pr-3">Birthdate</label>
                  <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                    <?php echo htmlspecialchars($userDateofbirth); ?>
                  </div>
                </div>
                <div class="mb-3 pl-6 flex items-center">
                  <label class="text-sm text-gray-600 block w-1/2 pr-3">Street Name, Building, House No</label>
                  <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                    <?php echo htmlspecialchars($userStreet); ?>
                  </div>
                </div>
                <div class="mb-3 pl-6 flex items-center">
                  <label class="text-sm text-gray-600 block w-1/2 pr-3">City</label>
                  <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                    <?php echo htmlspecialchars($userCity); ?>
                  </div>
                </div>
                <div class="mb-3 pl-6 flex items-center">
                  <label class="text-sm text-gray-600 block w-1/2 pr-3">State</label>
                  <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                    <?php echo htmlspecialchars($userState); ?>
                  </div>
                </div>
                <div class="mb-3 pl-6 flex items-center">
                  <label class="text-sm text-gray-600 block w-1/2 pr-3">Postal Code</label>
                  <div class="w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent">
                    <?php echo htmlspecialchars($userPostalCode); ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Edit Profile Modal -->
          <div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-lg border border-gray-400 w-[926px] max-h-[90vh] p-1 shadow-lg overflow-y-auto relative">
              <button onclick="document.getElementById('editModal').classList.add('hidden')" 
                      class="absolute top-0 right-0 text-gray-600 hover:text-black text-xl  rounded-full font-bold p-2">
                  &times;
              </button>
              <form id="editProfileForm" action="../controller/edit_guardian_controller.php" method="POST" enctype="multipart/form-data" class="pt-6 px-6 pb-6">
                  <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($userid); ?>">
                  <div class="flex items-center mb-4 border-b border-gray-300 pb-2">
                      <img src="../images/head.png" alt="logo" class="h-6 w-6 mr-2 rounded-full border border-gray-400">
                      <h2 class="text-lg font-semibold">Edit Profile</h2>
                  </div>
                  <h3 class="font-bold text-gray-700 mb-2">Personal Information</h3>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">First Name</label>
                          <input type="text" id="first_name" name="first_name" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userFirstName); ?>">
                          <span id="first_name_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">Middle Name</label>
                          <input type="text" id="middle_name" name="middle_name" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userMiddleName); ?>">
                          <span id="middle_name_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">Last Name</label>
                          <input type="text" id="last_name" name="last_name" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userLastName); ?>">
                          <span id="last_name_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">Email</label>
                          <input type="text" id="email" name="email" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userEmail); ?>">
                          <span id="email_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">Mobile Number</label>
                        <input type="text" id="mobile_number" name="mobile_number"
                          maxlength="11"
                          pattern="09[0-9]{9}"
                          title="Enter an 11-digit number starting with 09"
                          class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                          value="<?php echo htmlspecialchars($userMobileNumber); ?>">
                          <span id="mobile_number_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">Date of Birth</label>
                          <input type="date" id="date_of_birth" name="date_of_birth" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userDateofbirth); ?>">
                          <span id="date_of_birth_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div class="col-span-2">
                          <label class="text-sm text-gray-600 block mb-1">Gender</label>
                          <div class="flex items-center space-x-4 mt-1">
                              <div class="flex items-center">
                                  <input id="gender_male" type="radio" value="male" name="gender" class="w-4 h-4" <?php echo $userGender == 'male' ? 'checked' : ''; ?>>
                                  <label for="gender_male" class="ml-2 text-sm font-medium">Male</label>
                              </div>
                              <div class="flex items-center">
                                  <input id="gender_female" type="radio" value="female" name="gender" class="w-4 h-4" <?php echo $userGender == 'female' ? 'checked' : ''; ?>>
                                  <label for="gender_female" class="ml-2 text-sm font-medium">Female</label>
                              </div>
                          </div>
                          <span id="gender_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                  </div>
                  <h3 class="font-bold text-gray-700 mt-6 mb-2">Address Information</h3>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">Street</label>
                          <input type="text" id="street" name="street" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userStreet); ?>">
                          <span id="street_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">City</label>
                          <input type="text" id="city" name="city" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userCity); ?>">
                          <span id="city_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">State</label>
                          <input type="text" id="state" name="state" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userState); ?>">
                          <span id="state_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">Postal Code</label>
                          <input type="text" id="postal_code" name="postal_code" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userPostalCode); ?>">
                          <span id="postal_code_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                  </div>
                  <div class="flex justify-center mt-6">
                      <button type="submit" class="bg-[#44525D] hover:bg-[#556673] text-white px-6 py-2 rounded-full font-medium">
                          Save
                      </button>
                  </div>
              </form>
            </div>
          </div>
          <input type="file" id="file-upload"  class="hidden"/>
          <button onclick="uploadPhoto()" class="hidden">Upload</button>
          <div style="margin-top: 10px;">
              <img id="uploaded-photo" style="display:none; max-width: 300px;" />
          </div>
        </div>
      </div>
      <script>
      const nameRegex = /^[A-Za-z\s\-'.]+$/;
      document.addEventListener('DOMContentLoaded', function () {
          const fields = [
              {
                  id: 'first_name',
                  validate: value => nameRegex.test(value.trim()),
                  error: 'First name should only contain letters.'
              },
              {
                  id: 'middle_name',
                  validate: value => nameRegex.test(value.trim()),
                  error: 'Middle name should only contain letters.'
              },
              {
                  id: 'last_name',
                  validate: value => nameRegex.test(value.trim()),
                  error: 'Last name should only contain letters.'
              },
              {
                  id: 'email',
                  validate: value => {
                      // Email must have '@', end with .com, and not have extra characters after '.com'
                      const emailPattern = /^[^\s@]+@[^\s@]+\.com$/;
                      return emailPattern.test(value.trim());
                  },
                  error: 'Email must be a valid .com address and contain "@" symbol.'
              },
              {
                  id: 'mobile_number',
                  validate: value => /^09\d{9}$/.test(value),
                  error: 'Mobile number must be 11 digits and start with 09.'
              },
                {
              id: 'date_of_birth',
              validate: value => {
                  if (!value) return false;

                  const today = new Date();
                  const dob = new Date(value);
                  
                  // Reject current year or future dates
                  if (dob.getFullYear() >= today.getFullYear()) return false;

                  // Calculate age
                  let age = today.getFullYear() - dob.getFullYear();
                  const m = today.getMonth() - dob.getMonth();
                  if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                      age--;
                  }

                  return age >= 18;
              },
                  error: 'Guardian must be at least 18 years old. Please enter a valid date of birth.'
              },
              {
                  id: 'street',
                  validate: value => value.trim() !== '',
                  error: 'Street is required.'
              },
              {
                  id: 'city',
                  validate: value => value.trim() !== '',
                  error: 'City is required.'
              },
              {
                  id: 'state',
                  validate: value => value.trim() !== '',
                  error: 'State is required.'
              },
              {
                  id: 'postal_code',
                  validate: value => /^\d{4}$/.test(value),
                  error: 'Postal code must be 4 digits.'
              }
          ];
          fields.forEach(field => {
              const input = document.getElementById(field.id);
              const errorSpan = document.getElementById(`${field.id}_error`);
              input.addEventListener('input', () => {
                  const value = input.value.trim();
                  if (!field.validate(value)) {
                      errorSpan.textContent = field.error;
                      errorSpan.classList.remove('hidden');
                  } else {
                      errorSpan.textContent = '';
                      errorSpan.classList.add('hidden');
                  }
              });
          });
          document.getElementById('editProfileForm').addEventListener('submit', function (e) {
              e.preventDefault();
              let hasError = false;
              fields.forEach(field => {
                  const input = document.getElementById(field.id);
                  const errorSpan = document.getElementById(`${field.id}_error`);
                  const value = input.value.trim();
                  if (!field.validate(value)) {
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
                      icon: 'warning',
                      title: 'Validation Error',
                      text: 'Please correct the errors in the form before submitting.'
                  });
                  return;
              }
              Swal.fire({
                  title: 'Are you sure?',
                  text: 'Do you want to save the changes?',
                  icon: 'question',
                  showCancelButton: true,
                  confirmButtonColor: '#44525D',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Yes, save it!',
                  cancelButtonText: 'Cancel'
              }).then((result) => {
                  if (result.isConfirmed) {
                      document.getElementById('editProfileForm').submit();
                  }
              });
          });
      });

      function uploadPhoto() {
    const fileInput = document.getElementById('file-upload');
    const file = fileInput.files[0];
    if (file) {
        // Show SweetAlert confirmation before uploading
        Swal.fire({
            title: 'Are you sure?',
            text: 'Do you want to upload this photo?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#44525D',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, upload it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                const formData = new FormData();
                formData.append("photo", file);
                fetch('../controller/upload_photo_controller.php', {
                    method: 'POST',
                    body: formData,
                })
                .then(response => response.text())
                .then(data => {
                    const uploadedImage = document.getElementById('uploaded-photo');
                    if (data.includes(".jpg") || data.includes(".jpeg") || data.includes(".png")) {
                        uploadedImage.src = `../images/guardians-photos/${data}`;
                        uploadedImage.style.display = 'block';
                        Swal.fire({
                            icon: 'success',
                            title: 'Upload Successful!',
                            text: 'Your photo has been uploaded.',
                            showConfirmButton: false,
                            timer: 2000,
                        }).then(() => {
                            window.location.href = '../pages/guardian_settings.php?success=photo';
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
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'No File Selected',
            text: 'Please choose a photo to upload.',
        });
    }
}
      </script>

      <!-- Change Password -->
      <div class="tab-pane fade" id="password" role="tabpanel">
        <h1 class="mb-4 text-center font-bold text-2xl md:text-3xl text-gray-800">Change Password
        </h1>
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
      </div>

  <!-- Add Child Tab -->
<div class="tab-pane fade" id="child" role="tabpanel">
  <h1 class="mb-4 text-center font-bold text-2xl md:text-3xl text-gray-800">Add Child</h1>

  <form id="addChildForm" enctype="multipart/form-data" novalidate>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="child_full_name" class="form-label">Child's Full Name *</label>
        <input type="text" id="child_full_name" name="child_fullname" class="form-control" required />
        <div id="child_full_name_error" class="text-danger text-sm mt-1 d-none"></div>
      </div>

      <div class="col-md-6 mb-3">
        <label for="child_date_of_birth" class="form-label">Date of Birth *</label>
        <input type="date" id="child_date_of_birth" name="date_of_birth" class="form-control" required />
        <div id="child_date_of_birth_error" class="text-danger text-sm mt-1 d-none"></div>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="gender" class="form-label">Gender *</label>
        <select id="gender" name="gender" class="form-control" required>
          <option value="">Select Gender</option>
          <option value="male">Male</option>
          <option value="female">Female</option>
        </select>
        <div id="gender_error" class="text-danger text-sm mt-1 d-none"></div>
      </div>

      <div class="col-md-6 mb-3">
        <label for="relationship" class="form-label">Relationship to Guardian *</label>
        <select id="relationship" name="relationship" class="form-control" required onchange="toggleOtherRelationshipNote()">
          <option value="">Select Relationship</option>
          <option value="Legal Parent">Legal Parent</option>
          <option value="Sister">Sister</option>
          <option value="Brother">Brother</option>
          <option value="Others">Others</option>
        </select>
        <div id="otherRelationshipNote" class="mt-2 hidden">
          <label for="relationship_note" class="block text-xs text-gray-600">Please specify your relationship:</label>
          <input type="text" id="relationship_note" name="relationship_note"
                 class="w-full p-2 border border-gray-300 rounded-md"
                 placeholder="e.g., Aunt, Uncle, Guardian" />
        </div>
      </div>
    </div>

    <div class="mb-3">
      <label for="medical_notes" class="form-label">Medical/Health Notes</label>
      <textarea id="medical_notes" name="health_notes" class="form-control" rows="3"
                placeholder="Any medical conditions, allergies, or health concerns..."></textarea>
      <div id="medical_notes_error" class="text-danger text-sm mt-1 d-none"></div>
    </div>

    <div class="mb-4">
      <label for="birth_certificate" class="form-label file-upload-label">Upload Birth Certificate (Optional)</label>
      <input type="file" id="birth_certificate" name="birth_certificate" class="form-control file-input" accept=".pdf,.jpg,.jpeg,.png" />
      <div class="form-text">Accepted formats: PDF, JPG, JPEG, PNG. Maximum file size: 5MB</div>
    </div>

    <button type="submit" class="btn btn-custom w-100">Add Child</button>
  </form>

  <!-- Display List of Children -->
  <div class="mt-6">
  <h2 class="text-2xl font-semibold mb-3">My Children</h2>

  <!-- Scrollable container -->
  <div class="overflow-x-auto max-h-80 border border-gray-300 rounded">
    <table id="myChildTable" class="table-auto w-full text-left">
      <thead class="bg-gray-200 sticky top-0">
        <tr>
          <th class="px-4 py-2 border">Full Name</th>
          <th class="px-4 py-2 border">Date of Birth</th>
          <th class="px-4 py-2 border">Gender</th>
          <th class="px-4 py-2 border">Relationship</th>
        </tr>
      </thead>
      <tbody id="myChildTableBody">
        <?php
        $guardian_id = $user['id'];
        $child_sql = "SELECT * FROM children WHERE guardian_id = '$guardian_id' ORDER BY created_at DESC";
        $child_result = mysqli_query($conn, $child_sql);

        if(mysqli_num_rows($child_result) > 0){
            while($child = mysqli_fetch_assoc($child_result)){
                echo '<tr class="border-b">';
                echo '<td class="px-4 py-2 border">' . htmlspecialchars($child['child_fullname']) . '</td>';
                echo '<td class="px-4 py-2 border">' . htmlspecialchars($child['date_of_birth']) . '</td>';
                echo '<td class="px-4 py-2 border">' . htmlspecialchars(ucfirst($child['gender'])) . '</td>';
                echo '<td class="px-4 py-2 border">' . htmlspecialchars(ucfirst($child['relationship'])) . '</td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="4" class="text-gray-500 px-4 py-2 border">No children added yet.</td></tr>';
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

</main>

<!-- JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// -------------------
// Validation flags
// -------------------
let isChildNameValid = false;
let isMedicalNotesValid = true; // optional

const childNameInput = document.getElementById("child_full_name");
const childNameError = document.getElementById("child_full_name_error");
childNameInput.addEventListener("input", function(){
  const regex = /^[A-Za-zñÑ\s-]*$/;
  if(!regex.test(this.value)){
    childNameError.textContent = "Name should contain letters only.";
    childNameError.classList.remove("d-none");
    this.value = this.value.replace(/[^A-Za-zñÑ\s-]/g,'');
    isChildNameValid = false;
  } else {
    childNameError.classList.add("d-none");
    isChildNameValid = this.value.trim() !== "";
  }
});

const medicalNotesInput = document.getElementById("medical_notes");
const medicalNotesError = document.getElementById("medical_notes_error");
medicalNotesInput.addEventListener("input", function(){
  this.value = this.value.replace(/[^A-Za-zñÑ\s.,!?'"()-]/g,'');
  if(this.value.length > 300) this.value = this.value.substring(0,300);
  if(this.value.match(/[0-9]/)){
    medicalNotesError.textContent = "Only letters and punctuation are allowed.";
    medicalNotesError.classList.remove("d-none");
    isMedicalNotesValid = false;
  } else {
    medicalNotesError.classList.add("d-none");
    isMedicalNotesValid = true;
  }
});

// Toggle Other Relationship
function toggleOtherRelationshipNote(){
  const rel = document.getElementById("relationship").value;
  document.getElementById("otherRelationshipNote").classList.toggle("hidden", rel !== "Others");
}

// -------------------
// AJAX Submit with SweetAlert
// -------------------
const addChildForm = document.getElementById("addChildForm");
addChildForm.addEventListener("submit", function(e){
  e.preventDefault();

  if(!isChildNameValid || !isMedicalNotesValid){
    Swal.fire("Error", "Please fix validation errors first.", "error");
    return;
  }

  Swal.fire({
    title: "Are you sure you want to save this data?",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Yes, save it",
    cancelButtonText: "No, return to form"
  }).then(result => {
    if(result.isConfirmed){
      const formData = new FormData(addChildForm);
      fetch("../controller/add_child_controller.php", {
        method: "POST",
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if(data.status === "success"){
          Swal.fire({
            icon: "success",
            title: "Child successfully added!",
            timer: 1500,
            showConfirmButton: false
          });

          // Add to table dynamically
          const tableBody = document.getElementById("myChildTableBody");
          const row = `
            <tr class="border-b">
              <td class="px-4 py-2 border">${data.child.fullname}</td>
              <td class="px-4 py-2 border">${data.child.date_of_birth}</td>
              <td class="px-4 py-2 border">${data.child.gender}</td>
              <td class="px-4 py-2 border">${data.child.relationship}</td>
            </tr>
          `;

          tableBody.insertAdjacentHTML("afterbegin", row);

          addChildForm.reset();
          toggleOtherRelationshipNote();
        } else {
          Swal.fire("Error", data.message, "error");
        }
      })
      .catch(err => Swal.fire("Error", "An unexpected error occurred.", "error"));
    }
  });
});
</script>



  <?php include '../components/footer.php'; ?>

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

    // Password toggle functionality
    function togglePassword(fieldId) {
      const field = document.getElementById(fieldId);
      const icon = field.parentElement.querySelector('.password-toggle i');
      const isVisible = field.type === 'text';
      field.type = isVisible ? 'password' : 'text';
      icon.classList.toggle('fa-eye-slash', isVisible);
      icon.classList.toggle('fa-eye', !isVisible);
    }

    // Password form validation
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

    

    // Initialize password requirements on page load
    document.addEventListener('DOMContentLoaded', () => {
      [lengthReq, uppercaseReq, lowercaseReq, numberReq, specialReq].forEach(req => {
        req.classList.add('invalid');
      });
    });
  </script>

  <script>
  // Relationship note toggle
    function toggleOtherRelationshipNote() {
        const select = document.getElementById('relationship');
        const noteDiv = document.getElementById('otherRelationshipNote');
        const noteInput = document.getElementById('relationship_note');
        if (select.value === 'Others') {
            noteDiv.classList.remove('hidden');
            noteInput.required = true;
        } else {
            noteDiv.classList.add('hidden');
            noteInput.required = false;
            noteInput.value = '';
        }
    }
    </script>
    
 <script>
document.addEventListener('DOMContentLoaded', function () {
    const childDob = document.getElementById('child_date_of_birth');
    const childDobError = document.getElementById('child_date_of_birth_error');
    const addChildForm = document.getElementById('addChildForm');

    function getAge(dob) {
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
            age--;
        }
        return age;
    }

    function validateDOB() {
        const dobValue = childDob.value;
        if (!dobValue) {
            childDobError.textContent = "Date of birth is required.";
            childDobError.classList.remove('d-none');
            return false;
        }

        const dob = new Date(dobValue);
        const today = new Date();
        const age = getAge(dob);

        if (dob > today || age < 4 || age > 15) {
            childDobError.textContent = "Child must be between 4 and 15 years old.";
            childDobError.classList.remove('d-none');
            return false;
        }

        childDobError.textContent = '';
        childDobError.classList.add('d-none');
        return true;
    }

    childDob.addEventListener('change', validateDOB);

    addChildForm.addEventListener('submit', function (e) {
        if (!validateDOB()) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Invalid Age',
                text: 'Child must be between 4 and 15 years old.'
            });
        }
    });
});
</script>



</body>
</html>