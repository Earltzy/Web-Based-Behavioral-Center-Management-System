<?php
session_start();

include '../connection/dbconnection.php';
include '../functions/email_check.php';

$errors = $_SESSION['errors'] ?? [];
$formData = $_SESSION['form_data'] ?? [];
$error = $_SESSION['error'] ?? ''; 
unset($_SESSION['errors']);
unset($_SESSION['form_data']);
unset($_SESSION['error']); 
date_default_timezone_set('Asia/Manila');

$token = $_GET['token'] ?? null;

if (!$token) {
    die("<div style='text-align:center; padding-top:100px; font-family:sans-serif;'><h2>Invalid or missing token.</h2></div>");
}

// 2. Hash the token to compare with DB
$token_hash = hash("sha256", $token);

// 3. Fetch the user based on the hashed token
$sql = "SELECT email, registration_reset_token_expires_at 
        FROM initial_registration 
        WHERE registration_reset_token_hash = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $token_hash);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// 4. Validate token existence
if (!$user) {
    die("<div style='text-align:center; padding-top:100px; font-family:sans-serif;'><h2>Invalid token.</h2></div>");
}

// 5. Validate expiration
if (strtotime($user['registration_reset_token_expires_at']) < time()) {
    die("<div style='text-align:center; padding-top:100px; font-family:sans-serif;'><h2>Token has expired. Please request a new registration link.</h2></div>");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Registration</title>
    
    <!-- Add SweetAlert CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>    
        .registration-wrapper{
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .form-container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            background-color: white;
        }
        .form-header {
            text-align: center;
            font-size: 24px;
            color: black;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .form-control {
            border-radius: 10px;
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            width: 20px;
            height: 20px;
        }
        .error {
            color: red;
            font-size: 14px;
        }

        #footer-reg{
            display: flex;
            justify-content: center;
        }

        /* SweetAlert Z-Index Fix */
        .swal2-container {
            z-index: 10000 !important;
        }

        /* Professional Terms and Conditions Modal Styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(8px);
            z-index: 9999; /* Lower than SweetAlert */
            justify-content: center;
            align-items: center;
            padding: 20px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 20px;
            width: 95%;
            max-width: 1000px; /* Slightly larger for more professional look */
            max-height: 90vh; /* Better height management */
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.4);
            border: 1px solid #e2e8f0;
            transform: scale(0.95);
            animation: slideUp 0.4s ease forwards;
        }

        @keyframes slideUp {
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .modal-header {
            padding: 30px 35px;
            border-bottom: 2px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .modal-title {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 2rem;
            cursor: pointer;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .close-btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }

        .terms-content {
            padding: 35px;
            max-height: 60vh; /* Better content area */
            overflow-y: auto;
            line-height: 1.7;
            color: #4b5563;
            background: white;
            font-size: 1.05rem;
        }

        .terms-content::-webkit-scrollbar {
            width: 8px;
        }

        .terms-content::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }

        .terms-content::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .terms-content::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .welcome-section {
            background: linear-gradient(135deg, #e3f2fd 0%, #bbdefb 100%);
            padding: 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            border-left: 5px solid #2196f3;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.1);
        }

        .welcome-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1565c0;
            margin-bottom: 12px;
        }

        .welcome-text {
            font-size: 1rem;
            color: #475569;
            line-height: 1.6;
            margin: 0;
        }

        .terms-section {
            margin-bottom: 30px;
            padding: 25px;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: white;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            position: relative;
        }

        .terms-section:hover {
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
            border-color: #3498db;
            transform: translateY(-2px);
        }

        .section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title::before {
            content: "▸";
            color: #3498db;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .terms-section p {
            margin-bottom: 12px;
            color: #475569;
        }

        .terms-section ul {
            margin: 12px 0;
            padding-left: 20px;
        }

        .terms-section li {
            margin-bottom: 8px;
            color: #475569;
        }

        .terms-footer {
            padding: 30px 35px;
            border-top: 2px solid #f1f5f9;
            display: flex;
            gap: 20px;
            justify-content: flex-end;
            background: #f8fafc;
            position: sticky;
            bottom: 0;
        }

        .modal-btn {
            padding: 14px 32px;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            min-width: 140px;
            letter-spacing: 0.5px;
        }

        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(107, 114, 128, 0.3);
        }

        .btn-primary {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2980b9 0%, #1f639e 100%);
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(52, 152, 219, 0.5);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-primary:disabled {
            background: #9ca3af;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .required-note {
            text-align: center;
            padding: 15px;
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            margin: 20px 0;
            color: #856404;
            font-weight: 500;
        }

        .scroll-indicator {
            text-align: center;
            padding: 15px;
            background: #e8f5e8;
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            margin: 20px 0;
            color: #2e7d32;
            font-weight: 500;
            position: sticky;
            bottom: 0;
            transition: all 0.3s ease;
        }

        .scroll-indicator.hidden {
            opacity: 0;
            transform: translateY(10px);
        }
    </style>
    
    <title>Home</title>
    <?php include '../components/header.php';  ?>
</head>
<body>
    <?php include '../components/navbar.php'; ?>

    <div class="w-full h-screen flex justify-center items-center p-6">
        <div class="w-full max-w-5xl p-10 bg-white shadow-lg rounded-lg">
            <div class="registration-wrapper">
                <form method="POST" action="../controller/registration_controller.php" id="registrationForm">
                    <input type="hidden" name="agreeTerms" id="agreeTerms" value="0">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    
                    <div>
                        <div class="form-header">
                            <img src="../images/Jema.png" alt="Logo" style="max-width: 130px; height: auto; display: block; margin: 0 auto;">
                            <label class="block text-center mt-2 text-2xl font-bold text-black">GUARDIAN REGISTRATION</label>
                        </div>

                        <div class="form-body">
                            <div class="row">
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="first_name">First Name</label>
                                    <input type="text" class="form-control" name="first_name" id="first_name" value="<?= htmlspecialchars($formData['first_name'] ?? '') ?>" onkeyup="validateFirstName()" required>
                                    <small class="error" id="firstNameError"></small>
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label for="middle_name">Middle Name</label>
                                    <input type="text" class="form-control" name="middle_name" id="middle_name" value="<?= htmlspecialchars($formData['middle_name'] ?? '') ?>" onkeyup="validateMiddleName()" required>
                                    <small class="error" id="middleNameError"></small>
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label for="last_name">Last Name</label>
                                    <input type="text" class="form-control" name="last_name" id="last_name" value="<?= htmlspecialchars($formData['last_name'] ?? '') ?>" onkeyup="validateLastName()" required>
                                    <small class="error" id="lastNameError"></small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="street">Street Name, Building House</label>
                                    <input type="text" class="form-control" name="street" value="<?= htmlspecialchars($formData['street'] ?? '') ?>">
                                </div>
                                <!-- DYNAMIC PROVINCE -->
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="state">Province</label>
                                    <select class="form-select" id="state" name="state" required>
                                        <option value="">Select Province</option>
                                    </select>
                                </div>

                                <!-- DYNAMIC CITY / MUNICIPALITY -->
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="city">City / Municipality</label>
                                    <select class="form-select" id="city" name="city" required>
                                        <option value="">Select City / Municipality</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="gender">Gender</label><br>
                                    <select class="form-select" name="gender" id="gender" required>
                                        <option value="" disabled <?= !isset($formData['gender']) ? 'selected' : '' ?>>Select gender</option>
                                        <option value="male" <?= (isset($formData['gender']) && $formData['gender'] == 'male') ? 'selected' : '' ?>>Male</option>
                                        <option value="female" <?= (isset($formData['gender']) && $formData['gender'] == 'female') ? 'selected' : '' ?>>Female</option>
                                        <option value="other" <?= (isset($formData['gender']) && $formData['gender'] == 'other') ? 'selected' : '' ?>>Other</option>
                                        <option value="rather_not_say" <?= (isset($formData['gender']) && $formData['gender'] == 'rather_not_say') ? 'selected' : '' ?>>Rather not say</option>
                                    </select>
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="postal">Postal</label>
                                    <input type="text" class="form-control" name="postal_code" id="postal" value="<?= htmlspecialchars($formData['postal'] ?? '') ?>" onkeyup="validatePostal()" required>
                                    <small class="error" id="postalError"></small>
                                </div>
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="date_of_birth">Birthdate</label>
                                    <input type="date" class="form-control" name="date_of_birth" id="date_of_birth" value="<?= htmlspecialchars($formData['date_of_birth'] ?? '') ?>" onchange="validateBirthDate()" required>
                                    <small class="error" id="birthDateError"></small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="username">Username</label>
                                    <input type="text" class="form-control" name="username" id="username" value="<?= htmlspecialchars($formData['username'] ?? '') ?>" required>
                                    <small class="error" id="usernameError"><?= $error ?></small>
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label for="email">Email</label>
                                    <input type="text" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" onkeyup="validateEmail()" required readonly>
                                    <small class="error" id="emailError"></small>
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label for="mobile_number">Mobile number</label>
                                    <input type="text" class="form-control" name="mobile_number" id="mobile_number" value="<?= htmlspecialchars($formData['mobile_number'] ?? '') ?>" onkeyup="validateMobileNumber()" required>
                                    <small class="error" id="mobileNumberError"></small> 
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-12 col-md-4 mb-3">
                                    <label for="password">Password</label>
                                    <div class="password-container">
                                        <input type="password" class="form-control" id="password" name="password"
                                            value="<?= htmlspecialchars($formData['password'] ?? '') ?>"
                                            onkeyup="validatePassword()" required>
                                        <img src="../images/eye2.png" class="toggle-password" data-target="password">
                                    </div>

                                    <!-- Password Criteria (initially hidden) -->
                                    <div id="passwordCriteria" class="mt-2" style="display: none; font-size: 0.9rem;">
                                        <div id="length" class="criteria-item">❌ Minimum 8 characters</div>
                                        <div id="uppercase" class="criteria-item">❌ At least one uppercase letter (A–Z)</div>
                                        <div id="lowercase" class="criteria-item">❌ At least one lowercase letter (a–z or ñ)</div>
                                        <div id="number" class="criteria-item">❌ At least one number (0–9)</div>
                                        <div id="special" class="criteria-item">❌ At least one special character (!@#$%^&*)</div>
                                    </div>

                                    <small id="passwordError" class="error text-danger"></small>
                                </div>

                                <div class="col-12 col-md-4 mb-3">
                                    <label for="confirm_password">Confirm Password</label>
                                    <div class="password-container">
                                        <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                                            value="<?= htmlspecialchars($formData['confirm_password'] ?? '') ?>"
                                            onkeyup="validateConfirmPassword()" required>
                                        <img src="../images/eye2.png" class="toggle-password" data-target="confirm_password">
                                    </div>
                                    <small id="confirm_passwordError" class="error text-danger"></small>
                                </div>
                            </div>

                            <div class="d-grid gap-2 mt-4">
                                <button type="button" id="signupBtn" class="w-full px-4 py-[10px] bg-[#44525D] text-white rounded-[10px] text-lg hover:bg-[#556673] focus:outline-none transition-all duration-300 transform hover:scale-[1.02]">Sign up</button>
                            </div>

                            <div id="footer-reg" class="footer-link mt-3">
                                <p>Already have an account? <a href="../pages/login.php" style="color: blue;"> Sign in here </a></p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Professional Terms and Conditions Modal -->
    <div id="termsModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Terms and Conditions Agreement</h2>
                <button class="close-btn" onclick="closeTermsModal()">&times;</button>
            </div>
            
            <div class="terms-content" id="termsContent">
                <div class="welcome-section">
                    <h3 class="welcome-title">Welcome to Majecare</h3>
                    <p class="welcome-text">
                        A web-based platform developed to support behavioral centers through patient management, 
                        progress tracking, and communication among centers, analysts, and guardians.
                    </p>
                </div>

                <div class="required-note">
                    📋 Please read all terms below to complete your registration
                </div>

                <div class="terms-section">
                    <h3 class="section-title">Use of the Platform</h3>
                    <p>Majecare provides tools and services designed to improve communication and record management within behavioral centers. All users including Centers, Analysts, and Guardians must use the platform solely for legitimate and authorized purposes related to behavioral care and management.</p>
                    <p>Users are responsible for providing accurate information and ensuring that all actions taken within their accounts comply with these terms.</p>
                </div>

                <div class="terms-section">
                    <h3 class="section-title">Account Security</h3>
                    <p>Each user is responsible for maintaining the confidentiality of their account credentials. You must not share your password or allow unauthorized access to your account. Any suspected breach or unauthorized use should be reported immediately to your center or the system administrator.</p>
                </div>

                <div class="terms-section">
                    <h3 class="section-title">Data Privacy and Confidentiality</h3>
                    <p>Majecare is committed to protecting your personal data in accordance with the Data Privacy Act of 2012 (Republic Act No. 10173).</p>
                    <p>All personal information, including uploaded documents and records, will be collected and processed only for purposes directly related to behavioral center operations, patient management, and service coordination.</p>
                    <p>Your information will not be disclosed to unauthorized parties unless required by law or with your explicit consent.</p>
                </div>

                <div class="terms-section">
                    <h3 class="section-title">System Availability</h3>
                    <p>Majecare strives to maintain continuous access to the platform. However, occasional downtime may occur due to system maintenance, updates, or unforeseen issues. Majecare shall not be held liable for temporary service interruptions.</p>
                </div>

                <div class="terms-section">
                    <h3 class="section-title">Document Submission</h3>
                    <p>When uploading documents (such as reports, IDs, or progress files), you confirm that:</p>
                    <ul>
                        <li>The documents are accurate and belong to you or your authorized entity.</li>
                        <li>The files do not contain malicious software or inappropriate content.</li>
                    </ul>
                    <p>Uploaded files may be reviewed by authorized staff for verification or record purposes.</p>
                    <p>Majecare reserves the right to remove or restrict access to any uploaded material that violates these guidelines.</p>
                </div>

                <div class="terms-section">
                    <h3 class="section-title">Updates and Modifications</h3>
                    <p>Majecare may update these Terms and Conditions periodically to reflect system improvements or regulatory changes. Continued use of the platform after such updates signifies your acceptance of the revised terms.</p>
                </div>

                <!-- Scroll indicator -->
                <div class="scroll-indicator hidden" id="scrollIndicator">
                    ✨ You've reached the end! You can now agree to the terms.
                </div>
            </div>
            
            <div class="terms-footer">
                <button type="button" class="modal-btn btn-secondary" onclick="closeTermsModal()">Close</button>
                <button type="button" class="modal-btn btn-primary" id="agreeButton" disabled onclick="showConfirmation()">I Agree to All Terms</button>
            </div>
        </div>
    </div>

    <!-- Add SweetAlert JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        // Enhanced Terms and Conditions Functions
        function openTermsModal() {
            console.log("📋 Opening Terms and Conditions modal");
            document.getElementById('termsModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
            
            // Reset agree button state
            document.getElementById('agreeButton').disabled = true;
            
            // Add scroll event listener
            setTimeout(() => {
                const termsContent = document.getElementById('termsContent');
                termsContent.addEventListener('scroll', checkScrollPosition);
                checkScrollPosition(); // Check initial position
            }, 100);
        }

        function closeTermsModal() {
            document.getElementById('termsModal').style.display = 'none';
            document.body.style.overflow = 'auto';
            
            // Remove scroll event listener
            const termsContent = document.getElementById('termsContent');
            termsContent.removeEventListener('scroll', checkScrollPosition);
        }

        function checkScrollPosition() {
            const termsContent = document.getElementById('termsContent');
            const agreeButton = document.getElementById('agreeButton');
            const scrollIndicator = document.getElementById('scrollIndicator');
            
            // Calculate if user has scrolled to bottom (within 50px)
            const isAtBottom = termsContent.scrollHeight - termsContent.scrollTop <= termsContent.clientHeight + 50;
            
            if (isAtBottom) {
                agreeButton.disabled = false;
                scrollIndicator.classList.remove('hidden');
            } else {
                agreeButton.disabled = true;
                scrollIndicator.classList.add('hidden');
            }
        }

        function showConfirmation() {
            // Close the modal first
            closeTermsModal();
            
            // Show confirmation SweetAlert
            Swal.fire({
                title: 'Are you sure?',
                text: 'By clicking "Yes, Create Account", you confirm that you have read, understood, and agree to all the Terms and Conditions. Your account will be created and you will be redirected to the login page.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3498db',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Create Account',
                cancelButtonText: 'No, let me review again',
                reverseButtons: true,
                customClass: {
                    popup: 'animated tada'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Set agree terms value to 1
                    document.getElementById('agreeTerms').value = '1';
                    
                    // Show loading state
                    Swal.fire({
                        title: 'Creating Account...',
                        text: 'Please wait while we create your account.',
                        icon: 'info',
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Submit the form normally (this will trigger the PHP controller)
                    document.getElementById('registrationForm').submit();
                } else {
                    // If user cancels, reopen the terms modal
                    openTermsModal();
                }
            });
        }

        // Enhanced modal interactions
        document.getElementById('termsModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeTermsModal();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeTermsModal();
            }
        });

        // Form validation and modal opening
        document.addEventListener('DOMContentLoaded', function() {
            console.log("✅ Page loaded successfully");
            
            // Get the signup button
            const signupBtn = document.getElementById('signupBtn');
            
            if (signupBtn) {
                console.log("✅ Signup button found");
                
                // Add click event listener
                signupBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    console.log("🎯 SIGNUP BUTTON CLICKED");
                    
                    // Basic form validation before showing terms
                    if (validateForm()) {
                        openTermsModal();
                    } else {
                        Swal.fire({
                            title: 'Form Incomplete',
                            text: 'Please fill in all required fields correctly before proceeding.',
                            icon: 'warning',
                            confirmButtonColor: '#3498db'
                        });
                    }
                });
            } else {
                console.log("❌ Signup button NOT found");
            }
        });

        function validateForm() {
            // Add your form validation logic here
            const requiredFields = [
                'first_name', 'last_name', 'state', 'city', 
                'gender', 'postal', 'date_of_birth', 'username',
                'password', 'confirm_password'
            ];
            
            for (let field of requiredFields) {
                const element = document.getElementById(field);
                if (!element || !element.value.trim()) {
                    // Highlight the empty field
                    element.style.borderColor = 'red';
                    return false;
                } else {
                    element.style.borderColor = '';
                }
            }
            
            // Check if passwords match
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            if (password !== confirmPassword) {
                document.getElementById('confirm_password').style.borderColor = 'red';
                return false;
            } else {
                document.getElementById('confirm_password').style.borderColor = '';
            }
            
            return validatePassword() && validateEmail() && validateMobileNumber();
        }

        // Your existing validation functions
        $(document).ready(function() {
            $('.toggle-password').click(function() {
                let target = $(this).data('target');
                let input = $('#' + target);
                let type = input.attr('type') === 'password' ? 'text' : 'password';
                input.attr('type', type);
                $(this).attr('src', type === 'password' ? '../images/eye2.png' : '../images/eye.png');
            });
        });

        function validatePassword() {
            const password = document.getElementById('password').value.trim();
            const criteriaBox = document.getElementById('passwordCriteria');
            const error = document.getElementById('passwordError');

            if (password.length > 0) {
                criteriaBox.style.display = 'block';
            } else {
                criteriaBox.style.display = 'none';
                error.textContent = "";
                return false;
            }

            const length = password.length >= 8;
            const uppercase = /[A-Z]/.test(password);
            const lowercase = /[a-zñ]/.test(password);
            const number = /\d/.test(password);
            const special = /[!@#$%^&*]/.test(password);

            document.getElementById('length').textContent = (length ? "✅" : "❌") + " Minimum 8 characters";
            document.getElementById('uppercase').textContent = (uppercase ? "✅" : "❌") + " At least one uppercase letter (A–Z)";
            document.getElementById('lowercase').textContent = (lowercase ? "✅" : "❌") + " At least one lowercase letter (a–z or ñ)";
            document.getElementById('number').textContent = (number ? "✅" : "❌") + " At least one number (0–9)";
            document.getElementById('special').textContent = (special ? "✅" : "❌") + " At least one special character (!@#$%^&*)";

            if (length && uppercase && lowercase && number && special) {
                error.textContent = "";
                return true;
            } else {
                error.textContent = "Password must meet all criteria.";
                return false;
            }
        }

        // Add your other validation functions here
        function validateFirstName() {
            const firstName = document.getElementById('first_name').value.trim();
            const error = document.getElementById('firstNameError');
            
            if (firstName === '') {
                error.textContent = 'First name is required';
                return false;
            } else {
                error.textContent = '';
                return true;
            }
        }

        function validateLastName() {
            const lastName = document.getElementById('last_name').value.trim();
            const error = document.getElementById('lastNameError');
            
            if (lastName === '') {
                error.textContent = 'Last name is required';
                return false;
            } else {
                error.textContent = '';
                return true;
            }
        }

        function validateEmail() {
            const email = document.getElementById('email').value.trim();
            const error = document.getElementById('emailError');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            // Email is readonly and pre-filled, so just basic check
            if (email === '') {
                error.textContent = 'Email is required';
                return false;
            } else if (!emailRegex.test(email)) {
                error.textContent = 'Please enter a valid email address';
                return false;
            } else {
                error.textContent = '';
                return true;
            }
        }

        function validateMobileNumber() {
            const mobile = document.getElementById('mobile_number').value.trim();
            const error = document.getElementById('mobileNumberError');
            const mobileRegex = /^09\d{9}$/;
            
            if (mobile === '') {
                error.textContent = 'Mobile number is required';
                return false;
            } else if (!mobileRegex.test(mobile)) {
                error.textContent = 'Please enter a valid Philippine mobile number (09XXXXXXXXX)';
                return false;
            } else {
                error.textContent = '';
                return true;
            }
        }

        function validateConfirmPassword() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const error = document.getElementById('confirm_passwordError');
            
            if (confirmPassword === '') {
                error.textContent = 'Please confirm your password';
                return false;
            } else if (password !== confirmPassword) {
                error.textContent = 'Passwords do not match';
                return false;
            } else {
                error.textContent = '';
                return true;
            }
        }

        // Province/City code
        document.addEventListener("DOMContentLoaded", async () => {
            const provinceSelect = document.getElementById("state");
            const citySelect = document.getElementById("city");

            provinceSelect.innerHTML = '<option value="">Select Province</option>';
            citySelect.innerHTML = '<option value="">Select City / Municipality</option>';

            try {
                const response = await fetch("https://psgc.gitlab.io/api/provinces/");
                const provinces = await response.json();

                provinces.sort((a, b) => a.name.localeCompare(b.name));
                provinces.forEach(province => {
                    const option = document.createElement("option");
                    option.value = province.name;
                    option.textContent = province.name;
                    option.dataset.code = province.code;
                    provinceSelect.appendChild(option);
                });
            } catch (error) {
                console.error("Error loading provinces:", error);
            }

            provinceSelect.addEventListener("change", async function() {
                const selectedProvinceCode = this.options[this.selectedIndex].dataset.code;
                citySelect.innerHTML = '<option value="">Loading cities...</option>';

                if (!selectedProvinceCode) {
                    citySelect.innerHTML = '<option value="">Select City / Municipality</option>';
                    return;
                }

                try {
                    const response = await fetch(`https://psgc.gitlab.io/api/provinces/${selectedProvinceCode}/cities-municipalities/`);
                    const cities = await response.json();

                    citySelect.innerHTML = '<option value="">Select City / Municipality</option>';
                    cities.sort((a, b) => a.name.localeCompare(b.name));

                    cities.forEach(city => {
                        const option = document.createElement("option");
                        option.value = city.name;
                        option.textContent = city.name;
                        citySelect.appendChild(option);
                    });
                } catch (error) {
                    console.error("Error loading cities:", error);
                    citySelect.innerHTML = '<option value="">Failed to load cities.</option>';
                }
            });
        });
    </script>
</body>
</html>