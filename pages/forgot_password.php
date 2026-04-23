<!DOCTYPE html>
    <html lang="en">
        <head>
            <title>Forgot Password</title>
            <?php include '../components/header.php';  ?>
        </head>
        <body>
            <?php include '../components/navbar.php'; ?>
            <div class="flex justify-center items-center pt-24">
                <div class="w-full max-w-md p-6 bg-white shadow-lg rounded-lg">
                    <img src="../images/Jema.png" alt="Logo" class="mx-auto max-w-[130px] h-auto">
                    <label class="block text-center mt-2 text-2xl font-bold text-black">FORGOT PASSWORD</label>
                    <form method="POST" action="../controller/password_reset.php">
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="username">Email</label>
                            <input type="text" class="w-full px-4 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"  name="email" required>
                        </div>
                        <div class="mt-4 mb-4">
                            <button  type="submit" class="w-full  px-4 py-[10px] bg-[#44525D] text-white rounded-[10px] text-lg hover:bg-[#556673] focus:outline-none">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </body>
    </html> 

    

