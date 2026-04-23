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
    <title>Autism Spectrum Disorder (ASD) - Learn More</title>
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
            <a href="https://www.cdc.gov/ncbddd/autism/facts.html" target="_blank">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    What is Autism Spectrum Disorder (ASD)?
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                Autism Spectrum Disorder (ASD) is a developmental disorder that affects communication, behavior, and social interaction.
                The symptoms and their severity vary significantly across individuals. Early intervention can significantly improve the development of children with ASD.
            </p>
        </div>
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/asd1.jpg" alt="What is ASD" height="400" width="600">
        </div>
    </div>

    <!-- Section 2 -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/asd2.jpg" alt="Signs and Symptoms" height="400" width="600">
        </div>
        <div class="md:w-1/2">
            <a href="https://www.autismspeaks.org/signs-autism" target="_blank">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    Signs & Symptoms
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                Difficulty with communication, including understanding language and expressing oneself.
                Repetitive behaviors such as hand-flapping or restricted interests.
                Challenges with social interaction and forming relationships.
            </p>
        </div>
    </div>

    <!-- Section 3 -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2">
            <a href="https://www.cdc.gov/ncbddd/autism/treatment.html" target="_blank">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    Treatment Options
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                Applied Behavior Analysis (ABA), Speech and language therapy, Occupational therapy, and Social skills training.
            </p>
        </div>
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/asd3.jpg" alt="Treatment Options" height="400" width="600">
        </div>
    </div>

    <!-- Section 4: Resources for Families and Individuals -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <!-- Image -->
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/asd4.jpg" alt="Resources" height="400" width="600" class="rounded-lg shadow-lg">
        </div>

        <!-- Text Content -->
        <div class="md:w-1/2">
            <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1">Resources for Families and Individuals</h1>
            <ul class="resource-links text-animate text-animate-delay-2">
                <li><a href="https://www.autismspeaks.org" target="_blank">Autism Speaks</a> – A leading organization providing resources, support, and advocacy for individuals with autism and their families.</li>
                <li><a href="https://www.autism.org.uk" target="_blank">The National Autistic Society (UK)</a> – Offers support services, educational resources, and guidance on living with ASD.</li>
            </ul>
        </div>
    </div>

    <!-- Section 5: Levels of Autism Spectrum Disorder -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <!-- Text Content -->
        <div class="md:w-1/2">
            <a href="https://www.cdc.gov/ncbddd/autism/facts.html" target="_blank">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    Levels of Autism Spectrum Disorder (ASD)
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                Autism Spectrum Disorder (ASD) is divided into three levels based on the severity of symptoms and the level of support an individual needs:
            </p>
            <ul class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-3">
                <li><a href="https://ascendautism.com/ascend-autism-blog/understanding-autism-level-1/" target="_blank"><strong>Level 1: Requiring Support</strong></a> – Individuals at this level may have difficulties with social communication and may have inflexible behaviors. However, they can function independently with some support and may have a good quality of life.</li>
                <li><a href="https://www.autismspeaks.org/levels-of-autism" target="_blank"><strong>Level 2: Requiring Substantial Support</strong></a> – Individuals at this level have more noticeable difficulties with social interaction and communication. They may engage in repetitive behaviors and need substantial support in daily life.</li>
                <li><a href="https://riseupforautism.com/blog/what-is-level-3-autism" target="_blank"><strong>Level 3: Requiring Very Substantial Support</strong></a> – Individuals at this level have severe impairments in social communication and behavior. They may have significant difficulties with daily functioning and require very substantial support across all areas of life.</li>
            </ul>
        </div>
        <!-- Image -->
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/asd5.jpg" alt="Levels of ASD" height="400" width="600" class="rounded-lg shadow-lg">
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://specialolympicspilipinas.org/blog/important-facts-to-know-about-autism/?" target="_blank" class="section-title text-3xl font-bold text-gray-800 mb-4 text-center block hover:underline clickable-title">
            Statistics in the Philippines
        </a>
        <div class="flex items-center">
            <div class="icon">📊</div>
            <p class="text-lg text-gray-700">
                According to the Autism Society Philippines, about 1 in 100 Filipino children may be diagnosed with Autism Spectrum Disorder. The actual numbers may be higher due to limited diagnosis in rural areas. Awareness and access to early intervention remain vital.
            </p>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://autismpartnershipph.com/en/autism-partnership-success-story-a-mom-with-an-extraordinary-son/?" target="_blank" class="section-title text-3xl font-bold text-gray-800 mb-4 text-center block hover:underline clickable-title">
            Personal Stories
        </a>
        <div class="flex items-center">
            <div class="icon">😊</div>
            <blockquote class="text-lg text-gray-700 italic border-l-4 border-indigo-500 pl-4">
                "With love, perseverance, and the right support, one mother’s journey with her son and ABA therapy proves that hope can lead to incredible breakthroughs."
            </blockquote>
        </div>
    </div>

    <!-- Research Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://pmc.ncbi.nlm.nih.gov/articles/PMC10644740/?" target="_blank" class="section-title text-3xl font-bold text-gray-800 mb-4 text-center block hover:underline clickable-title">
            Ongoing Research in the Philippines
        </a>
        <div class="flex items-center">
            <div class="icon">📚</div>
            <p class="text-lg text-gray-700">
                Ongoing research by universities and medical institutions in the Philippines is delving into the effectiveness of local interventions, the cultural nuances influencing ASD therapy, and the creation of affordable assessment tools. These studies are key to shaping a more inclusive, accessible, and culturally sensitive future for individuals with autism.
            </p>
        </div>
    </div>

    <!-- Strengths Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://www.mastermindbehavior.com/post/strengths-and-abilities-in-autism?" target="_blank" class="section-title text-3xl font-bold text-gray-800 mb-4 text-center block hover:underline clickable-title">
            Focus on Strengths
        </a>
        <div class="flex items-center">
            <div class="icon">💪</div>
            <p class="text-lg text-gray-700">
                Many individuals with ASD demonstrate strengths in memory, attention to detail, visual skills, and logical thinking. Supporting and nurturing these abilities can open doors to careers in fields like tech, art, and design.
            </p>
        </div>
    </div>

    <?php include '../components/footer.php'; ?>
</body>
</html>