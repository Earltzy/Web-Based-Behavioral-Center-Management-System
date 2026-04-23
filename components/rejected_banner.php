<div 
  class="bg-yellow-50 border border-yellow-300 w-full max-w-5xl mx-auto mt-6 px-6 py-6 rounded-md text-yellow-800 flex flex-row items-center justify-start gap-6 bg-cover bg-no-repeat bg-center mb-6"
  style="background-image: url('../images/banner-background.jpg');"
>
  <img src="../images/warning.png" alt="Rejected Icon" class="w-10 h-10 flex-shrink-0" />
  <div class="flex flex-col text-left w-full">
    <p class="text-sm leading-relaxed max-w-4xl">
      Your application has been 
      <span class="font-semibold text-yellow-900">rejected</span>. 
      You may reapply 15 days after your last application date.
      <a 
        href="#" 
        id="viewReasonLink"
        class="text-indigo-600 hover:underline font-medium ml-1"
      >
        👉 Click here to see the reason.
      </a>
    </p>
  </div>
</div>

<!-- Modal Background -->
<div 
  id="reasonModal"
  class="hidden fixed inset-0 bg-black/40 backdrop-blur-sm flex justify-center items-center z-50"
>
  <!-- Modal Box -->
  <div class="bg-white rounded-lg shadow-lg w-[90%] max-w-md p-6 text-center relative border border-gray-200">
    <h2 class="text-lg font-semibold text-gray-800 mb-3 border-b pb-2">
      Reason for Rejection
    </h2>
    <p class="text-gray-700 text-sm leading-relaxed mb-4">
      <?= htmlspecialchars($center['rejection_reason'] ?? 'No reason provided.') ?>
    </p>

    <?php if (!empty($center['rejected_by'])): ?>
      <p class="text-xs text-gray-500 italic mb-6">
        Rejected by: 
        <span class="font-medium text-gray-700">
          <?= htmlspecialchars($center['rejected_by']) ?>
        </span>
      </p>
    <?php endif; ?>

    <button 
      id="closeModal" 
      class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm px-4 py-2 rounded-md font-medium transition-all duration-200"
    >
      Close
    </button>
  </div>
</div>

<script>
  const reasonLink = document.getElementById('viewReasonLink');
  const reasonModal = document.getElementById('reasonModal');
  const closeModal = document.getElementById('closeModal');

  reasonLink.addEventListener('click', (e) => {
    e.preventDefault();
    reasonModal.classList.remove('hidden');
  });

  closeModal.addEventListener('click', () => {
    reasonModal.classList.add('hidden');
  });

  // Close modal when clicking outside of modal box
  reasonModal.addEventListener('click', (e) => {
    if (e.target === reasonModal) {
      reasonModal.classList.add('hidden');
    }
  });
</script>
