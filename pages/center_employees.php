<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Therapists</title>
  <?php 
  include '../components/header.php';
  include '../components/navbar_center.php';
  include '../connection/dbconnection.php';
  ?>
  
  <style>
    body {
      margin: 0;
    }
    .error {
      color: #dc2626;
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }

    .radio-group {
      display: flex;
      gap: 1.5rem;
      align-items: center;
    }

    .radio-group input[type="radio"] {
      accent-color: #2563eb;
    }

    .address-group {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 1rem;
    }

    /* Employee Details Modal Styles */
    .clickable-row {
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .clickable-row:hover {
      background-color: #f3f4f6 !important;
    }

    #employeeDetailsModal .modal-content {
      max-width: 800px;
      width: 90%;
    }

    .employee-photo {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #e5e7eb;
    }

    .document-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.75rem;
      border: 1px solid #e5e7eb;
      border-radius: 0.5rem;
      margin-bottom: 0.5rem;
    }

    .document-item:hover {
      background-color: #f9fafb;
    }

    .loading-spinner {
      display: inline-block;
      width: 20px;
      height: 20px;
      border: 3px solid #f3f4f6;
      border-radius: 50%;
      border-top-color: #3b82f6;
      animation: spin 1s ease-in-out infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    /* Added style for the requirements note */
    .requirements-note {
      background-color: #fef3cd;
      border: 1px solid #ffeaa7;
      border-radius: 0.5rem;
      padding: 1rem;
      margin-top: 1rem;
      font-size: 0.875rem;
      color: #856404;
    }
  </style>
</head>
<body class="bg-gray-50 min-h-screen">
  <div class="max-w-7xl mx-auto mt-12 bg-white p-6 rounded-2xl shadow-xl mb-[500px]">

    <div class="flex items-center justify-between mb-6">
      <h1 class="text-3xl font-bold text-gray-800">Behavioral Analyst</h1>
      <button onclick="openAddModalAddTherapist()" class="bg-[#44525D] hover:bg-[#556673] text-white px-4 py-1 rounded-full font-medium">
        + Add Analyst
      </button>
    </div>

    <div class="overflow-x-auto rounded-lg border border-gray-200">
      <table class="min-w-full text-sm text-left">
        <thead class="bg-blue-100 text-blue-900">
          <tr>
            <th class="px-4 py-3 font-semibold">First Name</th>
            <th class="px-4 py-3 font-semibold">Middle Name</th>
            <th class="px-4 py-3 font-semibold">Last Name</th>
            <th class="px-4 py-3 font-semibold">Email</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200" id="employeeTableBody">
          <?php
          $query = "SELECT `id`, `last_name`, `first_name`, `middle_name`, `email`, `center_Id`, `profile_id` FROM `user` WHERE `center_Id` = $centerId AND `profile_id` = 4 ";
          $result = mysqli_query($conn, $query);

          if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                  echo "<tr class='clickable-row' data-employee-id='" . htmlspecialchars($row['id']) . "'>";
                  echo "<td class='border px-2 py-2'>" . htmlspecialchars($row['first_name']) . "</td>";
                  echo "<td class='border px-2 py-2'>" . htmlspecialchars($row['middle_name']) . "</td>";
                  echo "<td class='border px-2 py-2'>" . htmlspecialchars($row['last_name']) . "</td>";
                  echo "<td class='border px-2 py-2'>" . htmlspecialchars($row['email']) . "</td>";
                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='4' class='text-center py-4 text-gray-500'>No Behavioral Analyst found</td></tr>";
          }

          mysqli_close($conn);
          ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Add Analyst Modal -->
  <div id="addModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl w-[700px] max-h-[90vh] p-6 shadow-2xl overflow-y-auto relative animate-fadeIn">
      <button onclick="closeModalAddTherapist()" class="absolute top-3 right-4 text-gray-500 hover:text-black text-2xl font-bold">
        &times;
      </button>

      <h2 class="text-2xl font-semibold text-gray-800 mb-4">Add Analyst</h2>

      <!-- Tabs -->
      <div class="border-b border-gray-200 mb-4 flex space-x-6">
        <button class="tab-btn text-blue-600 border-b-2 border-blue-600 pb-2 font-semibold" data-tab="infoTab">Analyst Information</button>
        <button class="tab-btn text-gray-600 hover:text-blue-600 pb-2 font-semibold" data-tab="requirementsTab">Upload Requirements</button>
      </div>

      <form action="../controller/employee_reg_controller.php" method="POST" enctype="multipart/form-data" id="therapistForm">
        <input type="hidden" name="center_id" value="<?= htmlspecialchars($centerId) ?>">

        <!-- TAB 1 -->
        <div id="infoTab" class="tab-content">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block font-semibold mb-1">First Name</label>
              <input type="text" id="firstName" name="first_name" value="<?= htmlspecialchars($formData['first_name'] ?? '') ?>" 
                     class="w-full border rounded px-3 py-2" oninput="validateFirstName(this)">
              <small class="error" id="firstNameError"></small>
            </div>

            <div>
              <label class="block font-semibold mb-1">Middle Name</label>
              <input type="text" id="middleName" name="middle_name" value="<?= htmlspecialchars($formData['middle_name'] ?? '') ?>" 
                     class="w-full border rounded px-3 py-2" oninput="validateMiddleName(this)">
              <small class="error" id="middleNameError"></small>
            </div>

            <div>
              <label class="block font-semibold mb-1">Last Name</label>
              <input type="text" id="lastName" name="last_name" value="<?= htmlspecialchars($formData['last_name'] ?? '') ?>" 
                     class="w-full border rounded px-3 py-2" oninput="validateLastName(this)">
              <small class="error" id="lastNameError"></small>
            </div>

            <div>
              <label class="block font-semibold mb-1">Gender</label>
              <div class="radio-group">
                <label><input type="radio" name="gender" value="male" <?= (isset($formData['gender']) && $formData['gender'] === 'male') ? 'checked' : '' ?>> Male</label>
                <label><input type="radio" name="gender" value="female" <?= (isset($formData['gender']) && $formData['gender'] === 'female') ? 'checked' : '' ?>> Female</label>
              </div>
              <small class="error" id="genderError"></small>
            </div>

            <div>
              <label class="block font-semibold mb-1">Date of Birth</label>
              <input type="date" id="dob" name="date_of_birth" value="<?= htmlspecialchars($formData['date_of_birth'] ?? '') ?>" 
                     class="w-full border rounded px-3 py-2" onchange="validateDOB(this)">
              <small class="error" id="dobError"></small>
            </div>

            <div>
              <label class="block font-semibold mb-1">Email</label>
              <input type="email" id="email" name="email" value="<?= htmlspecialchars($formData['email'] ?? '') ?>" 
                     class="w-full border rounded px-3 py-2" onblur="validateEmail(this)">
              <small class="error" id="emailError"></small>
            </div>

            <div>
              <label class="block font-semibold mb-1">Mobile Number</label>
              <input type="text" id="mobileNumber" name="mobile_number" value="<?= htmlspecialchars($formData['mobile_number'] ?? '') ?>" 
                     class="w-full border rounded px-3 py-2" oninput="validateMobile(this)">
              <small class="error" id="mobileError"></small>
            </div>
          </div>

          <div class="address-group mt-4">
            <div>
              <label class="block text-sm font-medium mb-1">Street Name, Building</label>
              <input type="text" id="street" name="street" value="<?= htmlspecialchars($formData['street'] ?? '') ?>" 
                     class="w-full border rounded-lg px-3 py-2" oninput="validateStreet(this)">
              <small class="error" id="streetError"></small>
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">City</label>
              <input type="text" id="city" name="city" value="<?= htmlspecialchars($formData['city'] ?? '') ?>" 
                     class="w-full border rounded-lg px-3 py-2" oninput="validateCity(this)">
              <small class="error" id="cityError"></small>
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">State</label>
              <input type="text" id="state" name="state" value="<?= htmlspecialchars($formData['state'] ?? '') ?>" 
                     class="w-full border rounded-lg px-3 py-2" oninput="validateState(this)">
              <small class="error" id="stateError"></small>
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Postal Code</label>
              <input type="text" id="postal_code" name="postal_code" value="<?= htmlspecialchars($formData['postal_code'] ?? '') ?>" 
                     class="w-full border rounded-lg px-3 py-2" oninput="validatePostal(this)">
              <small class="error" id="postalError"></small>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4 mt-4">
            <div>
              <label class="block text-sm font-medium mb-1">Username</label>
              <input type="text" name="username" id="username" value="<?= htmlspecialchars($formData['username'] ?? '') ?>" 
                     class="w-full border rounded-lg px-3 py-2" onblur="validateUsername(this)">
              <small class="error" id="usernameError"></small>
            </div>

            <div class="relative">
              <label class="block text-sm font-medium mb-1">Password</label>
              <input type="password" name="password" id="password" class="w-full border rounded-lg px-3 py-2 pr-10">
              <button type="button" onclick="togglePassword('password', this)" 
                      class="absolute right-3 top-[35px] text-gray-500 hover:text-gray-800">
                <i class="fas fa-eye-slash"></i>
              </button>
              <small class="error" id="passwordError"></small>
            </div>

            <div class="relative">
              <label class="block text-sm font-medium mb-1">Confirm Password</label>
              <input type="password" name="confirm_password" id="confirm_password" class="w-full border rounded-lg px-3 py-2 pr-10">
              <button type="button" onclick="togglePassword('confirm_password', this)" 
                      class="absolute right-3 top-[35px] text-gray-500 hover:text-gray-800">
                <i class="fas fa-eye-slash"></i>
              </button>
              <small class="error" id="confirmPasswordError"></small>
            </div>
          </div>

          <div class="mt-4">
            <label class="block text-sm font-medium mb-1">Upload Photo</label>
            <input type="file" name="photo" accept="image/*" class="w-full border rounded-lg px-3 py-2" onchange="previewPhoto(this)">
            <img id="modalPhotoPreview" class="mt-2 h-24 w-24 object-cover rounded hidden" />
            <small class="error" id="photoError"></small>
          </div>

          <!-- Requirements Note -->
          <div class="requirements-note mt-6">
            <p class="font-medium">📝 Important Note:</p>
            <p>Please proceed to the <strong>"Upload Requirements"</strong> tab to upload the necessary documents. The <strong>Save button</strong> will only appear after uploading all required documents.</p>
          </div>
        </div>

        <!-- TAB 2 -->
        <div id="requirementsTab" class="tab-content hidden">
          <div class="mt-4">
            <label class="block text-sm font-medium mb-1">Upload Certificate (PDF or Image)</label>
            <input type="file" name="certificate" id="certificate" accept=".pdf,.jpg,.jpeg,.png" class="w-full border rounded-lg px-3 py-2 mb-2">
            <small class="error" id="certificateError"></small>
          </div>

          <div class="mt-4">
            <label class="block text-sm font-medium mb-1">Upload Diploma (PDF or Image)</label>
            <input type="file" name="diploma" id="diploma" accept=".pdf,.jpg,.jpeg,.png" class="w-full border rounded-lg px-3 py-2">
            <small class="error" id="diplomaError"></small>
          </div>

          <!-- Save Button -->
          <div class="flex justify-center mt-6">
            <button type="button" onclick="confirmSaveAnalyst()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-medium">
              Save
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Employee Details Modal -->
  <div id="employeeDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl w-[800px] max-h-[90vh] p-6 shadow-2xl overflow-y-auto relative animate-fadeIn">
      <button onclick="closeEmployeeDetailsModal()" class="absolute top-3 right-4 text-gray-500 hover:text-black text-2xl font-bold">
        &times;
      </button>

      <h2 class="text-2xl font-semibold text-gray-800 mb-6">Employee Details</h2>
      
      <div id="employeeDetailsContent">
        <!-- Loading state -->
        <div id="employeeLoading" class="text-center py-8 hidden">
          <div class="loading-spinner mx-auto mb-4"></div>
          <p class="text-gray-600">Loading employee details...</p>
        </div>

        <!-- Error state -->
        <div id="employeeError" class="text-center py-8 hidden">
          <div class="text-red-500 text-4xl mb-4">⚠️</div>
          <p class="text-red-600 font-medium mb-2">Unable to load employee details</p>
          <p class="text-gray-600 mb-4">Please try again later.</p>
          <button onclick="closeEmployeeDetailsModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
            Close
          </button>
        </div>

        <!-- Success state -->
        <div id="employeeSuccess" class="hidden">
          <!-- Profile Section -->
          <div class="flex items-start space-x-6 mb-8">
            <img id="employeePhoto" src="" alt="Employee Photo" class="employee-photo">
            <div class="flex-1">
              <h3 id="employeeName" class="text-xl font-bold text-gray-800 mb-2"></h3>
              <div class="grid grid-cols-2 gap-4 text-sm">
                <div><span class="font-medium">Email:</span> <span id="employeeEmail"></span></div>
                <div><span class="font-medium">Gender:</span> <span id="employeeGender"></span></div>
                <div><span class="font-medium">Date of Birth:</span> <span id="employeeDob"></span></div>
                <div><span class="font-medium">Mobile:</span> <span id="employeeMobile"></span></div>
              </div>
              <div class="mt-3">
                <span class="font-medium">Address:</span> 
                <span id="employeeAddress" class="text-sm"></span>
              </div>
            </div>
          </div>

          <!-- Documents Section -->
        <!-- Documents Section -->
        <div class="border-t pt-6">
      <h4 class="text-lg font-semibold text-gray-800 mb-4">Uploaded Documents</h4>
      
      <div id="employeeDocuments" class="flex space-x-6">
        <!-- Diploma -->
        <div class="flex flex-col items-center bg-white p-4 rounded-lg shadow hover:shadow-lg transition-shadow duration-300">
          <span class="text-sm font-medium mb-2">Diploma</span>
          <img 
            id="employeeDiploma" 
            src="" 
            alt="Employee Diploma"  
            class="w-32 h-32 object-cover border rounded-md"
          >
        </div>

        <!-- Certificate -->
        <div class="flex flex-col items-center bg-white p-4 rounded-lg shadow hover:shadow-lg transition-shadow duration-300">
          <span class="text-sm font-medium mb-2">Certificate</span>
          <img 
            id="employeeCertificate" 
            src="" 
            alt="Employee Certificate"  
            class="w-32 h-32 object-cover border rounded-md"
          >
        </div>
      </div>
    </div>
          <!-- No documents fallback -->
          <div id="noDocuments" class="text-center py-8 text-gray-500 hidden">
            No documents uploaded yet.
          </div>
        </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JavaScript -->
  <script>
    // Tab Switching
    document.querySelectorAll('.tab-btn').forEach(button => {
      button.addEventListener('click', () => {
        const tab = button.dataset.tab;
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('text-blue-600','border-b-2','border-blue-600'));
        document.querySelectorAll('.tab-content').forEach(content => content.classList.add('hidden'));
        button.classList.add('text-blue-600','border-b-2','border-blue-600');
        document.getElementById(tab).classList.remove('hidden');
      });
    });

    function openAddModalAddTherapist() {
      document.getElementById("addModal").classList.remove("hidden");
    }

    function closeModalAddTherapist() {
      document.getElementById("addModal").classList.add("hidden");
    }

    function togglePassword(fieldId, btn) {
      const input = document.getElementById(fieldId);
      const icon = btn.querySelector("i");
      if (input.type === "password") {
        input.type = "text";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      } else {
        input.type = "password";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      }
    }

    function previewPhoto(input) {
      const preview = document.getElementById('modalPhotoPreview');
      const file = input.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
      } else {
        preview.classList.add('hidden');
        preview.src = '';
      }
    }

  // Employee Details Modal Functions
function openEmployeeDetailsModal(employeeId) {
  document.getElementById("employeeDetailsModal").classList.remove("hidden");
  loadEmployeeDetails(employeeId);
}

function closeEmployeeDetailsModal() {
  document.getElementById("employeeDetailsModal").classList.add("hidden");
}

// Make table rows clickable
document.addEventListener('DOMContentLoaded', function () {
  const rows = document.querySelectorAll('.clickable-row');
  rows.forEach(row => {
    row.addEventListener('click', function () {
      const employeeId = this.getAttribute('data-employee-id');
      openEmployeeDetailsModal(employeeId);
    });
  });
});

// ✅ Load employee details via REAL back-end
function loadEmployeeDetails(employeeId) {

  document.getElementById('employeeLoading').classList.remove('hidden');
  document.getElementById('employeeError').classList.add('hidden');
  document.getElementById('employeeSuccess').classList.add('hidden');

  fetch("../controller/employee_details_controller.php?id=" + employeeId)
    .then(response => response.json())
    .then(data => {
      console.log("Backend Response:", data);

      document.getElementById('employeeLoading').classList.add('hidden');

      if (data.status !== "success") {
        document.getElementById('employeeError').classList.remove('hidden');
        return;
      }

      displayEmployeeDetails(data.data);

      document.getElementById('employeeSuccess').classList.remove('hidden');
    })
    .catch(() => {
      document.getElementById('employeeLoading').classList.add('hidden');
      document.getElementById('employeeError').classList.remove('hidden');
    });
}


// ✅ Display employee details
function displayEmployeeDetails(employee) {

  const fullName = `${employee.first_name} ${employee.middle_name ? employee.middle_name + ' ' : ''}${employee.last_name}`;

  document.getElementById('employeeName').textContent = fullName;
  document.getElementById('employeeEmail').textContent = employee.email ?? 'N/A';
  document.getElementById('employeeGender').textContent = employee.gender ?? 'N/A';
  document.getElementById('employeeDob').textContent = employee.date_of_birth ? formatDate(employee.date_of_birth) : 'N/A';
  document.getElementById('employeeMobile').textContent = employee.mobile_number ?? 'N/A';



  const addressParts = [];
  if (employee.street) addressParts.push(employee.street);
  if (employee.city) addressParts.push(employee.city);
  if (employee.state) addressParts.push(employee.state);
  if (employee.postal_code) addressParts.push(employee.postal_code);

  document.getElementById('employeeAddress').textContent =
    addressParts.length > 0 ? addressParts.join(', ') : 'N/A';

  document.getElementById('employeePhoto').src =
    employee.photo && employee.photo !== ""
      ? `../uploads /${employee.photo}`
      : `https://ui-avatars.com/api/?name=${employee.first_name}+${employee.last_name}&background=d1d5db&color=111827`;



       // Diploma and certificate
      const diplomaImg = document.getElementById('employeeDiploma');
      const certificateImg = document.getElementById('employeeCertificate');
      const noDocuments = document.getElementById('noDocuments');

      // Check if paths exist, otherwise use placeholder
      if (employee.diploma && employee.diploma !== "") {
        diplomaImg.src = employee.diploma;
        diplomaImg.classList.remove('hidden');
      } else {
        diplomaImg.src = 'https://via.placeholder.com/150?text=No+Diploma';
      }

      if (employee.certificate && employee.certificate !== "") {
        certificateImg.src = employee.certificate;
        certificateImg.classList.remove('hidden');
      } else {
        certificateImg.src = 'https://via.placeholder.com/150?text=No+Certificate';
      }

      // Show or hide the "No documents" fallback
      if ((!employee.diploma || employee.diploma === "") && (!employee.certificate || employee.certificate === "")) {
        noDocuments.classList.remove('hidden');
      } else {
        noDocuments.classList.add('hidden');
      }
}


// ✅ Display employee documents
function displayEmployeeDocuments(documents) {
  const container = document.getElementById("employeeDocuments");
  const noDocs = document.getElementById("noDocuments");
  container.innerHTML = "";

  if (!documents || documents.length === 0) {
    noDocs.classList.remove("hidden");
    return;
  }

  noDocs.classList.add("hidden");

  documents.forEach(doc => {
    container.innerHTML += `
      <div class="document-item flex justify-between items-center py-2 border-b">
        <span class="font-medium">${doc.document_type}</span>
        <button onclick="viewDocument('../uploads/${doc.file_path}')" 
                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm">
          View
        </button>
      </div>
    `;
  });
}


// ✅ View document handler
function viewDocument(filePath) {
  alert(`This would open: ${filePath}\n\nIn production, this would open the document in a new tab.`);
}

// ✅ Format date to "Month Day, Year"
function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
}


    // Close modal when clicking outside
    document.getElementById('employeeDetailsModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeEmployeeDetailsModal();
      }
    });

    // Validation Functions
    function validateRequiredFields() {
      let valid = true;
      const requiredFields = [
        'firstName','lastName','dob','email','mobileNumber','street','city','state','postal_code','username','password','confirm_password','photo'
      ];
      requiredFields.forEach(id => {
        const input = document.getElementById(id);
        const error = document.getElementById(id + 'Error');
        if (input && error) {
          if (!input.value.trim()) {
            error.textContent = 'This field is required.';
            valid = false;
          } else {
            error.textContent = '';
          }
        }
      });

      const gender = document.querySelector('input[name="gender"]:checked');
      if (!gender) {
        document.getElementById('genderError').textContent = 'Please select gender.';
        valid = false;
      } else {
        document.getElementById('genderError').textContent = '';
      }

      const pass = document.getElementById('password').value;
      const confirm = document.getElementById('confirm_password').value;
      if (pass !== confirm) {
        document.getElementById('confirmPasswordError').textContent = 'Passwords do not match.';
        valid = false;
      }

      return valid;
    }

    function validateFiles(input) {
      const errorElement = document.getElementById(input.id + 'Error');
      errorElement.textContent = '';
      const validExtensions = ['pdf','jpg','jpeg','png'];
      for (const file of input.files) {
        const ext = file.name.split('.').pop().toLowerCase();
        if (!validExtensions.includes(ext)) {
          errorElement.textContent = 'Only PDF, JPG, JPEG, or PNG files are allowed.';
          input.value = '';
          return false;
        }
      }
      return true;
    }

    function confirmSaveAnalyst() {
      const form = document.getElementById('therapistForm');
      const certificate = document.getElementById('certificate');
      const diploma = document.getElementById('diploma');
      const certErr = document.getElementById('certificateError');
      const dipErr = document.getElementById('diplomaError');

      certErr.textContent = '';
      dipErr.textContent = '';

      let valid = validateRequiredFields();

      if (certificate.files.length === 0) {
        certErr.textContent = 'Please upload the certificate before proceeding.';
        valid = false;
      }
      if (diploma.files.length === 0) {
        dipErr.textContent = 'Please upload the diploma before proceeding.';
        valid = false;
      }

      if (!validateFiles(certificate) || !validateFiles(diploma)) valid = false;

      if (!valid) {
        Swal.fire({
          icon: 'error',
          title: 'Please fill in all required fields correctly before saving.',
          confirmButtonColor: '#2563eb'
        });
        return;
      }

      Swal.fire({
        title: 'Are you sure you want to save this?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes',
        cancelButtonText: 'No'
      }).then(result => {
        if (result.isConfirmed) {
          form.submit();
        }
      });
    }

    // Form Validation
    document.addEventListener("DOMContentLoaded", () => {
      const form = document.getElementById("therapistForm");

      form.addEventListener("submit", (e) => {
        let isValid = true;
        document.querySelectorAll(".error").forEach(el => el.remove());

        const requiredFields = [
          "first_name", "last_name", "date_of_birth", "email", "mobile_number",
          "city", "state", "postal_code", "username", "password", "confirm_password"
        ];

        requiredFields.forEach(name => {
          const input = form.querySelector(`[name="${name}"]`);
          if (input && input.value.trim() === "") {
            showError(input, "This field is required.");
            isValid = false;
          }
        });

        const genderChecked = form.querySelectorAll('input[name="gender"]:checked').length > 0;
        if (!genderChecked) {
          const genderGroup = form.querySelector(".radio-group");
          showError(genderGroup, "Please select a gender.");
          isValid = false;
        }

        const email = form.querySelector('[name="email"]');
        if (email.value && !/^\S+@gmail\.com$/.test(email.value)) {
          showError(email, "Only @gmail.com email addresses are allowed.");
          isValid = false;
        }

        const mobile = form.querySelector('[name="mobile_number"]');
        const mobileValue = mobile.value.trim();
        if (mobileValue && !/^(09\d{9}|\+639\d{9})$/.test(mobileValue)) {
          showError(mobile, "Enter a valid Philippine mobile number.");
          isValid = false;
        }

        ["first_name", "middle_name", "last_name"].forEach(nameField => {
          const input = form.querySelector(`[name="${nameField}"]`);
          if (input && /[0-9]/.test(input.value)) {
            showError(input, "This field must not contain numbers.");
            isValid = false;
          }
        });

        if (/[a-zA-Z]/.test(mobileValue)) {
          showError(mobile, "Mobile number must not contain letters.");
          isValid = false;
        }

        const password = form.querySelector('[name="password"]');
        const confirmPassword = form.querySelector('[name="confirm_password"]');
        if (password.value !== confirmPassword.value) {
          showError(confirmPassword, "Passwords do not match.");
          isValid = false;
        }

        if (!isValid) e.preventDefault();
      });

      function showError(element, message) {
        const error = document.createElement("div");
        error.className = "error";
        error.innerText = message;
        element.insertAdjacentElement("afterend", error);
      }

      // Inline Validation Functions
      function showError(id, message) {
        document.getElementById(id).textContent = message;
      }

      function validateFirstName() {
        const value = document.getElementById("firstName").value.trim();
        const regex = /^[A-Za-z]{2,}$/;
        if (!regex.test(value)) {
          showError("firstNameError", "Enter a valid first name (letters only, min 2 chars).");
          return false;
        }
        showError("firstNameError", "");
        return true;
      }

      function validateMiddleName() {
        const value = document.getElementById("middleName").value.trim();
        const regex = /^[A-Za-z]{2,}$/;
        if (value && !regex.test(value)) {
          showError("middleNameError", "Enter a valid middle name (letters only, min 2 chars).");
          return false;
        }
        showError("middleNameError", "");
        return true;
      }

      function validateLastName() {
        const value = document.getElementById("lastName").value.trim();
        const regex = /^[A-Za-z]{2,}$/;
        if (!regex.test(value)) {
          showError("lastNameError", "Enter a valid last name (letters only, min 2 chars).");
          return false;
        }
        showError("lastNameError", "");
        return true;
      }

      function validateGender() {
        const checked = document.querySelectorAll('input[name="gender"]:checked').length > 0;
        if (!checked) {
          showError("genderError", "Please select a gender.");
          return false;
        }
        showError("genderError", "");
        return true;
      }

      function validateDOB() {
        const value = document.getElementById("dob").value;
        if (!value) {
          showError("dobError", "Please select your date of birth.");
          return false;
        }
        const dob = new Date(value);
        const today = new Date();
        
        // Calculate age
        const age = today.getFullYear() - dob.getFullYear();
        const monthDiff = today.getMonth() - dob.getMonth();
        const dayDiff = today.getDate() - dob.getDate();
        
        // Check if user is at least 18 years old
        const isAdult = age > 18 || (age === 18 && monthDiff > 0) || (age === 18 && monthDiff === 0 && dayDiff >= 0);
        
        if (!isAdult) {
          showError("dobError", "You must be at least 18 years old.");
          return false;
        }
        
        if (dob >= today) {
          showError("dobError", "Date of birth must be in the past.");
          return false;
        }
        showError("dobError", "");
        return true;
      }

      function validateStreet() {
        const value = document.getElementById("street").value.trim();
        if (value.length < 3) {
          showError("streetError", "Street name must be at least 3 characters.");
          return false;
        }
        showError("streetError", "");
        return true;
      }

      function validateCity() {
        const value = document.getElementById("city").value.trim();
        const regex = /^[A-Za-zñÑ\s]+$/;
        if (!regex.test(value) || value.length < 2) {
          showError("cityError", "Enter a valid city name (letters only, min 2 chars).");
          return false;
        }
        showError("cityError", "");
        return true;
      }

      function validateState() {
        const value = document.getElementById("state").value.trim();
        const regex = /^[A-Za-z\s]+$/;
        if (!regex.test(value) || value.length < 2) {
          showError("stateError", "Enter a valid state name (letters only, min 2 chars).");
          return false;
        }
        showError("stateError", "");
        return true;
      }

      function validatePostal() {
        const value = document.querySelector("[name='postal_code']").value.trim();
        const regex = /^[0-9]{4}$/;
        if (!regex.test(value)) {
          showError("postalError", "Postal code must be 4 digits.");
          return false;
        }
        showError("postalError", "");
        return true;
      }

      function validateMobile() {
        const value = document.getElementById("mobileNumber").value.trim();
        const regex = /^(09\d{9}|\+639\d{9})$/;
        if (!regex.test(value)) {
          showError("mobileError", "Enter a valid PH mobile number (09XXXXXXXXX or +639XXXXXXXXX).");
          return false;
        }
        showError("mobileError", "");
        return true;
      }

      function validateEmail() {
        const value = document.getElementById("email").value.trim();
        const regex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
        if (!regex.test(value)) {
          showError("emailError", "Only @gmail.com email addresses are allowed.");
          return false;
        }
        // AJAX uniqueness check (requires jQuery)
        $.post("../functions/email_check.php", { email: value }, function(resp) {
          if (resp === "taken") {
            showError("emailError", "This email is already taken.");
          }
        });
        showError("emailError", "");
        return true;
      }

      function validateUsername() {
        const value = document.getElementById("username").value.trim();
        const regex = /^[A-Za-z0-9_]{5,}$/;
        if (!regex.test(value)) {
          showError("usernameError", "Min 5 chars: letters, numbers, underscore.");
          return false;
        }
        // AJAX uniqueness check (requires jQuery)
        $.post("../connection/check_username.php", { username: value }, function(resp) {
          if (resp === "taken") {
            showError("usernameError", "This username is already taken.");
          }
        });
        showError("usernameError", "");
        return true;
      }

      function validatePassword() {
        const value = document.getElementById("password").value;
        const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;
        if (!regex.test(value)) {
          showError("passwordError", "Password must be 8+ chars with upper, lower, number, special.");
          return false;
        }
        showError("passwordError", "");
        return true;
      }

      function validateConfirmPassword() {
        const pass = document.getElementById("password").value;
        const confirm = document.getElementById("confirm_password").value;
        if (confirm !== pass) {
          showError("confirmPasswordError", "Passwords do not match.");
          return false;
        }
        showError("confirmPasswordError", "");
        return true;
      }

      // Attach live validation
      document.getElementById("firstName").addEventListener("input", validateFirstName);
      document.getElementById("middleName").addEventListener("input", validateMiddleName);
      document.getElementById("lastName").addEventListener("input", validateLastName);
      document.querySelectorAll("input[name='gender']").forEach(el => el.addEventListener("change", validateGender));
      document.getElementById("dob").addEventListener("change", validateDOB);
      document.getElementById("street").addEventListener("input", validateStreet);
      document.getElementById("city").addEventListener("input", validateCity);
      document.getElementById("state").addEventListener("input", validateState);
      document.querySelector("[name='postal_code']").addEventListener("input", validatePostal);
      document.getElementById("mobileNumber").addEventListener("input", validateMobile);
      document.getElementById("email").addEventListener("blur", validateEmail);
      document.getElementById("username").addEventListener("blur", validateUsername);
      document.getElementById("password").addEventListener("input", validatePassword);
      document.getElementById("confirm_password").addEventListener("input", validateConfirmPassword);

      // Final check on submit
      form.addEventListener("submit", (e) => {
        if (
          !validateFirstName() ||
          !validateMiddleName() ||
          !validateLastName() ||
          !validateGender() ||
          !validateDOB() ||
          !validateStreet() ||         
          !validateCity() ||           
          !validateState() ||          
          !validatePostal() ||
          !validateMobile() ||
          !validateEmail() ||
          !validateUsername() ||
          !validatePassword() ||
          !validateConfirmPassword()
        ) {
          e.preventDefault();
        }
      });
    });
  </script>
  <?php
        include 'message.php';
        include '../components/footer.php';
         
      ?>
</body>         
</html>
