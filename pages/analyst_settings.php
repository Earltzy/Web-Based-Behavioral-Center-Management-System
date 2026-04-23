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
        default => 'An unknown error occurred.',
    };
} elseif (isset($_GET['success'])) {
    if ($_GET['success'] === 'password') {
        $success = "Your password has been successfully updated.";
    } elseif ($_GET['success'] === 'profile') {
        $success = "Your profile has been successfully updated.";
    } elseif ($_GET['success'] === 'photo') {
        $success = "Your photo has been successfully uploaded.";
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
    /* Time Availability Styles - Same as Operating Hours */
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

  <?php include '../components/navbar_therapist.php'; ?>

  <main class="container my-5">
    <ul class="flex justify-center mt-20 mb-6 space-x-4" id="settingsTabs" role="tablist">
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
        <button class="nav-link font-bold text-lg text-gray-800 drop-shadow-lg px-4 py-2 rounded-t transition-colors duration-200 bg-[#44525D] text-white hover:bg-[#21C4D7]" id="availability-tab" data-bs-toggle="tab" data-bs-target="#availability" type="button" role="tab">
          Time Availability
        </button>
      </li>
    </ul>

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
            $userFullName = $userFirstName . " " . $userMiddleName . " " . $userLastName;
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
                       src="<?php echo htmlspecialchars($userPhoto); ?>" 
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
            <!-- Right Section: Profile Information -->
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
                      class="absolute top-0 right-0 text-gray-600 hover:text-black text-xl rounded-full font-bold p-2">&times;</button>
              <form id="editProfileForm" action="../controller/edit_therapist_controller.php" method="POST" class="pt-6 px-6 pb-6">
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
                          <input type="date" id="dob" name="dob"
                                class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                                value="<?php echo htmlspecialchars($userDateofbirth); ?>">
                          <span id="dob_error" class="text-red-500 text-xs hidden mt-1"></span>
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
                          <label class="text-sm text-gray-600 block mb-1">Street Address</label>
                          <input type="text" id="street" name="street" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                          <span id="street_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">City</label>
                          <input type="text" id="city" name="city" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                          <span id="city_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">State</label>
                          <input type="text" id="state" name="state" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                          <span id="state_error" class="text-red-500 text-xs hidden mt-1"></span>
                      </div>
                      <div>
                          <label class="text-sm text-gray-600 block mb-1">Postal Code</label>
                          <input type="text" id="postal_code" name="postal_code" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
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

          <input type="file" id="file-upload" class="hidden"/>
          <button onclick="uploadPhoto()" class="hidden">Upload</button>
          <div style="margin-top: 10px;">
              <img id="uploaded-photo" style="display:none; max-width: 300px;" />
          </div>
        </div>
      </div>
     <script>
  const nameRegex = /^[A-Za-z\s\-'.ñÑ]+$/; // letters + spaces, -, ', ., ñ
  const streetCityStateRegex = /^[A-Za-z0-9\s\-'.ñÑ,]+$/; // letters, numbers + spaces + ñ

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
              validate: value => /^[a-zA-Z0-9._%+-]+@gmail\.com$/.test(value),
              error: 'Email must be a valid Gmail address ending with @gmail.com.'
          },
          {
              id: 'mobile_number',
              validate: value => /^09\d{9}$/.test(value),
              error: 'Mobile number must be 11 digits and start with 09.'
          },
          {
              id: 'dob',
              validate: value => {
                  if (!value) return false;
                  const today = new Date();
                  const dob = new Date(value);
                  const age = today.getFullYear() - dob.getFullYear();
                  const m = today.getMonth() - dob.getMonth();
                  if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
                      return age - 1 >= 18;
                  }
                  return age >= 18;
              },
              error: 'You must be at least 18 years old.'
          },
          {
              id: 'street',
              validate: value => streetCityStateRegex.test(value.trim()),
              error: 'Street can only contain letters, numbers, spaces, comma (,), -, \'.'
          },
          {
              id: 'city',
              validate: value => streetCityStateRegex.test(value.trim()),
              error: 'City can only contain letters, numbers, spaces, -, \'.'
          },
          {
              id: 'state',
              validate: value => streetCityStateRegex.test(value.trim()),
              error: 'State can only contain letters, numbers, spaces, -, \'.'
          },
          {
              id: 'postal_code',
              validate: value => /^\d{4}$/.test(value),
              error: 'Postal code must be 4 digits.'
          }
      ];

      // Add input listeners
      fields.forEach(field => {
          const input = document.getElementById(field.id);
          if (!input) return;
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

      // Form submission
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

          // Gender validation
          const gender = document.querySelector('input[name="gender"]:checked');
          const genderError = document.getElementById('gender_error');
          if (!gender) {
              genderError.textContent = 'Please select a gender.';
              genderError.classList.remove('hidden');
              hasError = true;
          } else {
              genderError.textContent = '';
              genderError.classList.add('hidden');
          }

          if (hasError) {
              Swal.fire({
                  icon: 'warning',
                  title: 'Validation Error',
                  text: 'Please correct the errors in the form before submitting.'
              });
              return; // stop submission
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
                      formData.append("user_id", '<?php echo htmlspecialchars($userid); ?>');
                      fetch('../controller/upload_photo_controller.php', {
                          method: 'POST',
                          body: formData,
                      })
                      .then(response => response.text())
                      .then(data => {
                          const uploadedImage = document.getElementById('uploaded-photo');
                          if (data.includes(".jpg") || data.includes(".jpeg") || data.includes(".png")) {
                              uploadedImage.src = `../images/analyst-photos/${data}`;
                              uploadedImage.style.display = 'block';
                              Swal.fire({
                                  icon: 'success',
                                  title: 'Upload Successful!',
                                  text: 'Your photo has been uploaded.',
                                  showConfirmButton: false,
                                  timer: 2000,
                              }).then(() => {
                                  window.location.href = '../pages/analyst_settings.php?success=photo';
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
      </div>

      <!-- Time Availability -->
      <div class="tab-pane fade" id="availability" role="tabpanel">
        <h1 class="mb-4 text-center font-bold text-2xl md:text-3xl text-gray-800">Set Time Availability</h1>
        
        <?php
        // Initialize availability data - frontend only
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $availability_data = [];
        foreach ($days as $day) {
            $availability_data[] = [
                'id' => null,
                'day_of_week' => $day,
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'isActive' => 0
            ];
        }

        // Function to generate time options - same as your center settings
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

        <div class="overflow-x-auto">
            <table id="availabilityTable" class="min-w-full bg-white shadow-md rounded-lg">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">Day of the Week</th>
                        <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">Start Time</th>
                        <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">End Time</th>
                        <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">Active</th>
                        <th class="px-4 py-2 border-b text-left text-sm font-medium text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($availability_data as $hour): ?>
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
                            <td class="px-4 py-2 border-b text-sm">
                                <button class="saveBtn bg-[#44525D] rounded-full text-white px-4 py-1 text-sm hover:bg-[#4A5A66]">Save</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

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

                        const data = {
                            id: id || '',
                            analyst_id: '<?php echo htmlspecialchars($user['id']); ?>',
                            day_of_week,
                            start_time,
                            end_time,
                            isActive
                        };

                        Swal.fire({
                            title: 'Are you sure?',
                            text: 'Do you want to save the availability for ' + day_of_week + '?',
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
                                    text: 'Please wait while we save your availability.',
                                    allowOutsideClick: false,
                                    didOpen: () => Swal.showLoading()
                                });

                                // For demo purposes - store in localStorage
                                // In real implementation, this would be an AJAX call to your backend
                                setTimeout(() => {
                                    Swal.close();
                                    if (!id) {
                                        row.setAttribute('data-id', 'demo_' + Date.now());
                                    }
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Saved!',
                                        text: 'Availability for ' + day_of_week + ' has been saved successfully.',
                                        confirmButtonColor: '#44525D'
                                    });
                                    
                                    // Store in localStorage for demo
                                    const storedData = JSON.parse(localStorage.getItem('analyst_availability') || '{}');
                                    storedData[day_of_week] = data;
                                    localStorage.setItem('analyst_availability', JSON.stringify(storedData));
                                }, 1000);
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

  <!-- Your existing scripts below - ALL REMAIN EXACTLY THE SAME -->
  <script>
document.getElementById('dob').addEventListener('change', function() {
    const dobInput = this;
    const errorElement = document.getElementById('dobError');
    const dobValue = new Date(dobInput.value);
    const today = new Date();
    const yearNow = today.getFullYear();
    const birthYear = dobValue.getFullYear();

    // Calculate age
    let age = yearNow - birthYear;
    const monthDiff = today.getMonth() - dobValue.getMonth();
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dobValue.getDate())) {
        age--;
    }

    // Validation conditions
    if (birthYear >= yearNow || dobValue > today) {
        errorElement.textContent = "Date of birth cannot be the current year or a future date.";
        dobInput.classList.add('is-invalid');
    } else if (age < 18) {
        errorElement.textContent = "Guardian must be at least 18 years old. Please enter a valid date of birth.";
        dobInput.classList.add('is-invalid');
    } else {
        errorElement.textContent = "";
        dobInput.classList.remove('is-invalid');
    }
});
</script>
<script>
document.getElementById('street').addEventListener('input', function() {
    const streetInput = this;
    const errorElement = document.getElementById('streetError');
    const streetValue = streetInput.value.trim();

    // Allow letters, numbers, spaces, and standard punctuation (# . -)
    const validPattern = /^[a-zA-Z0-9\s#.\-]+$/;

    if (streetValue === "") {
        errorElement.textContent = "";
        streetInput.classList.remove('is-invalid');
    } else if (!validPattern.test(streetValue)) {
        errorElement.textContent = "Street address can only contain letters, numbers, and standard punctuation.";
        streetInput.classList.add('is-invalid');
    } else {
        errorElement.textContent = "";
        streetInput.classList.remove('is-invalid');
    }
});
</script>
<script>
document.getElementById('city').addEventListener('input', function() {
    const cityInput = this;
    const errorElement = document.getElementById('cityError');
    const cityValue = cityInput.value.trim();

    // Allow only letters and spaces
    const validPattern = /^[A-Za-z\s]+$/;

    if (cityValue === "") {
        errorElement.textContent = "";
        cityInput.classList.remove('is-invalid');
    } else if (!validPattern.test(cityValue)) {
        errorElement.textContent = "City name can only contain letters.";
        cityInput.classList.add('is-invalid');
    } else {
        errorElement.textContent = "";
        cityInput.classList.remove('is-invalid');
    }
});
</script>
<script>
document.getElementById('state').addEventListener('input', function() {
    const stateInput = this;
    const errorElement = document.getElementById('stateError');
    const stateValue = stateInput.value.trim();

    // Allow only letters and spaces
    const validPattern = /^[A-Za-z\s]+$/;

    if (stateValue === "") {
        errorElement.textContent = "";
        stateInput.classList.remove('is-invalid');
    } else if (!validPattern.test(stateValue)) {
        errorElement.textContent = "State name can only contain letters.";
        stateInput.classList.add('is-invalid');
    } else {
        errorElement.textContent = "";
        stateInput.classList.remove('is-invalid');
    }
});
</script>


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
      const requirements = [document.getElementById('length'), document.getElementById('uppercase'), document.getElementById('lowercase'), document.getElementById('number'), document.getElementById('special')];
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
</body>
</html>