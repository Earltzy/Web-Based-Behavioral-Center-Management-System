<?php
//Check email if exisiting
if (isset($_GET['check_email'])) {
    include '../connection/dbconnection.php';

    $email = $_GET['check_email'];

    $stmt = $conn->prepare("SELECT id FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    echo json_encode(['exists' => $stmt->num_rows > 0]);
    exit;
}
$type = $_GET['type'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo ucfirst($type); ?> Registration</title> <!-- Dynamic title -->
    <?php include '../components/header.php'; ?>
</head>
<body>
    <?php include '../components/navbar.php'; ?>
    <div class="flex justify-center items-center pt-24">
        <div class="w-full max-w-md p-6 bg-white shadow-lg rounded-lg">
            <img src="../images/Jema.png" alt="Logo" class="mx-auto max-w-[130px] h-auto">
            <label class="block text-center mt-2 text-2xl font-bold text-black">Let's Get Started!</label>

            <form method="POST" action="../controller/initial_registration_controller.php" onsubmit="return finalValidation()">
                <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2" for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" 
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" 
                        onkeyup="validateEmail()" 
                        required
                    >
                    <small class="error text-red-500 text-sm" id="emailError"></small>
                </div>

                <div class="mt-4 mb-4">
                    <button type="submit" class="w-full px-4 py-[10px] bg-[#44525D] text-white rounded-[10px] text-lg hover:bg-[#556673] focus:outline-none">Submit</button>
                </div>
            </form>
        </div>
    </div>

<script>
function validateEmail() {
    const emailField = document.getElementById("email");
    const emailError = document.getElementById("emailError");
    const emailValue = emailField.value.trim();

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (emailValue === "") {
        emailError.textContent = "Email is required.";
        emailField.classList.add("border-red-500");
        return false;
    } else if (!emailPattern.test(emailValue)) {
        emailError.textContent = "Please enter a valid email address.";
        emailField.classList.add("border-red-500");
        return false;
    } else {
        // AJAX check for email existence
        fetch(`?check_email=${encodeURIComponent(emailValue)}`)
            .then(res => res.json())
            .then(data => {
                if (data.exists) {
                    emailError.textContent = "This email is already registered.";
                    emailField.classList.add("border-red-500");
                    emailField.classList.remove("border-green-500");
                } else {
                    emailError.textContent = "";
                    emailField.classList.remove("border-red-500");
                    emailField.classList.add("border-green-500");
                }
            });
        return true;
    }
}

function finalValidation() {
    const emailError = document.getElementById("emailError");
    if (emailError.textContent !== "") {
        return false;
    }
    return true;
}
</script>
</body>
</html>
