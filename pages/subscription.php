<?php
// session_start();
include '../connection/dbconnection.php';

$isSubscribed = false;
if (isset($_SESSION['id'])) {
    $userId = $_SESSION['id'];
    
    // Select subscription details along with the isPaid field
    $stmt = $conn->prepare("SELECT isPaid FROM subscriptions WHERE user_id = ? AND end_date >= CURDATE()");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // Check if the user has an active and paid subscription
    if ($result->num_rows > 0) {
        $subscription = $result->fetch_assoc();
        $isSubscribed = $subscription['isPaid'] == 1;
    } else {
        $isSubscribed = false;
    }
}
?>

<?php if (!$isSubscribed): ?>
<!-- Subscription Banner -->
<div id="subscriptionBanner" class="subscription-banner" style="background: linear-gradient(135deg, #21C4D7, #5A6F80); color: white; padding: 12px 0; text-align: center; position: relative;">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8 text-start">
                <h6 class="mb-1" style="font-weight: 600; font-size: 0.95rem;">
                    Upgrade to unlock unlimited bookings
                </h6>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex align-items-center justify-content-end gap-2">
                    <button onclick="openModal()" class="btn btn-light btn-sm" style="border-radius: 15px; font-weight: 600; font-size: 0.8rem; padding: 4px 12px;">
                        Learn More
                    </button>
                    <button onclick="closeBanner()" class="btn btn-sm text-white" style="background: none; border: none; font-size: 1rem; padding: 0 6px;">
                        &times;
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Popup Subscription Modal - Shows on page load -->
<div id="popupSubscriptionModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="backdrop-filter: blur(5px);">
    <div class="bg-white rounded-xl p-4 w-11/12 max-w-sm relative shadow-2xl" style="border: 2px solid #21C4D7;">
        <!-- Close Button -->
        <button onclick="closePopupModal()" class="absolute top-2 right-2 text-gray-500 hover:text-red-600 transition-colors duration-200" style="background: none; border: none; font-size: 1.3rem; cursor: pointer; width: 25px; height: 25px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
            &times;
        </button>
        
        <!-- Header -->
        <div class="text-center mb-3">
            <h2 class="text-xl font-bold mb-1" style="color: #21C4D7;">
                Upgrade Your Plan
            </h2>
            <p class="text-gray-600 text-xs">Find the perfect plan for your needs. You can upgrade anytime.</p>
        </div>

        <!-- Plans Container -->
        <div class="space-y-3">
            <!-- Monthly Plan -->
            <div class="subscription-plan-card rounded-lg p-3 text-center border border-gray-200 hover:border-[#21C4D7] transition-all duration-200">
                <div class="plan-header mb-2">
                    <h3 class="font-bold text-base mb-1" style="color: #21C4D7;">
                        Monthly Plan
                    </h3>
                    <p class="text-lg font-bold text-gray-800">₱59 <span class="text-xs text-gray-600 font-normal">/ month</span></p>
                </div>
                
                <ul class="text-left mb-2 space-y-1">
                    <li class="flex items-center text-xs text-gray-700">
                        Access all features
                    </li>
                    <li class="flex items-center text-xs text-gray-700">
                        Up to 10 bookings/day
                    </li>
                </ul>
                
                <button onclick="subscribe('monthly')" class="w-full py-1 rounded-lg font-semibold text-white text-xs transition-all duration-200 hover:shadow" style="background: linear-gradient(135deg, #21C4D7, #5A6F80);">
                    Subscribe Monthly
                </button>
            </div>

            <!-- Annual Plan -->
            <div class="subscription-plan-card rounded-lg p-3 text-center border border-[#21C4D7] relative" style="background: linear-gradient(135deg, #f8fdff, #f0f9ff);">
                <!-- Popular Badge -->
                <div class="absolute -top-2 left-1/2 transform -translate-x-1/2">
                    <span class="bg-[#21C4D7] text-white text-xs font-bold px-2 py-1 rounded-full shadow" style="font-size: 0.6rem;">
                        Most Popular
                    </span>
                </div>
                
                <div class="plan-header mb-2">
                    <h3 class="font-bold text-base mb-1" style="color: #21C4D7;">
                        Annual Plan
                    </h3>
                    <p class="text-lg font-bold text-gray-800">₱588 <span class="text-xs text-gray-600 font-normal">/ year</span></p>
                    <p class="text-green-600 text-xs font-semibold mt-1">
                        Save ₱120 yearly!
                    </p>
                </div>
                
                <ul class="text-left mb-2 space-y-1">
                    <li class="flex items-center text-xs text-gray-700">
                        Access all features
                    </li>
                    <li class="flex items-center text-xs text-gray-700">
                        Unlimited bookings
                    </li>
                </ul>
                
                <button onclick="subscribe('annually')" class="w-full py-1 rounded-lg font-semibold text-white text-xs transition-all duration-200 hover:shadow transform hover:scale-105" style="background: linear-gradient(135deg, #21C4D7, #5A6F80);">
                    Subscribe Annually
                </button>
            </div>
        </div>

        <!-- Free Account Note -->
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-2 mt-3">
            <p class="text-gray-600 text-xs text-center">
                <strong>Free Account:</strong> Limited to 5 bookings per day
            </p>
        </div>
    </div>
</div>

<!-- Floating Star Button with Upgrade Text (HIDDEN VIA CSS) -->
<div id="floatingStarBtn" style="position: fixed; top: 100px; right: 20px; background: linear-gradient(135deg, #21C4D7, #5A6F80); color: white; width: 55px; height: 55px; border-radius: 50%; box-shadow: 0 4px 12px rgba(33, 196, 215, 0.4); cursor: pointer; display: flex; flex-direction: column; justify-content: center; align-items: center; z-index: 1000; transition: all 0.3s ease;">
    <i class="bi bi-star-fill" style="font-size: 1.1rem;"></i>
    <span style="font-size: 0.5rem; font-weight: 600; margin-top: 2px;">UPGRADE</span>
</div>

<script>
const banner = document.getElementById('subscriptionBanner');
const popupModal = document.getElementById('popupSubscriptionModal');
const floatingBtn = document.getElementById('floatingStarBtn');

// Show banner and modal on page load
function showOnPageLoad() {
    if (banner) {
        banner.style.display = 'block';
    }
    if (popupModal) {
        popupModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closeBanner() {
    if (banner) {
        banner.style.display = 'none';
    }
}

function openModal() {
    if (popupModal) {
        popupModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }
}

function closePopupModal() {
    if (popupModal) {
        popupModal.style.display = 'none';
        document.body.style.overflow = 'auto';
    }
}

// Initialize on page load
window.onload = function () {
    showOnPageLoad();
    checkSubscriptionStatus();
};

// Open modal when floating star is clicked
floatingBtn.addEventListener('click', openModal);

// Close modal when clicking outside or on X button
popupModal.addEventListener('click', (e) => {
    if (e.target === popupModal) {
        closePopupModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closePopupModal();
    }
});

// Draggable floating star functionality
let isDragging = false;
let currentX;
let currentY;
let initialX;
let initialY;
let xOffset = 0;
let yOffset = 0;

floatingBtn.addEventListener('mousedown', dragStart);
floatingBtn.addEventListener('touchstart', dragStart);
document.addEventListener('mousemove', drag);
document.addEventListener('touchmove', drag);
document.addEventListener('mouseup', dragEnd);
document.addEventListener('touchend', dragEnd);

function dragStart(e) {
    if (e.type === 'touchstart') {
        initialX = e.touches[0].clientX - xOffset;
        initialY = e.touches[0].clientY - yOffset;
    } else {
        initialX = e.clientX - xOffset;
        initialY = e.clientY - yOffset;
    }

    if (e.target === floatingBtn || e.target.closest('#floatingStarBtn')) {
        isDragging = true;
        floatingBtn.style.transition = 'none';
        floatingBtn.style.cursor = 'grabbing';
    }
}

function drag(e) {
    if (isDragging) {
        e.preventDefault();
        
        if (e.type === 'touchmove') {
            currentX = e.touches[0].clientX - initialX;
            currentY = e.touches[0].clientY - initialY;
        } else {
            currentX = e.clientX - initialX;
            currentY = e.clientY - initialY;
        }

        xOffset = currentX;
        yOffset = currentY;

        setTranslate(currentX, currentY, floatingBtn);
    }
}

function setTranslate(xPos, yPos, el) {
    const maxX = window.innerWidth - el.offsetWidth;
    const maxY = window.innerHeight - el.offsetHeight;
    
    // Constrain within viewport
    xPos = Math.max(0, Math.min(xPos, maxX));
    yPos = Math.max(0, Math.min(yPos, maxY));
    
    el.style.transform = `translate3d(${xPos}px, ${yPos}px, 0)`;
}

function dragEnd() {
    if (isDragging) {
        initialX = currentX;
        initialY = currentY;
        isDragging = false;
        floatingBtn.style.transition = 'all 0.3s ease';
        floatingBtn.style.cursor = 'pointer';
    }
}

// Your existing backend functions remain the same
function subscribe(plan) {
    fetch('../controller/subscription_controller.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'plan=' + encodeURIComponent(plan)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const amount = data.amount;
            const startDate = data.start_date;
            const endDate = data.end_date;
            const userPlan = data.plan;
            const subscriptionId = data.id;

            const guardianId = 'yourGuardianId';
            const centerId = 'yourCenterId';
            const appointmentType = 'yourAppointmentType';
            const paymentMethod = 'yourPaymentMethod';

            window.location.href = `../controller/subscription_payment_controller.php?guardianId=${guardianId}&centerId=${centerId}&appointmentType=${appointmentType}&paymentMethod=${paymentMethod}&amount=${amount}&start_date=${startDate}&end_date=${endDate}&plan=${userPlan}&subscriptionId=${subscriptionId}`;
        }
    })
    .catch(err => {
        alert('Subscription failed: ' + err.message);
    });
}

function checkSubscriptionStatus() {
    fetch('../controller/subscription_controller.php', { method: 'GET' })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            banner.style.display = 'none';
            popupModal.style.display = 'none';
            floatingBtn.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
    })
    .catch(() => {
        // Keep banner and button visible if check fails
    });
}
</script>

<style>
.subscription-plan-card {
    transition: all 0.3s ease;
}

.subscription-plan-card:hover {
    transform: translateY(-2px);
}

/* Smooth animations */
#floatingStarBtn:hover {
    transform: translate3d(0, -2px, 0) scale(1.05);
    box-shadow: 0 6px 20px rgba(33, 196, 215, 0.5);
}

/* HIDE THE FLOATING STAR BUTTON */
#floatingStarBtn {
    display: none !important;
}

/* Responsive design */
@media (max-width: 768px) {
    #subscriptionBanner .col-md-8 h6 {
        font-size: 0.85rem;
    }
    
    #subscriptionBanner .col-md-4 {
        text-align: center !important;
    }
    
    #floatingStarBtn {
        width: 50px;
        height: 50px;
        top: 90px;
        right: 15px;
    }
    
    #floatingStarBtn i {
        font-size: 1rem;
    }
    
    #floatingStarBtn span {
        font-size: 0.45rem;
    }
}
</style>

<?php endif; ?>