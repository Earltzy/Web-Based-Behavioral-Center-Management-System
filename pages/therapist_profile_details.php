<?php 
    // Fetch user information
    $userEmail       = $user['email'];
    $userProfileId   = $user['profile_id'];
    $user_sql        = "SELECT * FROM user WHERE id = '$userProfileId'";
    $user_result     = mysqli_query($conn, $user_sql);
    $userProfile     = mysqli_fetch_assoc($user_result);

    // Extract user profile details
    $userFirstName   = $user['first_name'];
    $userMiddleName  = $user['middle_name'];
    $userLastName    = $user['last_name'];
    $userFullName    = trim($userFirstName . " " . $userMiddleName . " " . $userLastName);
    $userGender      = $user['gender'];
    $userMobileNumber= $user['mobile_number'];
    $userDateofbirth = $user['date_of_birth'];
    $userPhoto       = !empty($user['photo']) ? "../images/guardians-photos/" . $user['photo'] : "../images/static-resources/no-profile-icon.jpg";

    // Fetch address details
    $addressId       = $user['address_id'];
    $address_sql     = "SELECT * FROM address WHERE id = '$addressId'";
    $address_result  = mysqli_query($conn, $address_sql);
    $address         = mysqli_fetch_assoc($address_result);

    // Extract address details
    $userStreet      = $address['street'] ?? '';
    $userCity        = $address['city'] ?? '';
    $userState       = $address['state'] ?? '';
    $userPostalCode  = $address['postal_code'] ?? '';
?>

<!-- Profile Content -->
<div class="flex flex-col md:flex-row">
    <!-- Left Section: Profile Image -->
    <div class="w-full md:w-1/3 flex justify-center items-center">
        <div class="flex flex-col items-center">
            <div class="p-[5px]">
                <img class="h-[200px] w-[200px] rounded-full border border-black border-opacity-50 object-cover"  
                    src="<?php echo $userPhoto; ?>" 
                    alt="Profile Image">
            </div>
            <div class="p-[5px] h-[30px] w-[160px] border border-gray-500 border-opacity-25 rounded-3 flex justify-center items-center">
                <button onclick="document.getElementById('file-upload').click();" class="text-sm text-gray-700 hover:underline">Upload Photo</button>
                <input type="file" id="file-upload" class="hidden" onchange="uploadPhoto()"/>
            </div>
        </div>
    </div>  

    <!-- Right Section: User Information -->
    <div class="w-full md:w-2/3 text-left p-4 text-black">
        <!-- Edit Button -->
        <div class="flex justify-end mb-6 -mt-6">
            <button onclick="document.getElementById('editModal').classList.remove('hidden')" 
                    class="bg-[#44525D] hover:bg-[#556673] text-white px-4 py-1 rounded-full font-medium">
                Edit Profile
            </button>
        </div>

        <!-- User Info -->
        <div class="mb-6">
            <?php
                $infoFields = [
                    "Full Name"   => $userFullName,
                    "Email"       => $userEmail,
                    "Mobile Number" => $userMobileNumber,
                    "Gender"      => ucfirst($userGender),
                    "Birthdate"   => $userDateofbirth,
                    "Street Name, Building, House No" => $userStreet,
                    "City"        => $userCity,
                    "State"       => $userState,
                    "Postal Code" => $userPostalCode
                ];
                foreach ($infoFields as $label => $value) {
                    echo "
                        <div class='mb-3 pl-6 flex items-center'>
                            <label class='text-sm text-gray-600 block w-1/2 pr-3'>$label</label>
                            <div class='w-1/2 border-b border-gray-300 font-semibold px-3 py-2 text-sm text-gray-700 bg-transparent'>
                                " . htmlspecialchars($value) . "
                            </div>
                        </div>
                    ";
                }
            ?>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div id="editModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg border border-gray-400 w-[926px] max-h-[90vh] p-1 shadow-lg overflow-y-auto relative">
        <!-- Close Button -->
        <button onclick="document.getElementById('editModal').classList.add('hidden')" 
                class="absolute top-0 right-0 text-gray-600 hover:text-black text-xl rounded-full font-bold p-2">
            &times;
        </button>

        <form id="editProfileForm" action="../controller/edit_guardian_controller.php" method="POST" enctype="multipart/form-data" class="pt-6 px-6 pb-6">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($userid); ?>">

            <!-- Modal Header -->
            <div class="flex items-center mb-4 border-b border-gray-300 pb-2">
                <img src="../images/head.png" alt="logo" class="h-6 w-6 mr-2 rounded-full border border-gray-400">
                <h2 class="text-lg font-semibold">Edit Profile</h2>
            </div>

            <!-- Personal Info -->
            <h3 class="font-bold text-gray-700 mb-2">Personal Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-gray-600 block mb-1">First Name</label>
                <input type="text" id="first_name" name="first_name"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                    value="<?php echo htmlspecialchars($userFirstName); ?>">
                <span id="first_name_error" class="text-red-500 text-xs hidden"></span>
            </div>

            <div>
                <label class="text-sm text-gray-600 block mb-1">Middle Name</label>
                <input type="text" id="middle_name" name="middle_name"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                    value="<?php echo htmlspecialchars($userMiddleName); ?>">
                <span id="middle_name_error" class="text-red-500 text-xs hidden"></span>
            </div>

            <div>
                <label class="text-sm text-gray-600 block mb-1">Last Name</label>
                <input type="text" id="last_name" name="last_name"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                    value="<?php echo htmlspecialchars($userLastName); ?>">
                <span id="last_name_error" class="text-red-500 text-xs hidden"></span>
            </div>

            <div>
                <label class="text-sm text-gray-600 block mb-1">Email</label>
                <input type="text" id="email" name="email"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                    value="<?php echo htmlspecialchars($userEmail); ?>">
                <span id="email_error" class="text-red-500 text-xs hidden"></span>
            </div>

            <div>
                <label class="text-sm text-gray-600 block mb-1">Mobile Number</label>
                <input type="text" id="mobile_number" name="mobile_number" maxlength="11"
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm"
                    value="<?php echo htmlspecialchars($userMobileNumber); ?>">
                <span id="mobile_number_error" class="text-red-500 text-xs hidden"></span>
            </div>

                <div>
                    <label class="text-sm text-gray-600 block mb-1">Date of Birth</label>
                    <input type="date" name="date_of_birth" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userDateofbirth); ?>">
                    <span id="date_of_birth_error" class="text-red-500 text-xs hidden"></span>
                </div>
                
                <div class="col-span-2">
                    <label class="text-sm text-gray-600 block mb-1">Gender</label>
                    <div class="flex items-center space-x-4 mt-1">
                        <label class="flex items-center">
                            <input type="radio" value="male" name="gender" class="w-4 h-4" <?php echo $userGender == 'male' ? 'checked' : ''; ?>>
                            <span class="ml-2">Male</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" value="female" name="gender" class="w-4 h-4" <?php echo $userGender == 'female' ? 'checked' : ''; ?>>
                            <span class="ml-2">Female</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Address Section -->
            <h3 class="font-bold text-gray-700 mt-6 mb-2">Address Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm text-gray-600 block mb-1">Street</label>
                    <input type="text" name="street" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userStreet); ?>">
                    <span id="street_error" class="text-red-500 text-xs hidden"></span>
                </div>
                <div>
                    <label class="text-sm text-gray-600 block mb-1">City</label>
                    <input type="text" name="city" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userCity); ?>">
                    <span id="city_error" class="text-red-500 text-xs hidden"></span>
                </div>
                <div>
                    <label class="text-sm text-gray-600 block mb-1">State</label>
                    <input type="text" name="state" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userState); ?>">
                    <span id="state_error" class="text-red-500 text-xs hidden"></span>
                </div>
                <div>
                    <label class="text-sm text-gray-600 block mb-1">Postal Code</label>
                    <input type="text" name="postal_code" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" value="<?php echo htmlspecialchars($userPostalCode); ?>">
                    <span id="postal_code_error" class="text-red-500 text-xs hidden"></span>
                </div>
            </div>

            <!-- Save Button -->
            <div class="flex justify-center mt-6">
                <button type="submit" class="bg-[#44525D] hover:bg-[#556673] text-white px-6 py-2 rounded font-medium">
                    Save
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('success') && urlParams.get('success') == '1') {
            Swal.fire({
                icon: 'success',
                title: 'Profile Updated',
                text: 'Your profile has been successfully updated!',
                confirmButtonColor: '#44525D'
            }).then(() => {
                // Remove the query parameter from the URL
                const newUrl = window.location.origin + window.location.pathname;
                window.history.replaceState({}, document.title, newUrl);
            });
        }
    });
</script>

<input type="file" id="file-upload"  class="hidden"/>
<button onclick="uploadPhoto()" class="hidden">Upload</button>
<div style="margin-top: 10px;">
    <img id="uploaded-photo" style="display:none; max-width: 300px;" />
</div>

<script>
 
 const nameRegex = /^[A-Za-z\s\-'.]+$/; // Allows letters, spaces, hyphens, apostrophes, and dots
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
            validate: value => /^\S+@\S+\.\S+$/.test(value),
            error: 'Invalid email format.'
        },
        {
            id: 'mobile_number',
            validate: value => /^09\d{9}$/.test(value),
            error: 'Mobile number must be 11 digits and start with 09.'
        },
        {
            id: 'date_of_birth',
            validate: value => value.trim() !== '',
            error: 'Date of birth is required.'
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

    // Attach validation handlers to each input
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

    // Form submit handler
    document.getElementById('editProfileForm').addEventListener('submit', function (e) {
        e.preventDefault(); // prevent default form submission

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
        const formData = new FormData();
        formData.append("photo", file); // 'photo' is the key expected by PHP

        fetch('../controller/upload_photo_controller.php', {
            method: 'POST',
            body: formData,
        })
        .then(response => response.text())
        .then(data => {
            const uploadedImage = document.getElementById('uploaded-photo');

            // Basic check if response is a filename (adjust as needed)
            if (data.includes(".jpg") || data.includes(".jpeg") || data.includes(".png")) {
                uploadedImage.src = `../images/guardians-photos/${data}`; // Adjust path as needed
                uploadedImage.style.display = 'block';

                Swal.fire({
                    icon: 'success',
                    title: 'Upload Successful!',
                    text: 'Your photo has been uploaded.',
                    showConfirmButton: false,
                    timer: 2000,
                }).then(() => {
                    window.location.href = '../pages/therapist_view_profile.php';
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
    } else {
        Swal.fire({
            icon: 'warning',
            title: 'No File Selected',
            text: 'Please choose a photo to upload.',
        });
    }
}


</script>