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
    <title>Attention-Deficit/Hyperactivity Disorder (ADHD) - Learn More</title>
    <?php include '../components/header.php'; ?>
    <style>
        img {
            transition: transform .4s ease, box-shadow .4s ease;
            border-radius: 8px;
        }
        img:hover {
            transform: scale(1.08);
            box-shadow: 0 10px 20px rgba(0,0,0,.2);
        }
        .clickable-title {
            color:#1e3a8a;
            text-decoration:none;
            cursor:pointer;
        }
        .clickable-title:hover {
            text-decoration:underline;
            color:#44525D;
        }
        .resource-links a {
            font-size:1.2rem;
            color:#007bff;
            text-decoration:none;
        }
        .resource-links a:hover {text-decoration:underline;}
        .text-animate {animation:fadeIn 1s ease-in-out;}
        .text-animate-delay-1 {animation-delay:.1s;}
        .text-animate-delay-2 {animation-delay:.2s;}
        @keyframes fadeIn {from{opacity:0} to{opacity:1}}
        .container {max-width:1200px;margin:0 auto;padding:16px;}
        .section-box {
            background:#f9fafb;
            border:1px solid #e5e7eb;
            border-radius:12px;
            padding:24px;
            margin-top:32px;
            box-shadow:0 4px 12px rgba(0,0,0,.05);
        }
        .icon {font-size:2rem;margin-right:16px;color:#6366f1;}
        .section-title {font-size:2rem;font-weight:600;color:#1f2937;}
    </style>
</head>
<body>
    <?php include $navbar; ?>   <!-- <-- DYNAMIC NAVBAR -->

    <!-- Section 1 -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2">
            <a href="https://www.cdc.gov/adhd/about/?CDC_AAref_Val=https://www.cdc.gov/ncbddd/adhd/facts.html"
               target="_blank" rel="noopener noreferrer">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    What is Attention-Deficit/Hyperactivity Disorder (ADHD)?
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                ADHD is a neurodevelopmental disorder that affects both children and adults. It is characterized by persistent patterns of inattention, hyperactivity, and impulsivity that interfere with functioning or development.
            </p>
        </div>
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/adhd.jpg" alt="What is ADHD" height="400" width="600">
        </div>
    </div>

    <!-- Section 2 -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/adhd2.jpg" alt="Signs and Symptoms" height="400" width="600">
        </div>
        <div class="md:w-1/2">
            <a href="https://www.nhs.uk/conditions/adhd-children-teenagers/" target="_blank" rel="noopener noreferrer">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    Signs & Symptoms
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                Common symptoms include difficulty staying focused, frequent forgetfulness, excessive talking, fidgeting, interrupting others, and trouble organizing tasks or activities.
            </p>
        </div>
    </div>

    <!-- Section 3 -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2">
            <a href="https://www.nhs.uk/conditions/adhd-children-teenagers/" target="_blank" rel="noopener noreferrer">
                <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1 clickable-title">
                    Treatment Options
                </h1>
            </a>
            <p class="text-lg text-gray-700 mb-4 text-animate text-animate-delay-2">
                ADHD can be managed through behavior therapy, medication, educational support, and lifestyle changes. Early diagnosis and intervention can help improve quality of life.
            </p>
        </div>
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/adhd3.jpg" alt="Treatment Options" height="400" width="600">
        </div>
    </div>

    <!-- Section 4: Resources -->
    <div class="container mx-auto px-4 py-16 flex flex-col md:flex-row items-center">
        <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img src="../images/static-resources/adhd4.jpg" alt="Resources" height="400" width="600" class="rounded-lg shadow-lg">
        </div>
        <div class="md:w-1/2">
            <h1 class="text-5xl font-bold text-gray-800 mb-6 text-animate text-animate-delay-1">
                Resources for Families and Individuals
            </h1>
            <ul class="resource-links text-animate text-animate-delay-2 list-disc pl-6">
                <li><a href="https://www.cdc.gov/ncbddd/adhd/facts.html" target="_blank" rel="noopener noreferrer">ADHD Facts - CDC</a> – Offers comprehensive information on ADHD including symptoms, diagnosis, and management.</li>
                <li><a href="https://www.psychiatry.org/patients-families/adhd" target="_blank" rel="noopener noreferrer">American Psychiatric Association – ADHD</a> – Expert guidance and resources for understanding ADHD and managing treatment.</li>
                <li><a href="https://chadd.org/" target="_blank" rel="noopener noreferrer">CHADD</a> – Provides resources, education, and support for individuals with ADHD.</li>
                <li><a href="https://www.additudemag.com/" target="_blank" rel="noopener noreferrer">ADDitude Magazine</a> – A leading resource on ADHD for families, teachers, and healthcare professionals.</li>
                <li><a href="https://www.nimh.nih.gov/health/topics/attention-deficit-hyperactivity-disorder-adhd" target="_blank" rel="noopener noreferrer">NIMH - ADHD Information</a> – A trusted source for research, treatment, and resources on ADHD.</li>
            </ul>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://mariaisquixotic.com/increased-adhd-awareness-filipino-society/" target="_blank" rel="noopener noreferrer">
            <div class="section-title text-center mb-4 clickable-title">Statistics in the Philippines</div>
        </a>
        <div class="flex items-center">
            <div class="icon">📊</div>
            <p class="text-lg text-gray-700">
                "Recent estimates suggest that ADHD affects about 3–7% of Filipino children, with some studies indicating a lower prevalence of 3–5%."
            </p>
        </div>
    </div>

    <!-- Testimonials Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://www.vitalstrats.ph/blog-post/from-struggle-to-strength?" target="_blank" rel="noopener noreferrer">
            <div class="section-title text-center mb-4 clickable-title">Personal Stories</div>
        </a>
        <div class="flex items-center">
            <div class="icon">😊</div>
            <blockquote class="text-lg text-gray-700 italic border-l-4 border-indigo-500 pl-4">
                "From challenges to triumph, Amrei transformed her ADHD into a superpower with the unwavering support of her family. Now an advocate, she empowers others through the ADHD Society of the Philippines..."
            </blockquote>
        </div>
    </div>

    <!-- Research Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://www.herdin.ph/index.php?cid=37233&view=research&utm" target="_blank" rel="noopener noreferrer">
            <div class="section-title text-center mb-4 clickable-title">Ongoing Research in the Philippines</div>
        </a>
        <div class="flex items-center">
            <div class="icon">📚</div>
            <p class="text-lg text-gray-700">
                An insightful study reveals that ADHD affects 8.7% of school-age children in Metro Manila...
            </p>
        </div>
    </div>

    <!-- Strengths Section -->
    <div class="container mx-auto px-4 py-16 section-box">
        <a href="https://pubmed.ncbi.nlm.nih.gov/37032551/" target="_blank" rel="noopener noreferrer">
            <div class="section-title text-center mb-4 clickable-title">Focus on Strengths</div>
        </a>
        <div class="flex items-center">
            <div class="icon">💪</div>
            <p class="text-lg text-gray-700">
                People with ADHD are often highly creative, energetic, and spontaneous...
            </p>
        </div>
    </div>

    <?php include '../components/footer.php'; ?>
</body>
</html>