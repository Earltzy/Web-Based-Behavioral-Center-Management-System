 <?php
 include '../connection/dbconnection.php';
 $token = $_GET['token'];
 $token_hash = hash("sha256",$token);

 

 


 $sql = "SELECT * FROM user
         WHERE reset_token_hash = ?";

 $stmt = $conn -> prepare($sql);
 $stmt->bind_param("s", $token_hash);

 $stmt->execute();
 $result = $stmt->get_result();
 

 $user = $result->fetch_assoc();

 if($user === null){
    die("token not found");
 }

 if(strtotime($user['reset_token_expires_at']) <= time()){
    die("token has expired");
 }






?>
 
 <!DOCTYPE html>
        <html lang="en">
            <head>
                <title>Reset Password</title>
                <?php include '../components/header.php';  ?>
            </head>
            <body>
                <?php include '../components/navbar.php'; ?>
                <div class="flex justify-center items-center pt-24">
                    <div class="w-full max-w-md p-6 bg-white shadow-lg rounded-lg">
                        <img src="../images/Jema.png" alt="Logo" class="mx-auto max-w-[130px] h-auto">
                        <label class="block text-center mt-2 text-2xl font-bold text-black">RESET PASSWORD</label>
                        <form method="POST" action="../controller/reset_change_password_.php"  onsubmit="return validatePasswords(event)">
                            <input type ="hidden" name= "token" value = "<?php echo htmlspecialchars($token) ?>" >
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="password">New Password</label>
                                <div class="relative">
                                    <input type="password" onkeyup="validatePassword()" class="w-full px-4 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 pr-12" id="password" name="new_password" required>
                                    <img src="../images/eye2.png" id="passwordToggle" class="absolute right-3 top-1/2 transform -translate-y-1/2 cursor-pointer w-6 h-6" onclick="togglePassword()">
                                </div>
                            </div>

                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="confirm_password">Confirm New Password</label>
                                <div class="relative">
                                    <input type="password"  class="w-full px-4 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 pr-12" id="confirm_password" name="confirm_new_password" required>
                                    <img src="../images/eye2.png" id="confirmPasswordToggle" class="absolute right-3 top-1/2 transform -translate-y-1/2 cursor-pointer w-6 h-6" onclick="toggleConfirmPassword()">
                                </div>
                            </div>
                            <small id="passwordError"  class="text-[red]"></small>

                            
                            <div class="mt-4 mb-4">
                            <button  type="submit" class="w-full  px-4 py-[10px] bg-[#44525D] text-white rounded-[10px] text-lg hover:bg-[#556673] focus:outline-none">Submit</button>
                            </div>
                        </form>

                    </div>
                </div>
            </body>
        </html> 

        <script>
                function togglePassword() {
                    var passwordInput = document.getElementById("password");
                    var passwordToggle = document.getElementById("passwordToggle");
                    if (passwordInput.type === "password") {
                        passwordInput.type = "text";
                        passwordToggle.src = "../images/eye.png";
                    } else {
                        passwordInput.type = "password";
                        passwordToggle.src = "../images/eye2.png";
                    }
                }

                function toggleConfirmPassword() {
                    var passwordInput = document.getElementById("confirm_password");
                    var passwordToggle = document.getElementById("confirmPasswordToggle");
                    if (passwordInput.type === "password") {
                        passwordInput.type = "text";
                        passwordToggle.src = "../images/eye.png";
                    } else {
                        passwordInput.type = "password";
                        passwordToggle.src = "../images/eye2.png";
                    }
                }

                function validatePasswords(event) {
                    const password = document.getElementById("password").value;
                    const confirmPassword = document.getElementById("confirm_password").value;

                    if (password !== confirmPassword) {
                        event.preventDefault(); // Stop form submission
                        Swal.fire({
                            icon: 'error',
                            title: 'Passwords Do Not Match',
                            text: 'Please make sure both password fields match.',
                            confirmButtonColor: '#3085d6'
                        });
                            
                    }
                    return true;
                }

                function validatePassword() {
                    const password = document.getElementById('password').value;
                    const error = document.getElementById('passwordError');
                    const regex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>])[A-Za-z\d!@#$%^&*(),.?":{}|<>]{8,}$/;
                    
                    if (!regex.test(password)) {
                        error.textContent = "Password must be strong ";
                        return false;
                    }
                    error.textContent = "";  // Clear any previous error message
                    return true;
                }

        </script> 
