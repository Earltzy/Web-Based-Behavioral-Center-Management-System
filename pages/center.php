<?php
session_start();

include '../connection/dbconnection.php';
$centers = [];

$sql = "
    SELECT 
        center.id AS center_id,
        center.center_name,
        center.description,
        center.logo,
        CONCAT(address.street, ', ', address.city, ', ', address.state, ', ', address.postal_code) AS full_address,
        user.email,
        user.mobile_number,
        center.document_status,
        center.business_registration,
        center.permits,
        center.lto_doh,
        center.dole_compliance,
        center.nbi_clearance,
        center.facebook_page
    FROM center
    INNER JOIN user ON user.center_id = center.id
    INNER JOIN address ON center.address_id = address.id
    WHERE user.profile_id = 3 AND center.document_status = 'accepted'
";

$result = mysqli_query($conn, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $centers[] = $row;
    }
} else {
    error_log("SQL execution error: " . mysqli_error($conn));
    echo json_encode(["error" => "SQL execution error: " . mysqli_error($conn)]);
}

// Fetch operating hours
$sql_hours = "SELECT `id`, `day_of_week`, `start_time`, `end_time`, `centerId` , `close_reason` FROM `operating_hours`";
$result_hours = mysqli_query($conn, $sql_hours);
$operating_hours = [];

if ($result_hours) {
    while ($row = mysqli_fetch_assoc($result_hours)) {
        $operating_hours[] = $row;
    }
} else {
    error_log("SQL execution error (operating hours): " . mysqli_error($conn));
    echo json_encode(["error" => "SQL execution error (operating hours): " . mysqli_error($conn)]);
}


// Merge operating hours with centers
foreach ($centers as &$center) {
    $center['operating_hours'] = [];
    foreach ($operating_hours as $hours) {
        if ($hours['centerId'] == $center['center_id']) {
            $center['operating_hours'][] = [
                'day_of_week' => $hours['day_of_week'],
                'start_time' => $hours['start_time'],
                'end_time' => $hours['end_time'],
                'close_reason' => $hours['close_reason'],
            ];
        }
    }
}
unset($center);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Find a Center</title>
    <?php include '../components/header.php'; ?>
</head>
<body class="bg-blue-100 min-h-screen">
    <?php
    if (!isset($_SESSION['username'])) {
        include '../components/navbar.php';
    } else {
        include '../components/navbar_guardian.php';
    }
    ?>
    <div class="max-w-7xl mx-auto my-8 p-4 rounded-xl flex flex-col md:flex-row gap-4 mb-[300px]">
        <!-- Sidebar -->
        <aside class="bg-white shadow-sm rounded-lg p-4 w-full md:w-1/3">
            <div class="mb-4 flex w-full">
                <!-- Search bar -->
                <input type="text" id="centerSearchInput" placeholder="Search center..."
                    class="flex-1 p-2 border border-gray-300 rounded-l-md focus:outline-none" />
                <button id="centerSearchBtn" class="text-white px-4 rounded-r-md bg-[#44525D] hover:bg-[#556673]">
                    Search
                </button>
            </div>
            <!-- Sidebar List -->
            <ul class="space-y-4" id="centerSidebarList">
                <!-- Dynamic List Rendering (from JavaScript) -->
            </ul>
        </aside>
        <!-- Main Content -->
        <main id="main-content" class="bg-white shadow-sm rounded-lg p-6 w-full md:w-2/3">
            <!-- Dynamic center content here -->
        </main>
    </div>
    <?php
        include 'message.php';
        include '../components/footer.php';
    ?>
    <!-- Modal Structure -->
    <div id="appointmentModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50">
        <div class="bg-white p-8 rounded-lg shadow-xl w-[600px] max-w-full max-h-screen overflow-y-auto relative">
            <div class="modal-content bg-white p-6 rounded shadow-md max-w-xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8 7V3m8 4V3M3 11h18M5 19h14a2 2 0 002-2v-5H3v5a2 2 0 002 2z" />
                        </svg>
                        <h2 class="text-lg font-semibold text-gray-800">Book an Appointment</h2>
                    </div>
                    <button type="button"
                        class="text-gray-600 hover:text-red-500 text-2xl font-bold"
                        onclick="closeModal()">×</button>
                </div>
                <form id="appointmentForm"
                    action="../controller/book_an_appointment.php"
                    method="POST" enctype="multipart/form-data">
                    <input type="hidden" id="centerId" name="centerId" value="" />
                    <!-- Step 1 -->
                    <div class="form-step" id="step-1">
                        <p style="text-align: center; padding-bottom: 30px; font-weight: bold;">We’re Here to Help—Start the Process Today</p>
                        <p style="text-align: center; padding-bottom: 30px; color: green; font-weight: bold; font-size: 20px;">STEP 1</p>
                        <div class="mb-4">
                            <label for="appointmentType" class="block text-sm font-medium text-gray-700 mb-1">Appointment Type</label>
                            <div class="relative">
                                <select id="appointmentType" name="appointmentType"
                                    class="w-full appearance-none bg-white border border-gray-300 rounded-md p-3 pr-10 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                    <option value="">Select Appointment type</option>
                                    <option value="Consultation">Consultation</option>
                                    <option value="Session">Session</option>
                                    <option value="Follow-up">Follow-up</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                            <p id="appointmentPrice" class="mt-2 text-blue-700 text-sm font-medium transition-all duration-200 ease-in-out"></p>
                        </div>
                       <div class="mb-4">
                        <label for="Child" class="block text-sm font-medium text-gray-700">
                            Select Child 
                        </label>
                        <select id="Child" name="child_id"
                            class="w-full p-3 border border-gray-300 rounded-md" required>
                            <option value="">-- Select Child --</option>
                            <?php
                            $stmt = $conn->prepare("SELECT * FROM children WHERE guardian_id = ?");
                            $stmt->bind_param("i", $userid );
                            $stmt->execute();
                            $result = $stmt->get_result();

                            while ($row = $result->fetch_assoc()) {
                                echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['child_fullname']) . "</option>";
                            }
                            

                            $stmt->close();
                            $conn->close();
                            ?>
                        </select>
                        </div> 
                        <div class="mb-4">
                            <input type="hidden" id="PatientFullName" name="PatientFullName"
                                class="w-full p-3 border border-gray-300 rounded-md" required />
                        </div>
                        <div class="mb-4 flex gap-4">
                            <div class="w-1/2">
                                <label for="age" class="block text-sm font-medium text-gray-700">Age</label>
                                <input type="number" id="age" name="age" min="4" max="14"
                                    class="w-full p-3 border border-gray-300 rounded-md" required readonly/>
                            </div>

                            <div class="w-1/2">
                                <label for="relationship" class="block text-sm font-medium text-gray-700">Relationship</label>
                                <input type="text" id="relationship" name="relationship" class="w-full p-3 border border-gray-300 rounded-md" readonly/>
                            </div>

                            <div class="w-1/2">
                                <label for="birthDate" class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                <input type="date" id="birthDate" name="birthDate" class="w-full p-3 border border-gray-300 rounded-md" readonly/>
                            </div>
              
                        </div>
                        <div class="mb-4">
                            <label for="concern"
                                class="block text-sm font-medium text-gray-700">Concern</label>
                            <textarea id="concern" name="concern"
                                class="w-full p-3 border border-gray-300 rounded-md"
                                rows="4" required></textarea>
                        </div>
                        <div class="flex justify-end mt-6">
                            <button type="button"
                                class="bg-blue-600 text-white px-4 py-2 rounded-md"
                                onclick="changeStep(1)">Next</button>
                        </div>
                    </div>
                    <!-- Step 2 -->
                    <div class="form-step hidden" id="step-2">
                        <p style="text-align: center; padding-bottom: 30px; font-weight: bold;">Upload Patient Diagnosis from Developmental Pediatrician</p>
                        <p style="text-align: center; padding-bottom: 30px; color: green; font-weight: bold; font-size: 20px;">STEP 2</p>
                        <div class="mb-4">
                            <label for="consultation_photo"
                                class="block text-sm font-medium text-gray-700">Upload Here (Required)</label>
                            <input type="file" id="consultation_photo" name="consultation_photo"
                                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                class="w-full p-3 border border-gray-300 rounded-md" required />
                        </div>
                        <div class="mb-4">
                            <label for="additional_file_1"
                                class="block text-sm font-medium text-gray-700">Upload Additional File (Optional)</label>
                            <input type="file" id="additional_file_1" name="additional_file_1"
                                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                class="w-full p-3 border border-gray-300 rounded-md" />
                        </div>
                        <div class="mb-4">
                            <label for="additional_file_2"
                                class="block text-sm font-medium text-gray-700">Upload Another File (Optional)</label>
                            <input type="file" id="additional_file_2" name="additional_file_2"
                                accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                class="w-full p-3 border border-gray-300 rounded-md" />
                        </div>
                        <div class="flex justify-between mt-6">
                            <button type="button"
                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md"
                                onclick="changeStep(-1)">Back</button>
                            <button type="button"
                                class="bg-blue-600 text-white px-4 py-2 rounded-md"
                                onclick="changeStep(1)">Next</button>
                        </div>
                    </div>
                    <!-- Step 3 -->
                    <div class="form-step hidden" id="step-3">
                        <p style="text-align: center; padding-bottom: 30px; font-weight: bold;">Choose The Date for Your Child's Journey</p>
                        <p style="text-align: center; padding-bottom: 30px; color: green; font-weight: bold; font-size: 20px;">STEP 3</p>
                        <div class="mb-4">
                            <label for="bookDate"
                                class="block text-sm font-medium text-gray-700">Book a Date</label>
                            <input type="date" id="bookDate" name="bookDate"
                                class="w-full p-3 border border-gray-300 rounded-md" required />
                        </div>
                        <div class="mb-4 flex gap-4">
                            <div class="w-1/2">
                                <label for="startTime"
                                    class="block text-sm font-medium text-gray-700">Start Time</label>
                                <select id="startTime" name="startTime"
                                    class="w-full p-3 border border-gray-300 rounded-md" required>
                                    <option value="">Select start time</option>
                                </select>
                            </div>
                            <div class="w-1/2">
                                <label for="endTime"
                                    class="block text-sm font-medium text-gray-700">End Time</label>
                                <select id="endTime" name="endTime"
                                    class="w-full p-3 border border-gray-300 rounded-md" required>
                                    <option value="">Select end time</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-6 flex justify-center">
                            <div class="bg-white p-6 border border-gray-200 rounded-2xl shadow-md w-full max-w-md">
                                <label class="block text-lg font-semibold text-gray-800 mb-4 text-center">Payment Method</label>
                                <div class="flex gap-6 justify-center">
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="paymentMethod" value="cash" required class="accent-blue-600 w-5 h-5">
                                        <span class="text-gray-700 text-base">Cash</span>
                                    </label>
                                    <label class="flex items-center gap-2 cursor-pointer">
                                        <input type="radio" name="paymentMethod" value="e_payment" required class="accent-blue-600 w-5 h-5">
                                        <span class="text-gray-700 text-base">E-Payment</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between mt-6">
                            <button type="button"
                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md"
                                onclick="changeStep(-1)">Back</button>
                            <button type="submit"
                                class="bg-green-600 text-white px-4 py-2 rounded-md">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
<script>
document.getElementById("appointmentType").addEventListener("change", function () {
    const appointmentType = this.value;
    const centerId = document.getElementById("centerId").value; // use selected center

    if (appointmentType === "" || centerId === "") {
        document.getElementById("appointmentPrice").innerHTML = "";
        return;
    }

    fetch("../controller/get_appointment_prices.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `appointmentType=${encodeURIComponent(appointmentType)}&centerId=${encodeURIComponent(centerId)}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById("appointmentPrice").innerHTML =
                `Price: <span class="font-bold text-green-700">₱${data.price}</span> + ` +
                `<span class="font-bold text-blue-700">₱${data.professional_fee} Professional Fee</span>`;
        } else {
            document.getElementById("appointmentPrice").innerHTML =
                `<span class='text-red-600'>${data.message}</span>`;
        }
    })
    .catch(error => {
        console.error("Fetch error:", error);
        document.getElementById("appointmentPrice").innerHTML =
            `<span class='text-red-600'>Error retrieving price</span>`;
    });
});

</script>





<script>
    // Convert time to 12-hour format
    function convertTo12HourFormat(time) {
        const [hours, minutes] = time.split(':');
        const hour = parseInt(hours);
        const suffix = hour >= 12 ? 'PM' : 'AM';
        const hour12 = hour % 12 === 0 ? 12 : hour % 12;
        const minute = minutes.padStart(2, '0');
        return `${hour12}:${minute} ${suffix}`;
    }

    // Check availability via fetch
    async function checkAvailability(centerId, date, startTime, endTime) {
        try {
            const response = await fetch('../controller/check_availability_controller.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    centerId: centerId,
                    bookDate: date,
                    startTime: startTime,
                    endTime: endTime
                })
            });
            const data = await response.json();
            return data;
        } catch (error) {
            console.error('Error checking availability:', error);
            return { available: false, message: 'Error checking availability' };
        }
    }

    // Populate available time slots
async function populateAvailableTimeSlots(centerId, date) {
    const startTimeSelect = document.getElementById('startTime');
    const endTimeSelect = document.getElementById('endTime');

    // Show loading state
    startTimeSelect.innerHTML = '<option value="">Loading...</option>';
    endTimeSelect.innerHTML = '<option value="">Loading...</option>';

    // Find the center and its operating hours
    const center = centers.find(c => c.center_id == centerId);
    if (!center || !center.operating_hours || center.operating_hours.length === 0) {
        startTimeSelect.innerHTML = '<option value="">No operating hours available</option>';
        endTimeSelect.innerHTML = '<option value="">No operating hours available</option>';
        return;
    }

    // Get operating hours for the selected day
    const selectedDate = new Date(date);
    const dayName = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'][selectedDate.getDay()];
    const operatingHours = center.operating_hours.find(h => h.day_of_week === dayName);

    if (!operatingHours) {
        startTimeSelect.innerHTML = '<option value="">Center is closed on this day</option>';
        endTimeSelect.innerHTML = '<option value="">Center is closed on this day</option>';
        return;
    }

    // Generate time slots within operating hours (15-minute intervals, 1-hour appointments)
    const operatingStart = new Date(`${date}T${operatingHours.start_time}`);
    const operatingEnd = new Date(`${date}T${operatingHours.end_time}`);
    const now = new Date();

    const isToday = selectedDate.toDateString() === now.toDateString();

    const timeSlots = [];
    let currentTime = new Date(operatingStart);

    while (currentTime < operatingEnd) {
        const nextSlot = new Date(currentTime.getTime() + 60 * 60 * 1000); // 1-hour slot
        if (nextSlot <= operatingEnd) {
            // ✅ Exclude past times if the date is today
            if (!isToday || currentTime.getTime() > now.getTime()) {
                timeSlots.push({
                    start: currentTime.toTimeString().slice(0, 5),
                    end: nextSlot.toTimeString().slice(0, 5)
                });
            }
        }
        currentTime.setTime(currentTime.getTime() + 15 * 60 * 1000); // Move to next 15-min step
    }

    if (timeSlots.length === 0) {
        startTimeSelect.innerHTML = '<option value="">No available slots</option>';
        endTimeSelect.innerHTML = '<option value="">No available slots</option>';
        return;
    }

    // Check availability for all slots concurrently
    const availabilityPromises = timeSlots.map(slot =>
        checkAvailability(centerId, date, slot.start, slot.end).then(availability => ({
            ...slot,
            available: availability.available,
            message: availability.message
        }))
    );

    const availabilityResults = await Promise.all(availabilityPromises);

    // Filter only available slots
    const availableSlots = availabilityResults.filter(slot => slot.available);

    if (availableSlots.length === 0) {
        startTimeSelect.innerHTML = '<option value="">No available slots</option>';
        endTimeSelect.innerHTML = '<option value="">No available slots</option>';
        return;
    }

    // Populate dropdowns
    startTimeSelect.innerHTML = '<option value="">Select start time</option>';
    endTimeSelect.innerHTML = '<option value="">Select end time</option>';
    availableSlots.forEach(slot => {
        const startOption = document.createElement('option');
        startOption.value = slot.start;
        startOption.textContent = convertTo12HourFormat(slot.start);
        startTimeSelect.appendChild(startOption);

        const endOption = document.createElement('option');
        endOption.value = slot.end;
        endOption.textContent = convertTo12HourFormat(slot.end);
        endTimeSelect.appendChild(endOption);
    });
}

    // Initialize centers data
    const isLoggedIn = <?php echo isset($_SESSION['username']) ? 'true' : 'false'; ?>;
    const centers = <?php echo json_encode($centers); ?>;
    const data = {};
    centers.forEach(center => {
        const logoPath = center.logo.replace(/\\\//g, '/');
        let operatingHours = '';
if (center.operating_hours && center.operating_hours.length > 0) {
    operatingHours = `
    <div class="mt-4">
        <h3 class="text-lg font-semibold text-gray-800">Operating Hours</h3>
        <ul class="space-y-2">
            ${center.operating_hours.map(hours => {
                // If there’s a close reason, show it clearly
                if (hours.close_reason && hours.close_reason.trim() !== "") {
                    return `
                        <li class="text-sm text-gray-600">
                            <strong>${hours.day_of_week}:</strong> 
                            <span class="text-red-600 font-medium">Closed (${hours.close_reason})</span>
                        </li>
                    `;
                } else {
                    return `
                        <li class="text-sm text-gray-600">
                            <strong>${hours.day_of_week}:</strong> 
                            ${convertTo12HourFormat(hours.start_time)} - ${convertTo12HourFormat(hours.end_time)}
                        </li>
                    `;
                }
            }).join('')}
        </ul>
    </div>
    `;
} else {
            operatingHours = `
            <div class="mt-4">
                <h3 class="text-lg font-semibold text-gray-800">Operating Hours</h3>
                <p class="text-sm text-gray-600">No operating hours available.</p>
            </div>
            `;
        }
        const messageButton = isLoggedIn ? `
            <div class="ml-auto">
                <button
                    class="text-white px-4 py-2 rounded-lg bg-[#44525D] hover:bg-[#556673]"
                    onclick="showChatboxInitial('INITIAL_MESSAGE', '${center.center_name}', '${logoPath}', '3', '${center.center_id}', '<?php echo isset($userid) ? $userid : '' ?>')"
                >
                    Message
                </button>
            </div>
        ` : '';

        data[center.center_id] = `
            <div class="flex items-center gap-3 w-full mb-2">
                <img src="${logoPath}" alt="${center.center_name}" class="w-10 h-10 rounded-full">
                <div class="flex flex-col">
                    <p class="font-semibold">${center.center_name}</p>
                    <p class="text-sm text-gray-500">${center.full_address}</p>
                </div>
                ${messageButton}
            </div>
            <p class="mb-4 text-gray-700">${center.description || 'No description available.'}</p>
            <div class="space-y-3">
                <p><strong>Email:</strong> ${center.email}</p>
                <p><strong>Phone:</strong> ${center.mobile_number}</p>
            </div>
            ${operatingHours}
            <button class="mt-6 text-white px-4 py-2 rounded-lg bg-[#44525D] hover:bg-[#556673]" onclick="openModal('${center.center_id}')">Book an Appointment</button>
        `;
    });

    // Render sidebar
    function renderSidebar(filteredCenters) {
        const sidebar = document.getElementById('centerSidebarList');
        sidebar.innerHTML = '';
        if (filteredCenters.length === 0) {
            sidebar.innerHTML = '<li class="text-gray-500">No centers found.</li>';
            document.getElementById('main-content').innerHTML = '<p>No info available</p>';
            return;
        }
        filteredCenters.forEach(center => {
            const li = document.createElement('li');
            const logoPath =
            center?.logo && center.logo.trim() !== ''
                ? center.logo.replace(/\\/g, '/')
                : '../images/static-resources/no-profile-icon.jpg';
            li.className = "flex items-center gap-3 cursor-pointer";
            li.setAttribute('data-id', center.center_id);
            li.innerHTML = `
                <img src="${logoPath}" alt="${center.center_name}" class="w-10 h-10 rounded-full">
                <div>
                    <p class="font-semibold">${center.center_name}</p>
                    <p class="text-sm text-gray-500">${center.full_address}</p>
                </div>
            `;
            sidebar.appendChild(li);
        });
        document.querySelectorAll('aside li[data-id]').forEach(item => {
            item.addEventListener('click', () => {
                const key = item.getAttribute('data-id');
                document.getElementById('main-content').innerHTML = data[key] || '<p>No info available</p>';
            });
        });
    }

    renderSidebar(centers);
    if (centers.length > 0) {
        document.getElementById('main-content').innerHTML = data[centers[0].center_id];
    }

    // Search filter
    function filterCenters() {
        const searchValue = document.getElementById('centerSearchInput').value.trim().toLowerCase();
        const filtered = centers.filter(center =>
            center.center_name.toLowerCase().includes(searchValue) ||
            center.full_address.toLowerCase().includes(searchValue)
        );
        renderSidebar(filtered);
        if (filtered.length > 0) {
            document.getElementById('main-content').innerHTML = data[filtered[0].center_id];
        }
    }

    document.getElementById('centerSearchInput').addEventListener('input', filterCenters);

    // Modal handling
    let selectedCenterId = '';
    let currentStep = 1;

    function openModal(centerId) {
        if (isLoggedIn) {
            selectedCenterId = centerId;
            document.getElementById('centerId').value = centerId;
            document.getElementById('appointmentModal').classList.remove('hidden');
            // Reset to step 1
            currentStep = 1;
            showStep(currentStep);
            // Set date to today and trigger time slot population
            const bookDateInput = document.getElementById('bookDate');
            const today = new Date().toISOString().split('T')[0];
            bookDateInput.value = today;
            bookDateInput.dispatchEvent(new Event('change'));
        } else {
            window.location.href = '../pages/login.php';
        }
    }

    function closeModal() {
        document.getElementById('appointmentModal').classList.add('hidden');
        document.getElementById('appointmentForm').reset();
        currentStep = 1;
        showStep(currentStep);
    }

    window.addEventListener('click', (event) => {
        const modal = document.getElementById('appointmentModal');
        if (event.target === modal) {
            closeModal();
        }
    });

    // Form step handling
    function showStep(step) {
        document.querySelectorAll('.form-step').forEach((el, i) => {
            el.classList.toggle('hidden', i !== step - 1);
        });
    }

    function changeStep(dir) {
        const currentFormStep = document.querySelector(`.form-step:not(.hidden)`);
        if (dir === 1) {
            const inputs = currentFormStep.querySelectorAll('input, select, textarea');
            let isValid = true;
            inputs.forEach(input => {
                if (!input.checkValidity()) {
                    input.reportValidity();
                    isValid = false;
                }
                if (input.id === 'age') {
                    const age = parseInt(input.value, 10);
                    if (isNaN(age) || age < 4 || age > 14) {
                        input.setCustomValidity('Age must be between 4 and 14 years old');
                        input.reportValidity();
                        isValid = false;
                    } else {
                        input.setCustomValidity('');
                    }
                }
            });
            if (currentFormStep.id === 'step-3') {
                const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked');
                if (!paymentMethod) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Payment Method Required',
                        text: 'Please select a payment method.',
                        confirmButtonColor: '#3085d6'
                    });
                    isValid = false;
                }
            }
            if (!isValid) return;
        }
        currentStep += dir;
        showStep(currentStep);
    }

    // Age calculation
    document.getElementById('birthDate').addEventListener('change', function () {
        const birthDate = new Date(this.value);
        const today = new Date();
        let age = today.getFullYear() - birthDate.getFullYear();
        const m = today.getMonth() - birthDate.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
            age--;
        }
        if (!isNaN(age) && age >= 4 && age <= 14) {
            document.getElementById('age').value = age;
        } else {
            document.getElementById('age').value = '';
            this.value = '';
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Age',
                text: 'Age must be between 4 and 14 years old.',
                confirmButtonColor: '#3085d6'
            });
        }
    });

    // Relationship note toggle
    function toggleOtherRelationshipNote() {
        const select = document.getElementById('relationship');
        const noteDiv = document.getElementById('otherRelationshipNote');
        const noteInput = document.getElementById('relationship_note');
        if (select.value === 'Others') {
            noteDiv.classList.remove('hidden');
            noteInput.required = true;
        } else {
            noteDiv.classList.add('hidden');
            noteInput.required = false;
            noteInput.value = '';
        }
    }

    // Date and time event listeners
    document.addEventListener('DOMContentLoaded', function() {
        const bookDateInput = document.getElementById('bookDate');
        const startTimeSelect = document.getElementById('startTime');
        const endTimeSelect = document.getElementById('endTime');

        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        bookDateInput.setAttribute('min', today);

        // Update time slots when date changes
        bookDateInput.addEventListener('change', async function() {
            const date = this.value;
            const centerId = document.getElementById('centerId').value;
            if (centerId && date) {
                const selectedDate = new Date(date);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                // if (selectedDate < today) {
                //     this.value = today.toISOString().split('T')[0];
                //     Swal.fire({
                //         icon: 'warning',
                //         title: 'Invalid Date',
                //         text: 'Cannot select a past date.',
                //         confirmButtonColor: '#3085d6'
                //     });
                //     return;
                // }
                await populateAvailableTimeSlots(centerId, date);
                startTimeSelect.dispatchEvent(new Event('change'));
            }
        });

        // Filter end times based on start time
        startTimeSelect.addEventListener('change', function() {
            const selectedStart = this.value;
            const endOptions = Array.from(endTimeSelect.options).slice(1); // Skip placeholder
            endTimeSelect.innerHTML = '<option value="">Select end time</option>';
            endOptions.forEach(option => {
                if (option.value > selectedStart) {
                    endTimeSelect.appendChild(option.cloneNode(true));
                }
            });
        });

        // Real-time validation for time selections
        startTimeSelect.addEventListener('change', async function() {
            const centerId = document.getElementById('centerId').value;
            const date = bookDateInput.value;
            const startTime = this.value;
            const endTime = endTimeSelect.value;
            if (centerId && date && startTime && endTime) {
                const availability = await checkAvailability(centerId, date, startTime, endTime);
                if (!availability.available) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Slot Unavailable',
                        text: availability.message,
                        confirmButtonColor: '#3085d6'
                    });
                    this.value = '';
                    endTimeSelect.value = '';
                    startTimeSelect.dispatchEvent(new Event('change'));
                }
            }
        });

        endTimeSelect.addEventListener('change', async function() {
            const centerId = document.getElementById('centerId').value;
            const date = bookDateInput.value;
            const startTime = startTimeSelect.value;
            const endTime = this.value;
            if (centerId && date && startTime && endTime) {
                const availability = await checkAvailability(centerId, date, startTime, endTime);
                if (!availability.available) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Slot Unavailable',
                        text: availability.message,
                        confirmButtonColor: '#3085d6'
                    });
                    this.value = '';
                }
            }
        });
    });

  

    // Form submission
    document.getElementById('appointmentForm').addEventListener('submit', function (e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        fetch(form.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Appointment Booked!',
                    text: 'Your appointment has been successfully scheduled.',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'OK'
                }).then(() => {
                    form.reset();
                    closeModal();
                    const guardianId = data.guardianId;
                    
                    const centerId = data.centerId;
                    
                    const childId = data.childId;
                    const appointmentType = data.appointmentType;
                    const paymentMethod = data.paymentMethod;
                    window.location.href = `../controller/payment_controller.php?guardianId=${guardianId}&centerId=${centerId}&appointmentType=${appointmentType}&paymentMethod=${paymentMethod}&childId=${childId}`;
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Something went wrong!',
                    text: data.message || 'Unable to book appointment. Please try again later.',
                    confirmButtonColor: '#3085d6'
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Network Error',
                text: 'Could not connect to the server. Please try again.',
                confirmButtonColor: '#3085d6'
            });
        });
    });
</script>

<script>
document.getElementById('Child').addEventListener('change', function() {
    const childId = this.value;
    if (!childId) {
        document.getElementById('age').value = '';
        document.getElementById('relationship').value = '';
        document.getElementById('birthDate').value = '';
        return;
    }

    fetch('../controller/get_child_info.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'child_id=' + encodeURIComponent(childId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('age').value = data.age;
            document.getElementById('relationship').value = data.relationship;
            document.getElementById('birthDate').value = data.child_dob;
             document.getElementById('PatientFullName').value = data.child_fullname;



        } else {
            console.error(data.message);
            document.getElementById('age').value = '';
            document.getElementById('relationship').value = '';
            document.getElementById('birthDate').value = '';
            document.getElementById('PatientFullName').value = '';
        }
    })
    .catch(err => console.error('Error fetching child info:', err));
});
</script>
</html>