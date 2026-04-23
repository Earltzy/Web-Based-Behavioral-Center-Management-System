<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <?php include '../components/header.php'; ?>

    <style>
        /* Full-screen faded image background */
        body {
            margin: 0;
            height: 100vh;
            overflow: hidden;
            position: relative;
            font-family: 'Inter', sans-serif;
        }   

        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('../images/bg.jpg') center/cover no-repeat;
            filter: brightness(75%) blur(1px);
            transform: scale(1.1);
            animation: bgZoom 35s ease-in-out infinite alternate;
            z-index: -1;
        }

        /* Smooth zoom/pan animation for image */
        @keyframes bgZoom {
            0% {
                transform: scale(1.1) translate(0, 0);
            }
            25% {
                transform: scale(1.15) translate(-25px, -20px);
            }
            50% {
                transform: scale(1.2) translate(-50px, -30px);
            }
            75% {
                transform: scale(1.17) translate(25px, 20px);
            }
            100% {
                transform: scale(1.1) translate(0, 0);
            }
        }

        /* Login card animations */
        .login-card {
            opacity: 0;
            transform: translateY(30px);
            animation: slideUpFade 1s ease-out forwards;
            background-color: rgba(255, 255, 255, 0.95); /* slightly transparent */
            backdrop-filter: blur(5px);
        }

        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Floating logo */
        .logo {
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        /* Input glow on focus */
        input:focus {
            box-shadow: 0 0 10px rgba(59, 130, 246, 0.5);
            transition: box-shadow 0.3s ease;
        }

        /* Button pulse */
        .login-btn:hover {
            animation: pulse 0.8s ease-in-out;
        }

        @keyframes pulse {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(68, 82, 93, 0.5); }
            70% { transform: scale(1.03); box-shadow: 0 0 0 10px rgba(68, 82, 93, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(68, 82, 93, 0); }
        }

        a:hover {
            transition: color 0.2s ease-in-out;
            color: #1e3a8a;
        }
    </style>
</head>

<body>
    <!-- Animated faded image background -->
    <div class="animated-bg"></div>

    <?php include '../components/navbar.php'; ?>

    <div class="flex justify-center items-center pt-24">
        <div class="login-card w-full max-w-md p-6 shadow-lg rounded-lg">
            <img src="../images/Jema.png" alt="Logo" class="logo mx-auto max-w-[130px] h-auto">
            <label class="block text-center mt-2 text-2xl font-bold text-black">LOGIN</label>
            <form method="POST" action="../controller/login_controller.php">
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="username">Username</label>
                    <input type="text" class="w-full px-4 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" id="username" name="username" required>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="password">Password</label>
                    <div class="relative">
                        <input type="password" class="w-full px-4 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 pr-12" id="password" name="password" required>
                        <img src="../images/eye2.png" id="passwordToggle" class="absolute right-3 top-1/2 transform -translate-y-1/2 cursor-pointer w-6 h-6" onclick="togglePassword()">
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="login-btn w-full py-3 bg-[#44525D] text-white rounded-full text-lg hover:bg-[#556673] focus:outline-none">Login</button>
                    </div>
                </div>
            </form>
            <div class="mt-4 text-center text-sm">
                <p><a href="forgot_password.php" class="text-blue-500 hover:underline">Forgot Password?</a></p>
                <p>Don't have an account? Sign up as a 
                    <a href="../pages/initial_registration.php?type=guardian" class="text-blue-500 hover:underline">Guardian</a> 
                    or a 
                    <a href="../pages/initial_registration.php?type=center" class="text-blue-500 hover:underline">Center</a>.
                </p>
            </div>
        </div>
    </div>

    <!-- password show toggle -->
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
    </script>
</body>
</html>
