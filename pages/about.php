<!DOCTYPE html>
<html lang="en">
    <head>
        <title>About</title>
        <?php include '../components/header.php'; ?>
        <style>
            /* Image zoom effect */
            .image-effect {
                transition: transform 0.3s ease, opacity 0.3s ease; /* Smooth transition */
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2); /* Shadow effect */
            }

            .image-zoom:hover {
                transform: scale(1.05); /* Scale up on hover */
                opacity: 0.9; /* Slightly fade on hover */
            }

            /* Text animation */
            .text-animate {
                opacity: 0;
                transform: translateY(20px);
                animation: fadeInUp 1s forwards;
            }

            /* Keyframes for text animation */
            @keyframes fadeInUp {
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            /* Adding delay for sequential animations */
            .text-animate-delay-1 {
                animation-delay: 0.3s;
            }

            .text-animate-delay-2 {
                animation-delay: 0.6s;
            }

            .text-animate-delay-3 {
                animation-delay: 0.9s;
            }

        </style>
    </head>
    <body class="bg-blue-50">
        <?php include '../components/navbar.php'; ?>

        <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1">
                    About Us
                </h1>
                <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                    Our journey began with a simple goal to empower behavioral centers in Cavite with a platform that makes their work easier and more effective. We saw the dedication of these centers, but also the challenges they faced in managing resources and connecting with families. So, we set out to create a web-based platform that streamlines operations, fosters communication, and helps both staff and families stay connected. After months of collaboration and hard work, we created a tool that supports the everyday needs of these centers, enabling them to provide better care and services. Our platform is more than just technology it’s a way to bring the community closer together and make a lasting impact on those who need it most.
                </p>
            </div>
            <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
                <img class="image-effect image-zoom" src="../images/aboutus.jpg" alt="About Us Image" height="400" width="600">
            </div>
        </div>

        <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
                <img class="image-effect image-zoom" src="../images/static-resources/mission.jpg" alt="About Us Image" height="400" width="600">
            </div>
            <div class="md:w-1/2">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1">
                    Mission
                </h1>
                <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                    To develop a user-friendly and efficient web-based platform that streamlines the management of patient data, enhances communication among healthcare providers, and ensures personalized care for individuals at behavioral centers in Cavite. Our system aims to support the optimal development and care of patients with developmental disorders by providing a reliable, accessible, and secure solution for behavioral centers.
                </p>
            </div>
        </div>

        <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
            <div class="md:w-1/2">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1">
                    Vision
                </h1>
                <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                    To be the leading digital solution provider for behavioral health institutions in Cavite, empowering them through innovative technology to deliver accessible, efficient, and high-quality mental health care services.
                </p>
            </div>
            <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
                <img class="image-effect image-zoom" src="../images/static-resources/vision.jpg" alt="About Us Image" height="400" width="600">
            </div>
        </div>

        <?php include '../components/footer.php'; ?>
    </body>
</html>
