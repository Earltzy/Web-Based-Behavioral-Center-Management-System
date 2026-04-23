<!-- Booking Limit Banner (Centered Text Version - Larger Text) -->
<div 
  class="bg-yellow-50 border border-yellow-300 w-full max-w-3xl mx-auto mt-4 px-4 py-4 rounded-md text-yellow-800 
         flex flex-row items-center gap-4 bg-cover bg-no-repeat bg-center mb-4"
  style="background-image: url('../images/banner-background.jpg');"
>

  <img src="../images/warning.png" alt="Limit Reached Icon" class="w-9 h-9 flex-shrink-0" />

  <div class="flex flex-col w-full text-center">
    <p class="text-sm font-semibold text-yellow-900">Booking limit reached.</p>

    <p class="text-sm leading-tight mt-1">
      Your plan has reached its booking capacity. Upgrade to continue accepting bookings.
    </p>

    <button id="upgradeSubscriptionBtn" class="text-sm text-indigo-600 hover:underline font-medium mt-2">
      Upgrade Subscription
    </button>
  </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const upgradeBtn = document.getElementById('upgradeSubscriptionBtn');
    const subscriptionModal = document.getElementById('popupSubscriptionModal');

    if (upgradeBtn && subscriptionModal) {
        upgradeBtn.addEventListener('click', () => {
            subscriptionModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
    }
});
</script>
