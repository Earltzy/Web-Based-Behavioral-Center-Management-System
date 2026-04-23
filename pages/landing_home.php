<?php 
// session_start();

// if (!isset($_SESSION['username'])) { 
//     header('Location: login.php');
//     exit();
// }

// $profileId = $_SESSION['profileId'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home</title>
    <?php include '../components/header.php'; ?>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        /* General UI Enhancements */
        .btn-learn-more:hover {
            background-color: #5A6F80;
            border-color: #5A6F80;
            color: white;
        }

        .text-end { text-align: right; }

        /* Carousel */
        .carousel-inner img {
            height: 500px;
            object-fit: cover;
        }

        /* ABA Landing Section */
        .aba-landing {
            position: relative;
            background: linear-gradient(135deg, #21C4D7, #5A6F80);
            color: white;
            text-align: center;
            padding: 100px 20px;
            font-family: 'Segoe UI', sans-serif;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            animation: fadeSlideUp 1s ease forwards;
            opacity: 0;
            transform: translateY(50px);
        }

        .aba-landing h1 {
            font-size: 2.5rem;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
        }

        .aba-landing p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            font-weight: 300;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }

        .aba-benefits {
            list-style: none;
            padding: 0;
            margin-bottom: 40px;
            font-weight: 500;
            font-size: 1.1rem;
        }

        .aba-benefits li {
            margin-bottom: 12px;
            position: relative;
            padding-left: 25px;
        }

        .aba-benefits li::before {
            content: "";
            position: absolute;
            left: 0;
            color: #fff;
            font-weight: bold;
        }

        .aba-landing .btn-learn-more {
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 30px;
            border: 2px solid white;
            color: white;
            transition: all 0.3s ease;
        }

        .aba-landing .btn-learn-more:hover {
            background-color: white;
            color: #21C4D7;
            border-color: white;
        }

        @keyframes fadeSlideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Cards for conditions */
        .card {
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        /* Subscription Plans Section */
        .subscription-section {
            background: linear-gradient(180deg, #f9f9f9, #eef3f5);
            padding: 100px 20px;
            text-align: center;
            position: relative;
        }

        .subscription-section h2 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
        }

        .subscription-section p {
            color: #666;
            margin-bottom: 60px;
            font-size: 1.1rem;
        }

        .subscription-card {
            background: white;
            border-radius: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            padding: 40px 25px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
        }

        .subscription-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
        }

        .subscription-card.featured {
            border: 3px solid #21C4D7;
        }

        .badge-popular {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #21C4D7;
            color: white;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 20px;
        }

        .subscription-card h3 {
            font-size: 1.8rem;
            font-weight: bold;
            color: #21C4D7;
            margin-bottom: 10px;
        }

        .subscription-card p.price {
            font-size: 2.2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 25px;
        }

        .subscription-card p.price span {
            font-size: 1rem;
            color: #777;
        }

        .subscription-card p.save-text {
            font-size: 1rem;
            font-weight: 600;
            color: #28a745;
            margin-top: -10px;
            margin-bottom: 20px;
        }

        .subscription-card ul {
            list-style: none;
            padding: 0;
            margin-bottom: 25px;
            text-align: left;
        }

        .subscription-card ul li {
            font-size: 1rem;
            padding: 8px 0;
            color: #555;
        }

        .subscription-card ul li i {
            color: #21C4D7;
            margin-right: 8px;
        }

        .subscription-card .btn {
            background-color: #21C4D7;
            border: none;
            color: white;
            padding: 12px 28px;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .subscription-card .btn:hover {
            background-color: #5A6F80;
        }

        /* Illustration Section */
        .illustration-section {
            padding: 120px 20px;
            background: url('../images/static-resources/illustration.png') center/cover no-repeat;
            text-align: center;
            color: black;
        }

        .illustration-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
        }

        .illustration-section p {
            font-size: 1.2rem;
            text-shadow: 1px 1px 6px rgba(0,0,0,0.4);
        }

        /* Join Modal Button Hover Effects */
        .join-btn {
            transition: all 0.3s ease;
        }

        .join-btn:hover {
            background-color: #343a40 !important;
            border-color: #343a40 !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body>

<?php include '../components/navbar.php'; ?>

<!-- Carousel -->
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

<!-- ABA Landing Section -->
<section class="aba-landing">
    <h1>Focused on ABA: Our Expertise, Our Commitment</h1>
    <p>We specialize exclusively in Applied Behavior Analysis (ABA) for children, delivering focused, effective, and compassionate care tailored to every child's needs.</p>
    <ul class="aba-benefits">
        <li>Evidence-based ABA therapy tailored to each child</li>
        <li>Experienced and compassionate therapists</li>
        <li>Progress tracking and personalized reporting</li>
        <li>Safe, supportive, and nurturing environment for children</li>
    </ul>
    <button type="button" class="btn btn-learn-more" data-bs-toggle="modal" data-bs-target="#joinModal">Get Started</button>
</section>

<!-- Join Modal -->
<div class="modal fade" id="joinModal" tabindex="-1" aria-labelledby="joinModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="joinModalLabel">Join Now</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4" style="background-color: #f8f9fa;">
                <p class="mb-4 fs-5 fw-medium">Please select how you would like to join:</p>
                <div class="d-grid gap-3 mx-3">
                    <a href="../pages/initial_registration.php?type=guardian" class="btn text-white w-100 py-3 fw-semibold join-btn" style="background-color: #44525D; border-color: #44525D; font-size: 1.1rem;">Join as Guardian</a>
                    <a href="../pages/initial_registration.php?type=center" class="btn text-white w-100 py-3 fw-semibold join-btn" style="background-color: #44525D; border-color: #44525D; font-size: 1.1rem;">Join as Center</a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Common Behavioral Conditions -->
<section class="container py-5">
    <h2 class="text-center mb-4"><strong>Common Behavioral Conditions in Children We Support</strong></h2>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Autism Spectrum Disorder (ASD)</h5>
                    <p class="card-text">A developmental disorder affecting communication, behavior, and social interaction in children.</p>
                    <div class="text-end">
                        <a href="asd_info.php" class="btn btn-outline-primary btn-sm btn-learn-more">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Attention-Deficit/Hyperactivity Disorder (ADHD)</h5>
                    <p class="card-text">Characterized by difficulty sustaining attention, impulsivity, and hyperactivity in children.</p>
                    <div class="text-end">
                        <a href="adhd_info.php" class="btn btn-outline-primary btn-sm btn-learn-more">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Speech and Language Delay</h5>
                    <p class="card-text">Delayed development in speaking, understanding, or using language appropriately in children.</p>
                    <div class="text-end">
                        <a href="speech_info.php" class="btn btn-outline-primary btn-sm btn-learn-more">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Subscription Section -->
<!-- <section class="subscription-section">
    <h2>Choose Your Subscription Plan</h2>
    <p>Find the perfect plan for your needs. You can upgrade anytime.</p>

    <div class="container">
        <div class="row justify-content-center g-4"> -->

            

            <!-- Monthly Plan -->
            <!-- <div class="col-md-4 d-flex">
                <div class="subscription-card featured w-100 d-flex flex-column justify-content-between">
                    <div>
                        
                        <h3><i class="bi bi-star-fill me-2"></i>Monthly Plan</h3>
                        <p class="price">₱59 <span>/ month</span></p>
                        <ul>
                            <li><i class="bi bi-check-circle"></i> Access all features</li>
                            <li><i class="bi bi-check-circle"></i> Up to <strong>10 bookings/day</strong></li>
                        </ul>
                    </div>
                    <button class="btn mt-auto" onclick="window.location.href='../pages/login.php'">Subscribe Now</button>
                </div>
            </div> -->

            <!-- Annual Plan -->
            <!-- <div class="col-md-4 d-flex">
                <div class="subscription-card featured w-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge-popular">Most Popular</span>
                        <h3><i class="bi bi-trophy-fill me-2"></i>Annual Plan</h3>
                        <p class="price">₱588 <span>/ year</span></p>
                        <p class="save-text"><i class="bi bi-star-fill me-1"></i>Save ₱120 yearly!</p>
                        <ul>
                            <li><i class="bi bi-check-circle"></i> Access all features</li>
                            <li><i class="bi bi-check-circle"></i> <strong>Unlimited bookings</strong></li>
                        </ul>
                    </div>
                    <button class="btn mt-auto" onclick="window.location.href='../pages/login.php'">Subscribe Annually</button>
                </div>
            </div>

        </div>
    </div>
</section> -->

<!-- Illustration Section -->
<section class="illustration-section">
    <h2>Every Child is Unique</h2>
    <p>We tailor our ABA therapy programs to the individual needs and strengths of each child.</p>
</section>

<!-- Footer -->
<div style="background-color: white;">
    <?php include '../components/footer.php'; ?>
</div>

</body>
 </html>