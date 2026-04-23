
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include '../components/header.php'; ?>
<body class="bg-gray-50 min-h-screen font-sans">

<?php include '../components/navbar_center.php'; ?>

<main class="container mx-auto px-4 py-8">
  <div class="max-w-4xl mx-auto bg-white p-8 shadow-lg rounded-xl border border-gray-200">

    <!-- Title -->
    <div class="text-center mb-8">
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Help & Support</h1>
      <p class="text-gray-600">Find answers to common questions and get assistance</p>
    </div>

    <!-- Section: FAQs -->
    <div class="mb-8">
      <h2 class="text-2xl font-semibold text-gray-800 mb-6 pb-2 border-b border-gray-200">Frequently Asked Questions</h2>
      
      <!-- Search Bar for FAQs -->
      <div class="relative mb-6">
        <input 
          type="text" 
          id="faqSearch" 
          placeholder="Search FAQs..." 
          class="w-full border border-gray-300 rounded-lg pl-12 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none text-gray-700 shadow-sm"
        >
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" 
             fill="none" 
             viewBox="0 0 24 24" 
             stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
        </svg>
      </div>

      <div id="faqContainer">
        <!-- Initial FAQs (shown by default) -->
        <div id="initialFAQs" class="space-y-4">
          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I manage appointments?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Go to the <strong>Appointments</strong> page to view all scheduled appointments. Click on any appointment to see details and assign therapists using the <strong>Assign Analyst</strong> tab.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I add new behavioral analysts?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Navigate to the <strong>Behavioral Analyst</strong> page and click the <strong>+ Add Analyst</strong> button. Fill out the required information and upload necessary documents.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I track patient progress?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Use the <strong>Progress Tracking</strong> page to view all patient progress records. You can search, print, and download progress reports for each patient.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I update center information?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Go to <strong>Settings & Privacy</strong> → <strong>View Profile</strong> and click <strong>Edit Center</strong> to update your center's information, contact details, and description.
            </div>
          </details>
        </div>

        <!-- Additional FAQs (hidden by default) -->
        <div id="additionalFAQs" class="space-y-4 hidden">
          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I set operating hours?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              In <strong>Settings & Privacy</strong> → <strong>Operating Hours</strong>, you can set your center's daily schedule. Toggle the switch to activate/deactivate days and set specific time slots.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              What information appears in the dashboard?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              The dashboard shows <strong>total appointments</strong>, <strong>success rates</strong>, <strong>earnings</strong>, and <strong>performance metrics</strong>. Use the chart to track daily appointment trends.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I view booking history?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              The dashboard shows all past appointments in the <strong>Booking History</strong> section. Use the search bar to filter by guardian, child, or status.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              Can I change my password?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Yes, go to <strong>Settings & Privacy</strong> → <strong>Change Password</strong> to update your password. You'll need to enter your current password and confirm the new one.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I upload center photos?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              In <strong>Settings & Privacy</strong> → <strong>View Profile</strong>, click the <strong>Upload Photo</strong> button under your center logo to update your center's profile image.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              What should I do if I forgot my password?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              If you forgot your password, click on the <strong>"Forgot Password"</strong> link on the <strong>login page</strong>. You will receive an email with instructions to reset your password. Make sure to check your spam folder if you don't see the email in your inbox.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I assign therapists to appointments?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Click on any appointment in the <strong>Appointments</strong> page, then go to the <strong>Assign Analyst</strong> tab. Select a therapist from the dropdown and click <strong>Save</strong>.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How can I view patient medical documents?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              In the appointment details modal, click the <strong>Medical Diagnosis</strong> tab to view uploaded consultation photos and additional medical files.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              What are the different appointment statuses?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Appointments can have these statuses: <strong>Booked</strong> (scheduled), <strong>Arrived</strong> (patient present), and <strong>Not Arrived</strong> (patient didn't show up).
            </div>
          </details>
        </div>

        <!-- No Results Message -->
        <div id="noFAQsFound" class="hidden text-center py-12 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
          <div class="text-gray-400 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div class="text-gray-500 mb-2 text-lg font-medium">No FAQs found for "<span id="searchTerm" class="font-semibold text-gray-700"></span>"</div>
          <p class="text-sm text-gray-400 max-w-md mx-auto">Try searching with different keywords like "appointments", "analysts", "progress", or "settings"</p>
        </div>
      </div>
    </div>

    <!-- Contact Information & Quick Links -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
      <!-- Contact Information -->
      <div>
        <h2 class="text-2xl font-semibold text-gray-800 mb-6 pb-2 border-b border-gray-200">Contact Information</h2>
        <div class="bg-gray-50 p-6 rounded-lg border border-gray-200">
          <div class="space-y-4">
            <!-- Email -->
            <div class="flex items-start">
              <div class="flex-shrink-0 w-6 mt-1">
                <span class="text-[#44525D] font-semibold">📧</span>
              </div>
              <div>
                <strong class="text-gray-700">Email:</strong><br>
                <span class="text-gray-600">aemjcareplatform2025@gmail.com</span>
              </div>
            </div>

            
            <!-- Social Media -->
            <div class="flex items-start">
              <div class="flex-shrink-0 w-6 mt-1">
                <span class="text-[#44525D] font-semibold">🌐</span>
              </div>
              <div>
                <strong class="text-gray-700">Contact Us:</strong><br>
                <div class="flex space-x-4 mt-2">
                  <a href="https://x.com/MajeCare2025" target="_blank" class="text-gray-600 hover:text-black transition-colors">
                    <i class="fab fa-twitter"></i>
                  </a>
                  <a href="https://www.facebook.com/share/1DezaeM1Ut/" target="_blank" class="text-gray-600 hover:text-[#1877F2] transition-colors">
                    <i class="fab fa-facebook-f"></i>
                  </a>
                  <a href="https://www.instagram.com/majecareplatform" target="_blank" class="text-gray-600 hover:text-[#E4405F] transition-colors">
                    <i class="fab fa-instagram"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h2 class="text-2xl font-semibold text-gray-800 mb-6 pb-2 border-b border-gray-200">Quick Links</h2>
        <div class="grid grid-cols-1 gap-3">
          <a href="center_appointment.php" class="flex items-center p-4 bg-white border border-gray-300 rounded-lg hover:border-[#44525D] hover:bg-gray-50 transition-colors group">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-4 group-hover:bg-gray-200 transition-colors">
              <span class="text-[#44525D] font-semibold">📅</span>
            </div>
            <div>
              <div class="font-semibold text-gray-800">Appointments</div>
              <div class="text-sm text-gray-600">View and manage appointments</div>
            </div>
          </a>
          
          <a href="center_progress_tracking.php" class="flex items-center p-4 bg-white border border-gray-300 rounded-lg hover:border-[#44525D] hover:bg-gray-50 transition-colors group">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-4 group-hover:bg-gray-200 transition-colors">
              <span class="text-[#44525D] font-semibold">📊</span>
            </div>
            <div>
              <div class="font-semibold text-gray-800">Progress Tracking</div>
              <div class="text-sm text-gray-600">Monitor patient progress</div>
            </div>
          </a>
          
          <a href="center_employees.php" class="flex items-center p-4 bg-white border border-gray-300 rounded-lg hover:border-[#44525D] hover:bg-gray-50 transition-colors group">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-4 group-hover:bg-gray-200 transition-colors">
              <span class="text-[#44525D] font-semibold">👥</span>
            </div>
            <div>
              <div class="font-semibold text-gray-800">Behavioral Analysts</div>
              <div class="text-sm text-gray-600">Manage therapists</div>
            </div>
          </a>
          
          <a href="center_settings.php" class="flex items-center p-4 bg-white border border-gray-300 rounded-lg hover:border-[#44525D] hover:bg-gray-50 transition-colors group">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-4 group-hover:bg-gray-200 transition-colors">
              <span class="text-[#44525D] font-semibold">⚙️</span>
            </div>
            <div>
              <div class="font-semibold text-gray-800">Settings & Privacy</div>
              <div class="text-sm text-gray-600">Manage center profile</div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php include '../components/footer.php'; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const faqSearch = document.getElementById('faqSearch');
    const initialFAQs = document.getElementById('initialFAQs');
    const additionalFAQs = document.getElementById('additionalFAQs');
    const noFAQsFound = document.getElementById('noFAQsFound');
    const searchTermSpan = document.getElementById('searchTerm');

    // Store original HTML to restore when search is cleared
    const originalFAQsHTML = {
        initial: initialFAQs.innerHTML,
        additional: additionalFAQs.innerHTML
    };

    // Function to highlight search terms in text
    function highlightText(text, searchTerm) {
        if (!searchTerm) return text;
        
        const regex = new RegExp(`(${searchTerm.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
        return text.replace(regex, '<mark class="bg-yellow-200 font-semibold">$1</mark>');
    }

    // Function to highlight search terms in FAQ elements
    function highlightFAQElements(faq, searchTerm) {
        const summary = faq.querySelector('summary');
        const content = faq.querySelector('div');
        
        // Store original text if not already stored
        if (!summary.dataset.originalText) {
            summary.dataset.originalText = summary.innerHTML;
        }
        if (!content.dataset.originalText) {
            content.dataset.originalText = content.innerHTML;
        }
        
        // Highlight text in summary and content
        if (searchTerm) {
            summary.innerHTML = highlightText(summary.dataset.originalText, searchTerm);
            content.innerHTML = highlightText(content.dataset.originalText, searchTerm);
        } else {
            // Restore original text when no search term
            summary.innerHTML = summary.dataset.originalText;
            content.innerHTML = content.dataset.originalText;
        }
    }

    function searchFAQs() {
        const searchTerm = faqSearch.value.toLowerCase().trim();
        
        // Update search term in no results message
        searchTermSpan.textContent = searchTerm;

        // If search is empty, restore original HTML and show initial FAQs
        if (searchTerm === '') {
            initialFAQs.innerHTML = originalFAQsHTML.initial;
            additionalFAQs.innerHTML = originalFAQsHTML.additional;
            initialFAQs.classList.remove('hidden');
            additionalFAQs.classList.add('hidden');
            noFAQsFound.classList.add('hidden');
            return;
        }

        // Show additional FAQs when searching
        additionalFAQs.classList.remove('hidden');
        
        let hasVisibleResults = false;

        // Search through all FAQs
        const allFaqItems = document.querySelectorAll('#initialFAQs details, #additionalFAQs details');
        
        allFaqItems.forEach(faq => {
            // Get text content without HTML tags for searching
            const question = faq.querySelector('summary').textContent.toLowerCase();
            const answer = faq.querySelector('div').textContent.toLowerCase();
            
            // Check if search term is found in question OR answer
            if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                faq.style.display = 'block';
                hasVisibleResults = true;
                
                // Highlight the search term in this FAQ
                highlightFAQElements(faq, searchTerm);
            } else {
                // Hide FAQ if no match found
                faq.style.display = 'none';
                
                // Remove highlighting if present
                highlightFAQElements(faq, '');
            }
        });

        // Show/hide no results message
        if (hasVisibleResults) {
            initialFAQs.classList.remove('hidden');
            noFAQsFound.classList.add('hidden');
        } else {
            initialFAQs.classList.add('hidden');
            noFAQsFound.classList.remove('hidden');
        }
    }

    // Add event listener for search input
    faqSearch.addEventListener('input', searchFAQs);

    // Clear search when pressing Escape key
    faqSearch.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            faqSearch.value = '';
            searchFAQs();
        }
    });

    // Form validation
    document.querySelector('form').addEventListener('submit', function(e) {
        const concern = document.querySelector('textarea[name="concern"]');
        if (concern.value.trim().length < 10) {
            e.preventDefault();
            alert('Please provide more details about your concern (at least 10 characters).');
            concern.focus();
        }
    });
});
</script>

<style>
details > summary {
  list-style: none;
}
details > summary::-webkit-details-marker {
  display: none;
}
details > summary::after {
  content: '+';
  float: right;
  font-size: 1.5em;
  font-weight: 300;
  color: #6B7280;
  transition: transform 0.3s ease;
}
details[open] > summary::after {
  content: '−';
  transform: rotate(0deg);
}
details[open] > summary {
  border-bottom: 1px solid #E5E7EB;
  margin-bottom: 1rem;
}

.hidden {
  display: none;
}

/* Highlight styling */
mark {
  background-color: #fef08a; /* Yellow-200 */
  padding: 0.1rem 0.2rem;
  border-radius: 0.25rem;
}
</style>
</body>
</html>