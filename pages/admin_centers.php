<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
$profileId = $_SESSION['profile_id'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Centers - Admin Dashboard</title>
    <?php include '../components/header.php'; ?>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body, html {
            height: 100%;
            font-family: Inter, sans-serif;
            background-color: #F1F5F9;
        }
        .container {
            display: flex;
            height: 100vh;
        }
        .main {
            flex: 1;
            padding: 20px;
        }
        .main h1 {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }
        .main p {
            font-size: 12px;
            color: #555;
        }
        .relative {
            position: relative;
            overflow-x: auto;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }
        table {
            width: 100%;
            text-align: left;
            border-collapse: collapse;
        }
        thead {
            background-color: #F8FAFC;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #E5E7EB;
        }
        th {
            text-transform: uppercase;
            font-size: 12px;
            color: #4B5563;
        }
        td {
            font-size: 14px;
            color: #111827;
        }
        .btn-view {
            background-color: #3B82F6;
            color: white;
            padding: 6px 12px;
            font-size: 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .btn-view:hover {
            background-color: #2563EB;
        }
        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: white;
            width: 90%;
            max-width: 1000px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            max-height: 95vh;
            overflow-y: auto;
        }
        /* input styles for readonly inputs */
        .input-style {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 14px;
            background-color: #f9fafb;
            cursor: not-allowed;
        }
        .tab-button {
            flex: 1 1 0%;
            width: 100%;
            display: block;
            text-align: center;
            cursor: pointer;
            z-index: 1;
        }
        
    </style>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php $activePage = 'admin_centers'; ?>
<?php include '../components/sidebar.php'; ?>

    <div class="w-full h-screen flex justify-center items-center p-6">
    <div class="w-full max-w-5xl p-10 bg-white shadow-lg rounded-lg h-[calc(100vh-3rem)] overflow-y-auto">
    <div class="main">
            <h1>Centers</h1>
            <p>List of all registered centers.</p>
            <div class="relative">
                <table>
                    <thead>
                        <tr>
                            <th>Center Name</th>
                            <th>Address</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="centers-table-body">
                        <tr><td colspan="5">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Structure -->
<div id="editModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white rounded-lg shadow-lg w-full max-w-6xl p-8">
        <div class="flex justify-between items-center border-b pb-4 mb-6">
            <div class="flex space-x-6">
                <button id="detailsTab" class="tab-button flex-1 border-b-2 border-gray-800 text-gray-800 font-semibold pb-2 focus:outline-none" onclick="showDetails()">Details</button>
                <button id="requirementsTabBtn" class="tab-button flex-1 border-b-2 border-gray-800 text-gray-800 font-semibold pb-2 focus:outline-none" onclick="showRequirements()">Requirements</button>
            </div>
            <h2 class="text-2xl font-bold text-center flex-grow -ml-20">Center Profile</h2>
            <button class="text-gray-600 hover:text-black text-3xl font-bold" onclick="closeModal()">&times;</button>
        </div>

        <!-- Details Tab -->
        <div id="detailsTabContent" class="tab-content">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="flex flex-col items-center">
                    <img id="center-logo" src="../images/default-logo.png" alt="Center Photo" class="rounded-full w-48 h-48 object-cover border-4 border-gray-200 shadow-md">
                    <label for="photo" class="mt-4 px-4 py-2 bg-gray-200 rounded-lg text-sm text-gray-500 cursor-not-allowed">Photo</label>
                </div>
                <div class="md:col-span-2 grid grid-cols-2 gap-4">
                    <div>
                        <label class="block font-medium">Center Name</label>
                        <input type="text" id="center_name" class="input-style" readonly>
                    </div>
                    <div>
                        <label class="block font-medium">Email</label>
                        <input type="email" id="email" class="input-style" readonly>
                    </div>
                    <div>
                        <label class="block font-medium">Center Contact Number</label>
                        <input type="text" id="mobile_number" class="input-style" readonly>
                    </div>
                    <div>
                        <label class="block font-medium">Street</label>
                        <input type="text" id="street" class="input-style" readonly>
                    </div>
                    <div>
                        <label class="block font-medium">City</label>
                        <input type="text" id="city" class="input-style" readonly>
                    </div>
                    <div>
                        <label class="block font-medium">State</label>
                        <input type="text" id="state" class="input-style" readonly>
                    </div>
                    <div>
                        <label class="block font-medium">Postal Code</label>
                        <input type="text" id="postal_code" class="input-style" readonly>
                    </div>
                </div>
            </div>
            <div class="mt-8">
                <label class="block font-medium mb-1">Description</label>
                <textarea id="description" class="w-full border border-gray-300 rounded-lg p-4 h-32 resize-none" readonly></textarea>
            </div>
        </div>

        <!-- Requirements Tab -->
        <div id="requirementsTabContent" class="hidden mt-6 tab-content">
            <h3 class="text-lg font-semibold mb-4">Uploaded Documents</h3>
            <div id="requirementsPreviewGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-3 gap-6 mb-6"></div>
            <?php if ($profileId == 5): ?>
            <div id="actionButtons" class="flex justify-end space-x-4">
                <button id="rejectBtn" onclick="handleReject()" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Reject</button>
                <button id="acceptBtn" onclick="handleAccept()" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Accept</button>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>




<script src="../functions/alert.js"></script>
<script>
let currentCenterId = null;
let currentStatus = ''; // Track the center's current status

// Open modal and populate data
function openModal(center) {
    // Populate Details tab
    document.getElementById('center_name').value = center.center_name || '';
    document.getElementById('email').value = center.email || '';
    document.getElementById('mobile_number').value = center.contact_number || '';
    document.getElementById('street').value = center.street || '';
    document.getElementById('city').value = center.city || '';
    document.getElementById('state').value = center.state || '';
    document.getElementById('postal_code').value = center.postal_code || '';
    document.getElementById('description').value = center.description || '';

    const logoImg = document.getElementById('center-logo');
    logoImg.src = center.logo && center.logo.trim() !== '' ? center.logo : '../images/static-resources/no-profile-icon.jpg';
    logoImg.onerror = () => { logoImg.src = '../images/default-logo.png'; };


    currentCenterId = center.center_id;
    currentStatus = center.document_status?.toLowerCase() || '';

    // Populate Requirements tab
    const grid = document.getElementById('requirementsPreviewGrid');
    grid.innerHTML = '';

    const addPreviewBox = (label, file) => {
        const filePath = `../Uploads/${file}`;
        const ext = file.split('.').pop().toLowerCase();

        const box = document.createElement('div');
        box.className = 'flex flex-col items-center space-y-2';

        if (['jpg', 'jpeg', 'png'].includes(ext)) {
            const img = document.createElement('img');
            img.src = filePath;
            img.className = `
                w-24 h-24 sm:w-32 sm:h-32 md:w-48 md:h-48
                object-contain rounded-lg border cursor-pointer shadow
                hover:scale-105 transition
            `;
            img.onclick = () => openImageModal(filePath);
            box.appendChild(img);
        } else if (ext === 'pdf') {
            const pdfIcon = document.createElement('div');
            pdfIcon.className = 'w-32 h-32 flex items-center justify-center bg-gray-100 rounded-lg border text-gray-600 cursor-pointer shadow hover:scale-105 transition';
            pdfIcon.textContent = 'PDF';
            pdfIcon.onclick = () => window.open(filePath, '_blank');
            box.appendChild(pdfIcon);
        } else {
            const div = document.createElement('div');
            div.className = 'w-32 h-32 flex items-center justify-center text-gray-400 bg-gray-100 rounded-lg border italic';
            div.textContent = 'N/A';
            box.appendChild(div);
        }

        const labelEl = document.createElement('span');
        labelEl.textContent = label;
        labelEl.className = 'text-sm text-center text-gray-700';
        box.appendChild(labelEl);

        const previewText = document.createElement('span');
        previewText.textContent = 'Preview';
        previewText.className = 'text-blue-600 text-xs cursor-pointer hover:underline';
        previewText.onclick = () => {
            if (ext === 'pdf') window.open(filePath, '_blank');
            else openImageModal(filePath);
        };
        box.appendChild(previewText);

        grid.appendChild(box);
    };

    // Add documents to the grid
    if (center.facebook_page) addPreviewBox('Facebook Page', center.facebook_page);
    if (center.business_registration) addPreviewBox('Business Registration', center.business_registration);
    if (center.permits) addPreviewBox('Permits', center.permits);
    if (center.lto_doh) addPreviewBox('LTO and DOH', center.lto_doh);
    if (center.dole_compliance) addPreviewBox('DOLE Compliance', center.dole_compliance);
    if (center.nbi_clearance) addPreviewBox('NBI Clearance', center.nbi_clearance);

    if (!grid.hasChildNodes()) {
        grid.innerHTML = '<p class="text-gray-500 text-center col-span-full">No documents uploaded.</p>';
    }

    // Update action buttons based on status
    updateActionButtons(currentStatus);

    // Show the modal and default to Details tab
    document.getElementById('editModal').classList.remove('hidden');
    showDetails();
}

// Close modal
function closeModal() {
    document.getElementById('editModal').classList.add('hidden');
    document.getElementById('requirementsPreviewGrid').innerHTML = ''; // Clear requirements grid
    currentCenterId = null;
    currentStatus = '';
}

// Show Details tab
function showDetails() {
    document.getElementById('detailsTabContent').classList.remove('hidden');
    document.getElementById('requirementsTabContent').classList.add('hidden');
    document.getElementById('detailsTab').classList.add('border-gray-800', 'text-gray-800', 'font-semibold');
    document.getElementById('requirementsTabBtn').classList.remove('border-gray-800', 'text-gray-800', 'font-semibold');
}

// Show Requirements tab
function showRequirements() {
    document.getElementById('requirementsTabContent').classList.remove('hidden');
    document.getElementById('detailsTabContent').classList.add('hidden');
    document.getElementById('requirementsTabBtn').classList.add('border-gray-800', 'text-gray-800', 'font-semibold');
    document.getElementById('detailsTab').classList.remove('border-gray-800', 'text-gray-800', 'font-semibold');
}

// Update action buttons based on status
function updateActionButtons(status) {
    const actionButtons = document.getElementById('actionButtons');
    if (!actionButtons) return; // Exit if actionButtons doesn't exist (e.g., non-admin user)

    if (status === 'accepted') {
        actionButtons.innerHTML = `
            <p class="font-bold text-lg text-green-600">
                This center has been <span class="uppercase">accepted</span>.
            </p>
        `;
    } else if (status === 'rejected') {
        actionButtons.innerHTML = `
            <p class="font-bold text-lg text-red-600">
                This center has been <span class="uppercase">rejected</span>.
            </p>
        `;
    } else {
        actionButtons.innerHTML = `
            <button id="rejectBtn" onclick="handleReject()" 
                class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Reject
            </button>
            <button id="acceptBtn" onclick="handleAccept()" 
                class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Accept
            </button>
        `;
    }
}

// Fetch center data and open modal
function fetchCenterAndOpen(centerId) {
    fetch(`../controller/admin_center_controller.php?center_id=${centerId}`)
        .then(res => res.json())
        .then(result => {
            if (result.success) {
                openModal(result.data);
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Center not found.' });
            }
        })
        .catch(err => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load center.' });
        });
}

// Handle Accept
function handleAccept() {
    Swal.fire({
        title: 'Accept Center?',
        text: 'Are you sure you want to accept this center?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, accept',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('../controller/admin_center_controller.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ center_id: currentCenterId, status: 'accepted' })
            })
                .then(res => res.json())
                .then(r => {
                    if (r.success) {
                        currentStatus = 'accepted';
                        updateActionButtons('accepted');
                        document.getElementById(`status-${currentCenterId}`).textContent = 'Accepted';
                        Swal.fire({
                            icon: 'success',
                            title: 'Accepted!',
                            text: 'Center approved successfully.'
                        });
                    } else {
                        Swal.fire({ icon: 'error', title: 'Error', text: r.error || 'Failed to accept.' });
                    }
                })
                .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong.' }));
        }
    });
}

// Handle Reject
function handleReject() {
    Swal.fire({
        title: 'Reject Center?',
        text: 'Are you sure you want to reject this center?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, reject',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Rejection Reason',
                input: 'textarea',
                inputPlaceholder: 'Enter the reason for rejection...',
                showCancelButton: true,
                confirmButtonText: 'Submit',
                preConfirm: (reason) => {
                    if (!reason.trim()) {
                        Swal.showValidationMessage('Rejection reason is required.');
                    }
                    return reason;
                }
            }).then((inputResult) => {
                if (inputResult.isConfirmed) {
                    const rejectionReason = inputResult.value;
                    fetch('../controller/admin_center_controller.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            center_id: currentCenterId,
                            status: 'rejected',
                            reason: rejectionReason
                        })
                    })
                        .then(res => res.json())
                        .then(r => {
                            if (r.success) {
                                currentStatus = 'rejected';
                                updateActionButtons('rejected');
                                document.getElementById(`status-${currentCenterId}`).textContent = 'Rejected';
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Rejected!',
                                    text: 'Center has been rejected successfully.'
                                });
                            } else {
                                Swal.fire({ icon: 'error', title: 'Error', text: r.error || 'Failed to reject.' });
                            }
                        })
                        .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong.' }));
                }
            });
        }
    });
}


// Table loading
// Table loading
document.addEventListener('DOMContentLoaded', () => {
    fetch('../controller/admin_center_controller.php')
        .then(res => res.json())
        .then(data => {
            const tbody = document.getElementById('centers-table-body');
            tbody.innerHTML = '';

            // Handle empty or invalid data
            if (!Array.isArray(data) || data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5">No centers found.</td></tr>';
                return;
            }

            // Loop through centers and build table rows
            data.forEach(center => {
                // Determine logo, fallback to default if empty
                const logo = center.logo && center.logo.trim() !== '' ? center.logo : '../images/static-resources/no-profile-icon.jpg';
                console.log(logo);
                const row = `
                    <tr>
                        <td>
                            <img src="${logo}" 
                                 class="w-12 h-12 rounded-full object-cover inline-block mr-2" 
                                 onerror="this.onerror=null;this.src='../images/static-resources/no-profile-icon.jpg'">
                            ${center.center_name}
                        </td>
                        <td>${center.full_address}</td>
                        <td>${center.email}</td>
                        <td id="status-${center.center_id}">${center.document_status || 'Pending'}</td>
                        <td><button class="btn-view" onclick="fetchCenterAndOpen(${center.center_id})">View</button></td>
                    </tr>
                `;
                tbody.insertAdjacentHTML('beforeend', row);
            });
        })
        .catch(() => {
            document.getElementById('centers-table-body').innerHTML = '<tr><td colspan="5">Failed to load centers.</td></tr>';
        });
});


// Image Zoom Modal (unchanged, included for completeness)
function openImageModal(src) {
    const modal = document.getElementById('imageModal');
    const img = document.getElementById('modalImage');
    img.src = src;
    modal.classList.remove('hidden');
}

function closeImageModal(event) {
    if (!event || event.target.id === 'imageModal' || event.target.tagName === 'BUTTON') {
        const modal = document.getElementById('imageModal');
        const img = document.getElementById('modalImage');
        img.src = '';
        modal.classList.add('hidden');
        scale = 1;
        translateX = 0;
        translateY = 0;
    }
}
</script>

<!-- 🔍 Image Zoom Modal -->
<div id="imageModal" 
     class="hidden fixed inset-0 bg-black bg-opacity-90 flex items-center justify-center z-[9999] transition-all duration-300"
     onclick="closeImageModal(event)">
  <div class="relative w-full h-full flex items-center justify-center" id="modalContent">

    <!-- Zoomable container -->
    <div id="zoomContainer" 
         class="overflow-hidden cursor-grab w-[95vw] h-[95vh] flex items-center justify-center">
      <img id="modalImage" 
           src="" 
           class="rounded-lg shadow-lg object-contain w-full h-full transition-transform duration-200" />
    </div>

    <!-- ❌ Close button -->
    <button onclick="closeImageModal()" 
            class="absolute top-6 right-6 bg-white text-black font-bold text-3xl rounded-full w-12 h-12 flex items-center justify-center shadow hover:bg-gray-200 transition">
      &times;
    </button>
  </div>
</div>

<script>
let scale = 1;
let isDragging = false;
let startX, startY, translateX = 0, translateY = 0;

function openImageModal(src) {
  const modal = document.getElementById('imageModal');
  const img = document.getElementById('modalImage');
  const zoomContainer = document.getElementById('zoomContainer');
  
  img.src = src;
  scale = 1;
  translateX = 0;
  translateY = 0;
  img.style.transform = 'translate(0px, 0px) scale(1)';
  modal.classList.remove('hidden');

  // Zoom with mouse wheel
  zoomContainer.onwheel = e => {
    e.preventDefault();
    const delta = e.deltaY > 0 ? -0.1 : 0.1;
    scale = Math.min(Math.max(scale + delta, 1), 5);
    img.style.transform = `translate(${translateX}px, ${translateY}px) scale(${scale})`;
  };

  // Drag to move when zoomed
  zoomContainer.onmousedown = e => {
    if (scale <= 1) return;
    isDragging = true;
    startX = e.clientX - translateX;
    startY = e.clientY - translateY;
    zoomContainer.style.cursor = 'grabbing';
  };

  window.onmouseup = () => {
    isDragging = false;
    zoomContainer.style.cursor = 'grab';
  };

  window.onmousemove = e => {
    if (!isDragging) return;
    translateX = e.clientX - startX;
    translateY = e.clientY - startY;
    img.style.transform = `translate(${translateX}px, ${translateY}px) scale(${scale})`;
  };
}

// ✅ Close button or background click
function closeImageModal(event) {
  if (!event || event.target.id === 'imageModal' || event.target.tagName === 'BUTTON') {
    const modal = document.getElementById('imageModal');
    const img = document.getElementById('modalImage');
    img.src = '';
    modal.classList.add('hidden');
    scale = 1;
    translateX = 0;
    translateY = 0;
  }
}
</script>



</body>
</html>
