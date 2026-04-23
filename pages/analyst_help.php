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

<?php include '../components/navbar_therapist.php'; ?>

<main class="container mx-auto px-4 py-8 mt-16">
  <div class="max-w-4xl mx-auto bg-white p-8 shadow-lg rounded-xl border border-gray-200">

    <!-- Title -->
    <div class="text-center mb-8">
      <h1 class="text-3xl font-bold text-gray-800 mb-2">Analyst Help & Support</h1>
      <p class="text-gray-600">Find answers to common questions and get assistance with analytics features</p>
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
          <!-- Profile & Settings FAQs -->
          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I update my profile information?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Go to <strong>Settings & Privacy</strong> → <strong>View Profile</strong> tab and click the <strong>"Edit Profile"</strong> button. You can update your personal information, address details, and contact information in the modal form that appears.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I change my password?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Navigate to <strong>Settings & Privacy</strong> → <strong>Change Password</strong> tab. Your new password must meet these requirements:
              <ul class="list-disc list-inside mt-2 space-y-1">
                <li>At least <strong>8 characters</strong></li>
                <li>One <strong>uppercase letter</strong></li>
                <li>One <strong>lowercase letter</strong></li>
                <li>One <strong>number</strong></li>
                <li>One <strong>special character</strong></li>
              </ul>
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I upload a profile photo?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              In the <strong>View Profile</strong> section, click the <strong>"Upload Photo"</strong> button below your profile picture. Select an image file and confirm the upload. <strong>Accepted formats:</strong> JPG, JPEG, PNG. The system will automatically update your profile picture.
            </div>
          </details>

          <!-- Appointment Management FAQs -->
          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I view upcoming appointments?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Go to the <strong>Upcoming Appointments</strong> page to see all appointments assigned to you. The table shows guardian names, patient details, appointment dates, times, types, and current status.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I update appointment status?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Click on any appointment row to open the details modal. For appointments with "Booked" status, you'll see <strong class="text-green-600">"Arrived"</strong> and <strong class="text-red-600">"Not Arrived"</strong> buttons. Click the appropriate button and confirm the status change.
            </div>
          </details>
        </div>

        <!-- Additional FAQs (hidden by default) -->
        <div id="additionalFAQs" class="space-y-4 hidden">
          <!-- Profile Validation FAQs -->
          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              What are the validation rules for profile fields?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              <div class="space-y-2">
                <div><strong>Name Fields:</strong> Only letters, spaces, hyphens, apostrophes, and dots are allowed</div>
                <div><strong>Email:</strong> Must be in valid email format (user@domain.com)</div>
                <div><strong>Mobile Number:</strong> Must be 11 digits starting with "09"</div>
                <div><strong>Postal Code:</strong> Must be exactly 4 digits</div>
                <div><strong>Required Fields:</strong> All fields except middle name are required</div>
              </div>
            </div>
          </details>

          <!-- Appointment Details FAQs -->
          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              What information is shown in appointment details?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Appointment details show: <strong>Patient Name</strong>, <strong>Appointment Type</strong>, <strong>Age</strong>, <strong>Relationship to Guardian</strong>, <strong>Guardian Name</strong>, <strong>Date</strong>, <strong>Start/End Time</strong>, <strong>Status</strong>, and <strong>Concern description</strong>.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I view medical diagnosis files?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              In the appointment details modal, click the <strong>"Medical Diagnosis"</strong> tab. This shows uploaded consultation photos and additional files. PDF files are displayed in embedded viewers, while images are shown directly.
            </div>
          </details>

          <!-- Status Management FAQs -->
          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              What happens when I mark an appointment as "Not Arrived"?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              When marking as "Not Arrived", you'll be prompted to provide a reason for the absence. This information is recorded in the system. The appointment status will change to <strong class="text-red-600">"Not Arrived"</strong> and the action buttons will be replaced with a status message.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              Can I change the status back after updating it?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              <strong class="text-red-600">No, status changes are permanent.</strong> Once you mark an appointment as "Arrived" or "Not Arrived", the status cannot be reverted. Make sure to confirm the correct status before submitting.
            </div>
          </details>

          <!-- Technical FAQs -->
          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              What should I do if I encounter validation errors?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              If you see red error messages below form fields, check the specific requirement for that field. The system provides real-time validation with clear error messages. Correct the input according to the requirements shown.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I navigate between different sections?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Use the navigation bar at the top to access different sections:
              <ul class="list-disc list-inside mt-2 space-y-1">
                <li><strong>Upcoming Appointments</strong> - View and manage your appointments</li>
                <li><strong>Settings & Privacy</strong> - Update your profile and password</li>
                <li><strong>Help & Support</strong> - Access this help page</li>
              </ul>
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              What do the different appointment status colors mean?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              <div class="space-y-2">
                <div class="flex items-center"><span class="bg-blue-100 text-blue-600 px-2 py-1 rounded-full text-xs font-semibold mr-2">Booked</span> - Appointment is scheduled but not yet attended</div>
                <div class="flex items-center"><span class="bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-semibold mr-2">Arrived</span> - Patient has arrived for the appointment</div>
                <div class="flex items-center"><span class="bg-red-500 text-white px-2 py-1 rounded-full text-xs font-semibold mr-2">Not Arrived</span> - Patient did not attend the appointment</div>
              </div>
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              What should I do if I forget my password?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              If you forget your password, contact the system administrator to reset it. After password reset, you'll be prompted to set a new password following the security requirements.
            </div>
          </details>

          <details class="group border border-gray-300 rounded-lg hover:border-blue-500 transition-colors">
            <summary class="cursor-pointer px-6 py-4 bg-white rounded-lg hover:bg-blue-50 transition-colors font-medium text-gray-800 list-none">
              How do I ensure my data is saved correctly?
            </summary>
            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
              Always look for confirmation messages after saving changes. The system uses SweetAlert notifications to confirm successful updates. If you don't see a confirmation, check for validation errors and try again.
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
          <p class="text-sm text-gray-400 max-w-md mx-auto">Try searching with different keywords like "password", "appointment", "profile", or "status"</p>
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
            
            <!-- Phone -->
            <div class="flex items-start">
              <div class="flex-shrink-0 w-6 mt-1">
                <span class="text-[#44525D] font-semibold">📞</span>
              </div>
              <div>
                <strong class="text-gray-700">Support Hours:</strong><br>
                <span class="text-gray-600">Monday - Friday, 9:00 AM - 6:00 PM</span>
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
          <a href="therapist_session.php" class="flex items-center p-4 bg-white rounded-lg hover:bg-gray-50 transition-colors group shadow-sm">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-4 group-hover:bg-gray-200 transition-colors">
              <span class="text-[#44525D] font-semibold">📅</span>
            </div>
            <div>
              <div class="font-semibold text-gray-800">Upcoming Appointments</div>
              <div class="text-sm text-gray-600">View and manage appointments</div>
            </div>
          </a>
          
          <a href="patient_progress.php" class="flex items-center p-4 bg-white rounded-lg hover:bg-gray-50 transition-colors group shadow-sm">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-4 group-hover:bg-gray-200 transition-colors">
              <span class="text-[#44525D] font-semibold">📊</span>
            </div>
            <div>
              <div class="font-semibold text-gray-800">Progress Tracking</div>
              <div class="text-sm text-gray-600">Monitor patient progress</div>
            </div>
          </a>
          
          <a href="analyst_settings.php" class="flex items-center p-4 bg-white rounded-lg hover:bg-gray-50 transition-colors group shadow-sm">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mr-4 group-hover:bg-gray-200 transition-colors">
              <span class="text-[#44525D] font-semibold">⚙️</span>
            </div>
            <div>
              <div class="font-semibold text-gray-800">Settings & Privacy</div>
              <div class="text-sm text-gray-600">Manage profile and password</div>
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
                
                // Highlight in question (summary)
                const summary = faq.querySelector('summary');
                const summaryText = summary.textContent;
                if (question.includes(searchTerm)) {
                    const regex = new RegExp(`(${searchTerm.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
                    summary.innerHTML = summaryText.replace(regex, '<mark class="bg-yellow-200 px-1 rounded">$1</mark>');
                }

                // Highlight in answer while preserving <strong> tags
                const answerDiv = faq.querySelector('div');
                const answerHTML = answerDiv.innerHTML;
                
                if (answer.includes(searchTerm)) {
                    // Create a temporary element to work with the HTML
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = answerHTML;
                    
                    // Function to recursively highlight text nodes
                    function highlightTextNodes(node, searchTerm) {
                        if (node.nodeType === Node.TEXT_NODE) {
                            const text = node.textContent;
                            if (text.toLowerCase().includes(searchTerm)) {
                                const regex = new RegExp(`(${searchTerm.replace(/[.*+?^${}()|[\]\\]/g, '\\$&')})`, 'gi');
                                const newText = text.replace(regex, '<mark class="bg-yellow-200 px-1 rounded">$1</mark>');
                                const newSpan = document.createElement('span');
                                newSpan.innerHTML = newText;
                                node.parentNode.replaceChild(newSpan, node);
                            }
                        } else if (node.nodeType === Node.ELEMENT_NODE && node.childNodes) {
                            // Recursively process child nodes
                            Array.from(node.childNodes).forEach(child => {
                                highlightTextNodes(child, searchTerm);
                            });
                        }
                    }
                    
                    // Highlight text nodes in the temporary div
                    Array.from(tempDiv.childNodes).forEach(child => {
                        highlightTextNodes(child, searchTerm);
                    });
                    
                    // Update the answer div with highlighted content
                    answerDiv.innerHTML = tempDiv.innerHTML;
                }
            } else {
                // Hide FAQ if no match found
                faq.style.display = 'none';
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

mark {
    background-color: #fef08a;
    padding: 0.1rem 0.2rem;
    border-radius: 0.25rem;
}

.hidden {
  display: none;
}
</style>
</body>
</html>