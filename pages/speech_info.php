<?php
session_start();

/* -------------------------------------------------
   Decide which navbar to show
   ------------------------------------------------- */
$navbar = '../components/navbar.php';               // default (guest)
if (isset($_SESSION['username'])) {
    $navbar = '../components/navbar_guardian.php'; // logged-in guardian
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Speech and Language Delay - Learn More</title>
    <?php include '../components/header.php'; ?>

    <style>
        img {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            border-radius: 8px;
        }

        img:hover {
            transform: scale(1.08);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .clickable-title {
            color: #1e3a8a;
            text-decoration: none;
            cursor: pointer;
        }

        .clickable-title:hover {
            text-decoration: underline;
            color: #44525D;
        }

        .resource-links a {
            font-size: 1.2rem;
            color: #007bff;
            text-decoration: none;
        }

        .resource-links a:hover {
            text-decoration: underline;
        }

        .text-animate {
            animation: fadeIn 1s ease-in-out;
        }

        .text-animate-delay-1 {
            animation-delay: 0.1s;
        }

        .text-animate-delay-2 {
            animation-delay: 0.2s;
        }

        .text-animate-delay-3 {
            animation-delay: 0.3s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 16px;
        }

        .section-box {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 24px;
            margin-top: 32px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .icon {
            font-size: 2rem;
            margin-right: 16px;
            color: #6366f1;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 600;
            color: #1f2937;
        }
    </style>
</head>
<body>
    <?php include $navbar; ?> <!-- DYNAMIC NAVBAR -->

    <!-- Section 1 -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2">
            <a href="https://familydoctor.org/condition/speech-and-language-delay/?" target="_blank">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    What is Speech and Language Delay?
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                Speech and language delays occur when a child does not develop speech and language abilities at the expected age. These delays can affect how a child communicates, understands others, or forms sentences.
            </p>
        </div>
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/speech1.jpg" alt="What is Speech Delay" height="400" width="600">
        </div>
    </div>

    <!-- Section 2 -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/speech2.jpg" alt="Signs and Symptoms" height="400" width="600">
        </div>
        <div class="md:w-1/2">
            <a href="https://familydoctor.org/condition/speech-and-language-delay/?" target="_blank">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    Signs & Symptoms
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                Delayed babbling, difficulty putting words together, limited vocabulary, and difficulty following directions are common signs of speech and language delay.
            </p>
        </div>
    </div>

    <!-- Section 3 -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2">
            <a href="https://www.sunnydays.com/blog/late-talker-help-speaking?" target="_blank">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    Treatment Options
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                Speech-language therapy, early intervention programs, and regular interaction at home can significantly support children's speech development.
            </p>
        </div>
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/speech3.jpg" alt="Treatment Options" height="400" width="600">
        </div>
    </div>

    <!-- Section 4: Resources for Families and Individuals -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <!-- Image -->
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/speech4.jpg" alt="Resources" height="400" width="600" class="rounded-lg shadow-lg">
        </div>

        <!-- Text Content -->
        <div class="md:w-1/2">
            <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1">Resources for Families and Individuals</h1>
            <ul class="resource-links text-animate text-animate-delay-2">
                <li><a href="https://www.asha.org" target="_blank">American Speech-Language-Hearing Association</a> – Provides resources and guidance for families.</li>
                <li><a href="https://www.nidcd.nih.gov" target="_blank">National Institute on Deafness and Other Communication Disorders</a> – Research and public information on speech/language disorders.</li>
            </ul>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://doh.gov.ph/" target="_blank" class="section-title text-3xl font-bold text-gray-800 mb-4 text-center block hover:underline clickable-title">
            Statistics in the Philippines
        </a>
        <div class="flex items-center">
            <div class="icon">Chart</div>
            <p class="text-lg text-gray-700">
                Based on Department of Health data, speech and language delays are among the top developmental concerns identified during early childhood screening in the Philippines. Awareness and access to early intervention programs remain limited in rural areas.
            </p>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://www.autismspeaks.org/personal-stories" target="_blank" class="section-title text-3xl font-bold text-gray-800 mb-4 text-center block hover:underline clickable-title">
            Personal Stories
        </a>
        <div class="flex items-center">
            <div class="icon">Smile</div>
            <blockquote class="text-lg text-gray-700 italic border-l-4 border-indigo-500 pl-4">
                "My son struggled to form words at age 2. With weekly speech therapy and daily reading time, he began expressing himself confidently. Early help made a huge difference." – Rowena, mom from Cavite.
            </blockquote>
        </div>
    </div>

    <!-- Research Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://www.pchrd.dost.gov.ph" target="_blank" class="section-title text-3xl font-bold text-gray-800 mb-4 text-center block hover:underline clickable-title">
            Ongoing Research in the Philippines
        </a>
        <div class="flex items-center">
            <div class="icon">Book</div>
            <p class="text-lg text-gray-700">
                Local universities are collaborating with speech pathologists to study early detection methods, intervention models tailored to Filipino languages, and the impact of digital tools in therapy.
            </p>
        </div>
    </div>

    <!-- Strengths Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://childmind.org/article/what-are-your-childs-strengths/" target="_blank" class="section-title text-3xl font-bold text-gray-800 mb-4 text-center block hover:underline clickable-title">
            Focus on Strengths
        </a>
        <div class="flex items-center">
            <div class="icon">Muscle</div>
            <p class="text-lg text-gray-700">
                Many children with speech delays have strong non-verbal communication, memory, or visual processing abilities. Recognizing and nurturing these strengths builds confidence and fosters overall development.
            </p>
        </div>
    </div>

    <?php include '../components/footer.php'; ?>
</body>
</html>