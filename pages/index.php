<?php
session_start();

if (!isset($_SESSION['username'])) { //stoping to direct navigating this page if the session is not set already.
    header('Location: login.php');
    exit();
}


$profileId = $_SESSION['profile_id'];


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home</title>
    <?php include '../components/header.php'; ?>

    <style>
        .btn-learn-more:hover {
            background-color: #5A6F80;
            border-color: #5A6F80;
            color: white;
        }
        .text-end {
            text-align: right; /* Ensure that the button is aligned to the right */
        }
    </style>
</head>
<body>

 
        <?php 

    if ($profileId == "2") {
        // Include navbar for guardian
        include '../components/navbar_guardian.php';
    } else if ($profileId == "3") {
        // Include navbar for center
        include '../components/navbar_center.php';
    } else if ($profileId == "4") {
        // Include navbar for therapist
        include '../components/navbar_therapist.php';
    } else {
        // Default navbar
        include '../components/navbar.php';
    }

        ?>

<style>
    .transition-all {
        transition: all 0.3s ease;
    }
    .hover-lift:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1) !important;
    }
    .btn-learn-more {
        transition: all 0.3s ease;
    }
    .btn-learn-more:hover {
        background-color: #495057 !important; /* Bootstrap gray-700 */
        color: white !important;
        transform: scale(1.05);
    }
    .text-primary {
        color: #0d6efd !important;
    }
</style>

    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="false">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="../images/static-resources/care1.png" class="d-block w-100" alt="slide 1">
            </div>
            <div class="carousel-item">
                <img src="../images/static-resources/care.jpg" class="d-block w-100" alt="slide 2">
            </div>
            <div class="carousel-item">
                <img src="../images/static-resources/care2.png" class="d-block w-100" alt="slide 3">
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- New Section: Common Behavioral Conditions -->
    <section class="container py-5">
    <h2 class="text-center mb-5" data-aos="fade-down">
        <strong>Common Behavioral Conditions We Support</strong>
    </h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">

        <!-- Card 1 -->
        <div class="col" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100 shadow-sm border-0 transition-all hover-lift">
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="card-title text-primary fw-bold">Autism Spectrum Disorder (ASD)</h5>
                    <p class="card-text text-muted flex-grow-1">
                        A developmental disorder that affects communication, behavior, and social interaction.
                    </p>
                    <div class="mt-auto text-end">
                        <a href="asd_info.php"
                           class="btn btn-outline-primary btn-sm btn-learn-more px-3">Learn More</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col" data-aos="fade-up" data-aos-delay="200">
            <div class="card h-100 shadow-sm border-0 transition-all hover-lift">
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="card-title text-primary fw-bold">ADHD</h5>
                    <p class="card-text text-muted flex-grow-1">
                        Characterized by difficulty sustaining attention, impulsivity, and hyperactivity.
                    </p>
                    <div class="mt-auto text-end">
                        <a href="adhd_info.php"
                           class="btn btn-outline-primary btn-sm btn-learn-more px-3">Learn More</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col" data-aos="fade-up" data-aos-delay="300">
            <div class="card h-100 shadow-sm border-0 transition-all hover-lift">
                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="card-title text-primary fw-bold">Speech and Language Delay</h5>
                    <p class="card-text text-muted flex-grow-1">
                        Delayed development in speaking, understanding, or using language appropriately.
                    </p>
                    <div class="mt-auto text-end">
                        <a href="speech_info.php"
                           class="btn btn-outline-primary btn-sm btn-learn-more px-3">Learn More</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>


    <!-- Include the Footer -->
     <?php
        include 'message.php';
        include '../components/footer.php';
     ?>
</body>
</html>