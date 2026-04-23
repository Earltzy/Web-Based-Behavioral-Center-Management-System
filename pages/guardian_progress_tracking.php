<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
include '../components/header.php';
include '../connection/dbconnection.php';

// ✅ Get guardian ID from username
$username = $_SESSION['username'];
$getGuardian = $conn->prepare("SELECT id FROM user WHERE username = ?");
$getGuardian->bind_param("s", $username);
$getGuardian->execute();
$resGuardian = $getGuardian->get_result();
$guardianId = 0;
if ($resGuardian->num_rows > 0) {
    $guardianId = $resGuardian->fetch_assoc()['id'];
}
$getGuardian->close();

// Get time period filter and selected patient FROM GET PARAMS
$timeFilter = $_GET['time_filter'] ?? 'all';
$selectedPatient = $_GET['patient'] ?? '';

// ✅ FIXED: Improved delete handler with proper parameter preservation
if (isset($_POST['delete_progress'])) {
    $progressId = $_POST['progress_id'];
    
    // Get the progress record to verify ownership
    $checkProgress = $conn->prepare("
        SELECT pp.Id, a.patient_name 
        FROM patient_progress pp 
        JOIN appointments a ON pp.appointment_id = a.id 
        WHERE pp.Id = ? AND a.guardianId = ?
    ");
    $checkProgress->bind_param("ii", $progressId, $guardianId);
    $checkProgress->execute();
    $checkResult = $checkProgress->get_result();
    
    if ($checkResult->num_rows > 0) {
        // Delete the progress record
        $deleteStmt = $conn->prepare("DELETE FROM patient_progress WHERE Id = ?");
        $deleteStmt->bind_param("i", $progressId);
        
        if ($deleteStmt->execute()) {
            $_SESSION['message'] = "Progress record deleted successfully";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Error deleting progress record";
            $_SESSION['message_type'] = "error";
        }
        $deleteStmt->close();
    } else {
        $_SESSION['message'] = "Progress record not found or access denied";
        $_SESSION['message_type'] = "error";
    }
    
    $checkProgress->close();
    
    // ✅ FIXED: Proper redirect with ALL current GET parameters
    $redirectParams = [];
    if (!empty($_GET['patient'])) {
        $redirectParams[] = 'patient=' . urlencode($_GET['patient']);
    }
    if (!empty($_GET['time_filter'])) {
        $redirectParams[] = 'time_filter=' . urlencode($_GET['time_filter']);
    }
    
    $redirectUrl = $_SERVER['PHP_SELF'];
    if (!empty($redirectParams)) {
        $redirectUrl .= '?' . implode('&', $redirectParams);
    }
    
    header("Location: " . $redirectUrl);
    exit();
}

// ✅ FIXED: Better data processing for graphs and patient selection
$sqlProgress = "SELECT 
    pp.Id,
    a.patient_name,
    pp.Date,
    pp.Details,
    pp.appointment_id,
    u.first_name,
    u.last_name
FROM `patient_progress` pp
LEFT JOIN `appointments` a ON pp.appointment_id = a.id
LEFT JOIN `user` u ON pp.therapist_id = u.id
WHERE a.guardianId = ?
ORDER BY pp.Date DESC, pp.Id DESC";

$stmtProgress = $conn->prepare($sqlProgress);
$stmtProgress->bind_param("i", $guardianId);
$stmtProgress->execute();
$resultProgress = $stmtProgress->get_result();

$patientProgress = [];
$patientData = [];
$allPatients = [];
$sessionCounter = []; // Track session numbers per patient

if ($resultProgress->num_rows > 0) {
    while ($row = $resultProgress->fetch_assoc()) {
        $patientProgress[] = $row;
        
        $patientName = $row['patient_name'];
        $sessionDate = $row['Date'];
        
        // ✅ FIXED: Initialize session counter for patient
        if (!isset($sessionCounter[$patientName])) {
            $sessionCounter[$patientName] = [];
        }
        
        // ✅ FIXED: Count sessions properly - each progress record is a session
        $sessionKey = $sessionDate . '_' . $row['appointment_id'];
        if (!in_array($sessionKey, $sessionCounter[$patientName])) {
            $sessionCounter[$patientName][] = $sessionKey;
        }
        
        // Add to all patients list
        if (!in_array($patientName, $allPatients)) {
            $allPatients[] = $patientName;
        }
        
        // Process progress details
        $details = json_decode($row['Details'], true);
        if (is_array($details) && !empty($details)) {
            if (!isset($patientData[$patientName])) {
                $patientData[$patientName] = [];
            }
            
            // ✅ FIXED: Store session data with proper structure
            $sessionScores = [];
            $sessionTotal = 0;
            $validScores = 0;
            
            foreach ($details as $item) {
                if (!empty($item['score']) && is_numeric($item['score'])) {
                    $score = (float)$item['score'];
                    $sessionScores[] = $score;
                    $sessionTotal += $score;
                    $validScores++;
                }
            }
            
            if ($validScores > 0) {
                $sessionAverage = round($sessionTotal / $validScores, 2);
                $patientData[$patientName][] = [
                    'date' => $sessionDate,
                    'session_date' => $sessionDate,
                    'average_score' => $sessionAverage,
                    'scores' => $sessionScores,
                    'total_activities' => count($details),
                    'timestamp' => strtotime($sessionDate),
                    'details' => $details
                ];
            }
        }
    }
} else {
    // If no progress records found, still get patient names from appointments
    $patient_sql = "SELECT DISTINCT patient_name FROM appointments WHERE guardianId = ?";
    $patient_stmt = $conn->prepare($patient_sql);
    $patient_stmt->bind_param("i", $guardianId);
    $patient_stmt->execute();
    $patient_result = $patient_stmt->get_result();
    
    while ($row = $patient_result->fetch_assoc()) {
        if (!in_array($row['patient_name'], $allPatients)) {
            $allPatients[] = $row['patient_name'];
        }
    }
    $patient_stmt->close();
}
$stmtProgress->close();

// Process data for graph - separate graphs for each patient
$individualChartData = [];

// Function to determine status based on score
function getScoreStatus($score) {

    // ✅ Score is missing / no session data recorded
    if ($score === null || $score === "") {
        return ['status' => 'no data', 'color' => 'gray', 'icon' => '—'];
    }

    // ✅ Valid score ranges
    if ($score >= 0 && $score <= 3) {
        return ['status' => 'declining', 'color' => 'red', 'icon' => '↓'];
    } 
    elseif ($score >= 4 && $score <= 6) {
        return ['status' => 'stable', 'color' => 'orange', 'icon' => '→'];
    } 
    elseif ($score >= 7 && $score <= 10) {
        return ['status' => 'improving', 'color' => 'green', 'icon' => '↑'];
    }

    // ✅ Anything outside 0–10
    return ['status' => 'unknown', 'color' => 'gray', 'icon' => '?'];
}


// ✅ FIXED: Process data for each patient with proper session counting
$individualChartData = [];

foreach ($allPatients as $patientName) {
    // ✅ FIXED: Count ALL sessions for this patient
    $totalSessions = isset($sessionCounter[$patientName]) ? count($sessionCounter[$patientName]) : 0;
    
    // Get patient's progress data
    $patientSessions = isset($patientData[$patientName]) ? $patientData[$patientName] : [];
    
    // ✅ FIXED: Sort sessions by date to ensure correct order (newest first for current score)
    usort($patientSessions, function($a, $b) {
        return strtotime($b['date']) - strtotime($a['date']); // Descending order for latest first
    });
    
    // ✅ FIXED: Get current score from LATEST session
    $currentScore = 0;
    $latestSessionDate = 'No sessions';
    if (!empty($patientSessions)) {
        $latestSession = $patientSessions[0]; // First one is latest due to descending sort
        $currentScore = $latestSession['average_score'];
        $latestSessionDate = date('M j, Y', strtotime($latestSession['date']));
    }
    
    // ✅ FIXED: Calculate weekly average for overall status
    $weeklyScores = [];
    $currentWeekStart = strtotime('monday this week');
    $currentWeekEnd = strtotime('sunday this week');
    
    foreach ($patientSessions as $session) {
        $sessionTimestamp = $session['timestamp'];
        // Check if session is in current week
        if ($sessionTimestamp >= $currentWeekStart && $sessionTimestamp <= $currentWeekEnd) {
            $weeklyScores[] = $session['average_score'];
        }
    }
    
    $weeklyAverage = 0;
    if (!empty($weeklyScores)) {
        $weeklyAverage = round(array_sum($weeklyScores) / count($weeklyScores), 2);
    }
    
    // Now sort sessions ascending for display
    usort($patientSessions, function($a, $b) {
        return strtotime($a['date']) - strtotime($b['date']); // Ascending order for display
    });
    
    // Process sessions for display
    $sessionDetails = [];
    $chartLabels = [];
    $chartScores = [];
    $allSessionDates = [];
    
    $sessionNumber = 1;
    foreach ($patientSessions as $session) {
        $sessionDate = date('M j, Y', strtotime($session['date']));
        $allSessionDates[] = $session['date'];
        
        $sessionStatus = getScoreStatus($session['average_score']);
        
        // Check if this is the latest session
        $isLatest = ($sessionDate === $latestSessionDate);
        
        $sessionDetails[] = [
            'sessionNumber' => $sessionNumber,
            'date' => $sessionDate,
            'averageScore' => $session['average_score'],
            'totalActivities' => $session['total_activities'],
            'status' => $sessionStatus,
            'raw_date' => $session['date'],
            'isLatest' => $isLatest
        ];
        
        // Apply time filter for chart data
        $sessionTimestamp = $session['timestamp'];
        $includeInChart = false;
        $now = time();
        
        switch ($timeFilter) {
            case 'week':
                $cutoff = $now - (7 * 24 * 60 * 60);
                $includeInChart = $sessionTimestamp >= $cutoff;
                break;
            case 'month':
                $cutoff = $now - (30 * 24 * 60 * 60);
                $includeInChart = $sessionTimestamp >= $cutoff;
                break;
            case '3months':
                $cutoff = $now - (90 * 24 * 60 * 60);
                $includeInChart = $sessionTimestamp >= $cutoff;
                break;
            case '6months':
                $cutoff = $now - (180 * 24 * 60 * 60);
                $includeInChart = $sessionTimestamp >= $cutoff;
                break;
            case 'year':
                $cutoff = $now - (365 * 24 * 60 * 60);
                $includeInChart = $sessionTimestamp >= $cutoff;
                break;
            default: // 'all'
                $includeInChart = true;
                break;
        }
        
        if ($includeInChart) {
            $chartLabels[] = "Session " . $sessionNumber . " (" . $sessionDate . ")";
            $chartScores[] = $session['average_score'];
        }
        
        $sessionNumber++;
    }
    
    // ✅ FIXED: Calculate average score across all sessions
    $averageScore = 0;
    if (!empty($chartScores)) {
        $averageScore = round(array_sum($chartScores) / count($chartScores), 2);
    }
    
    $currentStatus = getScoreStatus($currentScore);
    $averageStatus = getScoreStatus($averageScore);
    $weeklyStatus = getScoreStatus($weeklyAverage);
    

    $overallTrend = $averageStatus;

    
    $individualChartData[$patientName] = [
        'labels' => $chartLabels,
        'scores' => $chartScores,
        'sessionDetails' => $sessionDetails,
        'currentScore' => $currentScore, // Latest session's score
        'averageScore' => $averageScore, // All-time average
        'weeklyAverage' => $weeklyAverage, // Current week average
        'totalSessions' => $totalSessions,
        'sessionsWithScores' => count($patientSessions),
        'currentStatus' => $currentStatus,
        'averageStatus' => $averageStatus,
        'weeklyStatus' => $weeklyStatus,
        'overallTrend' => $overallTrend,
        'firstSessionDate' => !empty($allSessionDates) ? date('M j, Y', strtotime($allSessionDates[0])) : 'No sessions',
        'lastSessionDate' => !empty($allSessionDates) ? date('M j, Y', strtotime(end($allSessionDates))) : 'No sessions',
        'latestSessionDate' => $latestSessionDate
    ];
}

// Get selected patient from URL or default to first patient
if (empty($selectedPatient) && count($allPatients) > 0) {
    $selectedPatient = $allPatients[0];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Patient Progress Tracking</title>
    <!-- Add Chart.js for the graph -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Add jsPDF for download functionality -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <!-- Add SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50">
<?php include '../components/navbar_guardian.php'; ?>

<!-- 📊 Patient Selection Dropdown -->
<div class="w-3/4 mx-auto mt-[20px]">
    <div class="bg-white shadow p-6 rounded-lg mb-6">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Select Patient</h3>
        
        <?php if (!empty($allPatients)): ?>
        <div class="flex items-center space-x-4">
            <label for="patientSelect" class="text-sm font-medium text-gray-700">Choose a patient:</label>
            <select id="patientSelect" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none text-gray-700 min-w-[200px]">
                <?php foreach ($allPatients as $patient): ?>
                    <option value="<?= htmlspecialchars($patient) ?>" 
                        <?= $selectedPatient === $patient ? 'selected' : '' ?>>
                        <?= htmlspecialchars($patient) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            
            <!-- Time Filter -->
            <label for="timeFilter" class="text-sm font-medium text-gray-700">Time Period:</label>
            <select id="timeFilter" class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none text-gray-700">
                <option value="all" <?= $timeFilter === 'all' ? 'selected' : '' ?>>All Time</option>
                <option value="week" <?= $timeFilter === 'week' ? 'selected' : '' ?>>Last Week</option>
                <option value="month" <?= $timeFilter === 'month' ? 'selected' : '' ?>>Last Month</option>
                <option value="3months" <?= $timeFilter === '3months' ? 'selected' : '' ?>>Last 3 Months</option>
                <option value="6months" <?= $timeFilter === '6months' ? 'selected' : '' ?>>Last 6 Months</option>
                <option value="year" <?= $timeFilter === 'year' ? 'selected' : '' ?>>Last Year</option>
            </select>
            
            <!-- Quick Stats Summary -->
            <div class="ml-auto flex space-x-4 text-sm">
                <div class="text-center">
                    <div class="text-gray-600">Total Patients</div>
                    <div class="text-lg font-bold text-blue-600"><?= count($allPatients) ?></div>
                </div>
                
                <!-- Sessions Count -->
                <div class="text-center">
                    <div class="text-gray-600">Sessions</div>
                    <?php if ($selectedPatient && isset($individualChartData[$selectedPatient])): 
                        $chartData = $individualChartData[$selectedPatient];
                    ?>
                        <div class="text-lg font-bold text-purple-600"><?= $chartData['totalSessions'] ?></div>
                        <div class="text-xs text-green-600">
                            <?= $chartData['sessionsWithScores'] ?> with scores
                        </div>
                    <?php else: ?>
                        <div class="text-lg font-bold text-gray-400">0</div>
                        <div class="text-xs text-gray-400">No sessions</div>
                    <?php endif; ?>
                </div>
                
                <!-- Current Status -->
                <div class="text-center">
                    <div class="text-gray-600">Overall Status</div>
                    <?php
                        if (
                            $selectedPatient &&
                            isset($individualChartData[$selectedPatient]) &&
                            $individualChartData[$selectedPatient]['sessionsWithScores'] > 0
                        ):
                            $chartData = $individualChartData[$selectedPatient];
                        ?>
                        <div class="text-lg font-bold 
                            <?= $chartData['overallTrend']['color'] === 'green' ? 'text-green-600' : 
                               ($chartData['overallTrend']['color'] === 'red' ? 'text-red-600' : 'text-orange-600') ?>">
                            <?= ucfirst($chartData['overallTrend']['status']) ?>
                        </div>
                        <div class="text-xs text-gray-500">
                            Weekly Avg: <?= $chartData['weeklyAverage'] ?>
                        </div>
                    <?php else: ?>
                        <div class="text-lg font-bold text-gray-400">No Data</div>
                        <div class="text-xs text-gray-400">Select a patient</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php else: ?>
            <p class="text-gray-500">No patients found.</p>
        <?php endif; ?>
    </div>
</div>

<!-- 📊 Progress Trend Graph for Selected Patient -->
<?php if (!empty($individualChartData) && $selectedPatient && isset($individualChartData[$selectedPatient])): ?>
<div class="w-3/4 mx-auto mb-6">
    <?php 
    $chartData = $individualChartData[$selectedPatient];
    $borderColor = $chartData['overallTrend']['color'] === 'green' ? '#10B981' : 
                  ($chartData['overallTrend']['color'] === 'red' ? '#EF4444' : '#F59E0B');
    $backgroundColor = $chartData['overallTrend']['color'] === 'green' ? 'rgba(16, 185, 129, 0.1)' : 
                      ($chartData['overallTrend']['color'] === 'red' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(245, 158, 11, 0.1)');
    ?>
    
    <div class="bg-white shadow p-6 rounded-lg">
        <!-- Patient Header with Overall Trend -->
        <div class="flex justify-between items-center mb-4">
            <h4 class="text-lg font-semibold text-gray-800">
                Progress Overview: <?= htmlspecialchars($selectedPatient) ?>
                <span class="text-sm font-normal text-gray-600 ml-2">
                    (<?= $timeFilter === 'all' ? 'All Time' : ucfirst($timeFilter) ?>)
                </span>
            </h4>
            <div class="flex items-center space-x-2">
                <span class="text-sm font-medium text-gray-600">Overall Status:</span>
                <span class="px-3 py-1 rounded-full text-sm font-semibold
                    <?= $chartData['overallTrend']['color'] === 'green' ? 'bg-green-100 text-green-800' : 
                       ($chartData['overallTrend']['color'] === 'red' ? 'bg-red-100 text-red-800' : 
                       ($chartData['overallTrend']['color'] === 'orange' ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-800')) ?>">
                    <?= $chartData['overallTrend']['icon'] ?> <?= ucfirst($chartData['overallTrend']['status']) ?>
                </span>
                <span class="text-xs text-gray-500">
                    (Based on all time average: <?= $chartData['weeklyAverage'] ?>)
                </span>
            </div>
        </div>
        
        <!-- Session Timeline -->
        <div class="mb-4 p-3 bg-blue-50 rounded-lg">
            <div class="flex justify-between text-sm text-blue-800">
                <div>
                    <strong>First Session:</strong> <?= $chartData['firstSessionDate'] ?>
                </div>
                <div>
                    <strong>Latest Session:</strong> <?= $chartData['latestSessionDate'] ?>
                </div>
                <div>
                    <strong>Total Sessions:</strong> <?= $chartData['totalSessions'] ?>
                </div>
            </div>
        </div>
        
        <?php if (!empty($chartData['scores'])): ?>
        <!-- Individual Chart Container -->
        <div class="relative h-64 mb-6">
            <canvas id="selectedPatientChart"></canvas>
        </div>
        
        <!-- Chart Summary with Specific Status -->
        <div class="mt-4 grid grid-cols-3 gap-4 text-center text-sm">
            <!-- Latest Session Score -->
            <div class="bg-gray-50 p-3 rounded-lg border">
                <div class="font-semibold text-gray-600 mb-1">Latest Session Score</div>
                <div class="text-xl font-bold 
                    <?= $chartData['currentStatus']['color'] === 'green' ? 'text-green-600' : 
                       ($chartData['currentStatus']['color'] === 'red' ? 'text-red-600' : 
                       ($chartData['currentStatus']['color'] === 'orange' ? 'text-orange-600' : 'text-gray-600')) ?>">
                    <?= $chartData['currentScore'] ?>
                </div>
                <div class="text-xs mt-1 
                    <?= $chartData['currentStatus']['color'] === 'green' ? 'text-green-600' : 
                       ($chartData['currentStatus']['color'] === 'red' ? 'text-red-600' : 
                       ($chartData['currentStatus']['color'] === 'orange' ? 'text-orange-600' : 'text-gray-600')) ?>">
                    <?= $chartData['currentStatus']['icon'] ?> <?= ucfirst($chartData['currentStatus']['status']) ?>
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    Most recent session
                </div>
            </div>
            
            <!-- Weekly Average Score -->
            <div class="bg-gray-50 p-3 rounded-lg border">
                <div class="font-semibold text-gray-600 mb-1">Weekly Average</div>
                <div class="text-xl font-bold 
                    <?= $chartData['weeklyStatus']['color'] === 'green' ? 'text-green-600' : 
                       ($chartData['weeklyStatus']['color'] === 'red' ? 'text-red-600' : 
                       ($chartData['weeklyStatus']['color'] === 'orange' ? 'text-orange-600' : 'text-gray-600')) ?>">
                    <?= $chartData['weeklyAverage'] ?>
                </div>
                <div class="text-xs mt-1 
                    <?= $chartData['weeklyStatus']['color'] === 'green' ? 'text-green-600' : 
                       ($chartData['weeklyStatus']['color'] === 'red' ? 'text-red-600' : 
                       ($chartData['weeklyStatus']['color'] === 'orange' ? 'text-orange-600' : 'text-gray-600')) ?>">
                    <?= $chartData['weeklyStatus']['icon'] ?> <?= ucfirst($chartData['weeklyStatus']['status']) ?>
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    This week's average
                </div>
            </div>
            
            <!-- All Time Average -->
            <div class="bg-gray-50 p-3 rounded-lg border">
                <div class="font-semibold text-gray-600 mb-1">All Time Average</div>
                <div class="text-xl font-bold 
                    <?= $chartData['averageStatus']['color'] === 'green' ? 'text-green-600' : 
                       ($chartData['averageStatus']['color'] === 'red' ? 'text-red-600' : 
                       ($chartData['averageStatus']['color'] === 'orange' ? 'text-orange-600' : 'text-gray-600')) ?>">
                    <?= $chartData['averageScore'] ?>
                </div>
                <div class="text-xs mt-1 
                    <?= $chartData['averageStatus']['color'] === 'green' ? 'text-green-600' : 
                       ($chartData['averageStatus']['color'] === 'red' ? 'text-red-600' : 
                       ($chartData['averageStatus']['color'] === 'orange' ? 'text-orange-600' : 'text-gray-600')) ?>">
                    <?= $chartData['averageStatus']['icon'] ?> <?= ucfirst($chartData['averageStatus']['status']) ?>
                </div>
                <div class="text-xs text-gray-500 mt-1">
                    Across all sessions
                </div>
            </div>
        </div>

        <!-- Score Range Legend -->
        <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
            <div class="bg-red-50 p-2 rounded border border-red-200">
                <div class="font-semibold text-red-700">0-3</div>
                <div class="text-red-600">Declining</div>
            </div>
            <div class="bg-orange-50 p-2 rounded border border-orange-200">
                <div class="font-semibold text-orange-700">4-6</div>
                <div class="text-orange-600">Stable</div>
            </div>
            <div class="bg-green-50 p-2 rounded border border-green-200">
                <div class="font-semibold text-green-700">7-10</div>
                <div class="text-green-600">Improving</div>
            </div>
        </div>
        <?php else: ?>
        <div class="text-center py-8 bg-yellow-50 rounded-lg">
            <p class="text-yellow-700">No score data available for graphing in this time period.</p>
            <p class="text-sm text-yellow-600 mt-2">Scores will appear here after therapists record progress data.</p>
        </div>
        <?php endif; ?>
        
        <!-- Session Details Table -->
        <div class="mt-6">
            <h5 class="font-semibold text-gray-700 mb-3">All Session Details (<?= count($chartData['sessionDetails']) ?> completed sessions)</h5>
            <div class="overflow-x-auto">
                <table class="w-full text-sm border border-gray-300">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="border px-3 py-2">Session</th>
                            <th class="border px-3 py-2">Date</th>
                            <th class="border px-3 py-2">Average Score</th>
                            <th class="border px-3 py-2">Status</th>
                            <th class="border px-3 py-2">Activities</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($chartData['sessionDetails'] as $index => $session): ?>
                        <tr class="border-b hover:bg-gray-50 <?= $session['isLatest'] ? 'bg-blue-50 border-l-4 border-l-blue-500 font-semibold' : '' ?>">
                            <td class="border px-3 py-2 text-center">
                                <?= $session['sessionNumber'] ?>
                                <?php if ($session['isLatest']): ?>
                                    <span class="inline-block ml-1 text-blue-600" title="Latest Session">★</span>
                                <?php endif; ?>
                            </td>
                            <td class="border px-3 py-2">
                                <?= $session['date'] ?>
                                <?php if ($session['isLatest']): ?>
                                    <span class="text-xs text-blue-600 block">(Latest)</span>
                                <?php endif; ?>
                            </td>
                            <td class="border px-3 py-2 text-center font-semibold
                                <?= $session['status']['color'] === 'green' ? 'text-green-700' : 
                                   ($session['status']['color'] === 'red' ? 'text-red-700' : 
                                   ($session['status']['color'] === 'orange' ? 'text-orange-700' : 'text-gray-700')) ?>">
                                <?= $session['averageScore'] > 0 ? $session['averageScore'] : 'N/A' ?>
                            </td>
                            <td class="border px-3 py-2 text-center">
                                <?php if ($session['averageScore'] > 0): ?>
                                <span class="px-2 py-1 rounded-full text-xs
                                    <?= $session['status']['color'] === 'green' ? 'bg-green-100 text-green-800' : 
                                       ($session['status']['color'] === 'red' ? 'bg-red-100 text-red-800' : 
                                       ($session['status']['color'] === 'orange' ? 'bg-orange-100 text-orange-800' : 'bg-gray-100 text-gray-800')) ?>">
                                    <?= $session['status']['icon'] ?> <?= ucfirst($session['status']['status']) ?>
                                </span>
                                <?php else: ?>
                                <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-800">
                                    No scores
                                </span>
                                <?php endif; ?>
                            </td>
                            <td class="border px-3 py-2 text-center"><?= $session['totalActivities'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php elseif (!empty($allPatients)): ?>
    <div class="w-3/4 mx-auto mb-6">
        <div class="bg-white shadow p-6 rounded-lg text-center">
            <p class="text-gray-500">Select a patient to view their progress graph.</p>
            <p class="text-sm text-gray-400 mt-2">This patient has progress records but no score data for graphing yet.</p>
        </div>
    </div>
<?php endif; ?>

<!-- 📋 Progress Tracking Data Table -->
<div class="w-3/4 bg-white shadow p-6 rounded-lg mb-8 mx-auto mb-[500px]">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold text-gray-800">Patient Progress Tracking</h3>
        
        <?php if (!empty($allPatients)): ?>
        <div class="flex items-center space-x-2">
            <span class="text-sm text-gray-600">Filter by patient:</span>
            <select id="tablePatientFilter" class="border border-gray-300 rounded-lg px-3 py-1 focus:ring-2 focus:ring-blue-500 focus:outline-none text-gray-700 text-sm">
                <option value="">All Patients</option>
                <?php foreach ($allPatients as $patient): ?>
                    <option value="<?= htmlspecialchars($patient) ?>">
                        <?= htmlspecialchars($patient) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
    </div>

    <!-- 🔍 Search Bar -->
    <div class="relative mb-4">
        <input 
            type="text" 
            id="searchInput" 
            placeholder="Search progress..." 
            class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none text-gray-700"
        >
        <svg xmlns="http://www.w3.org/2000/svg" 
             class="w-5 h-5 text-gray-400 absolute left-3 top-2.5" 
             fill="none" 
             viewBox="0 0 24 24" 
             stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                  d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
        </svg>
    </div>

    <?php if (empty($patientProgress)): ?>
        <p class="text-red-500 text-center">No progress records found.</p>
    <?php else: ?>
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-300 text-sm" id="progressTable">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2">Patient Name</th>
                    <th class="border px-3 py-2">Session Date</th>
                    <th class="border px-3 py-2">Details</th>
                    <th class="border px-3 py-2">Therapist</th>
                    <th class="border px-3 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patientProgress as $progress) : ?>
                    <tr class="border-b hover:bg-gray-50" data-patient="<?= htmlspecialchars($progress['patient_name']) ?>">
                        <td class="border px-3 py-2"><?= htmlspecialchars($progress['patient_name']); ?></td>
                        <td class="border px-3 py-2">
                            <div class="font-semibold"><?= date('M j, Y', strtotime($progress['Date'])) ?></div>
                            <div class="text-xs text-gray-500"><?= date('l', strtotime($progress['Date'])) ?></div>
                        </td>
                        <td class="border px-3 py-2">
                            <?php
                            $details = json_decode($progress['Details'], true);
                            if (is_array($details)) {
                                echo '<ul class="list-disc pl-4 space-y-1">';
                                foreach ($details as $item) {
                                    if (!empty($item['activity']) || !empty($item['score']) || !empty($item['dealing']) || !empty($item['behavior'])) {
                                        $scoreStatus = getScoreStatus($item['score']);
                                        echo '<li class="p-2 rounded ' . 
                                            ($scoreStatus['color'] === 'green' ? 'bg-green-50 border border-green-200' : 
                                            ($scoreStatus['color'] === 'red' ? 'bg-red-50 border border-red-200' : 
                                            ($scoreStatus['color'] === 'orange' ? 'bg-orange-50 border border-orange-200' : 'bg-gray-50'))) . '">';
                                        echo '<strong>Activity:</strong> ' . htmlspecialchars($item['activity']) . '<br>';
                                        echo '<strong>Score:</strong> <span class="font-bold ' . 
                                            ($scoreStatus['color'] === 'green' ? 'text-green-700' : 
                                            ($scoreStatus['color'] === 'red' ? 'text-red-700' : 
                                            ($scoreStatus['color'] === 'orange' ? 'text-orange-700' : 'text-gray-700'))) . '">' . 
                                            htmlspecialchars($item['score']) . ' ' . $scoreStatus['icon'] . '</span><br>';
                                        echo '<strong>Dealing:</strong> ' . htmlspecialchars($item['dealing']) . '<br>';
                                        echo '<strong>Behavior:</strong> ' . htmlspecialchars($item['behavior']);
                                        echo '</li>';
                                    }
                                }
                                echo '</ul>';
                            } else {
                                echo 'Invalid data';
                            }
                            ?>
                        </td>
                        <td class="border px-3 py-2"><?= htmlspecialchars($progress['first_name'] . ' ' . $progress['last_name']); ?></td>
                        <td class="border px-3 py-2 text-center space-x-2">
                            <button type="button"
                                    class="text-white px-3 py-1 rounded text-xs mr-2 print-btn"
                                    onclick="printProgress(this)"
                                    data-patient="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                    data-date="<?= htmlspecialchars($progress['Date'], ENT_QUOTES); ?>"
                                    data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                    data-therapist="<?= htmlspecialchars($progress['first_name'] . ' ' . $progress['last_name'], ENT_QUOTES); ?>">
                                Print
                            </button>
                            <button type="button"
                                    class="text-white px-3 py-1 rounded text-xs download-btn"
                                    onclick="downloadProgress(this)"
                                    data-patient="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                    data-date="<?= htmlspecialchars($progress['Date'], ENT_QUOTES); ?>"
                                    data-details="<?= htmlspecialchars(base64_encode($progress['Details']), ENT_QUOTES); ?>"
                                    data-therapist="<?= htmlspecialchars($progress['first_name'] . ' ' . $progress['last_name'], ENT_QUOTES); ?>">
                                Download
                            </button>
                            <!-- DELETE BUTTON with SweetAlert -->
                            <button type="button"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs delete-btn"
                                    data-progress-id="<?= $progress['Id'] ?>"
                                    data-patient-name="<?= htmlspecialchars($progress['patient_name'], ENT_QUOTES); ?>"
                                    data-session-date="<?= htmlspecialchars($progress['Date'], ENT_QUOTES); ?>">
                                Delete
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- 🚫 No Results Message -->
        <div id="noResults" class="hidden text-center text-gray-500 py-4">No progress records found.</div>
    </div>
    <?php endif; ?>
</div>

<?php
include 'message.php';
include '../components/footer.php';
?>

<!-- 📊 Chart Initialization for Selected Patient -->
<?php if (!empty($individualChartData) && $selectedPatient && isset($individualChartData[$selectedPatient]) && !empty($individualChartData[$selectedPatient]['scores'])): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const chartData = <?= json_encode($individualChartData[$selectedPatient]) ?>;
    const borderColor = '<?= $borderColor ?>';
    const backgroundColor = '<?= $backgroundColor ?>';
    
    const ctx = document.getElementById('selectedPatientChart').getContext('2d');
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Progress Score',
                data: chartData.scores,
                borderColor: borderColor,
                backgroundColor: backgroundColor,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: borderColor,
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10,
                    title: {
                        display: true,
                        text: 'Progress Score'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        callback: function(value) {
                            // Add color indicators to y-axis
                            if (value >= 0 && value <= 3) return value + ' ↓'; // Declining
                            if (value >= 4 && value <= 6) return value + ' →'; // Stable
                            if (value >= 7 && value <= 10) return value + ' ↑'; // Improving
                            return value;
                        }
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Therapy Sessions'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const value = context.parsed.y;
                            const sessionIndex = context.dataIndex;
                            const sessionDetail = chartData.sessionDetails[sessionIndex];
                            
                            let status = '';
                            if (value >= 0 && value <= 3) status = ' (Declining)';
                            if (value >= 4 && value <= 6) status = ' (Stable)';
                            if (value >= 7 && value <= 10) status = ' (Improving)';
                            
                            return [
                                `Session ${sessionDetail.sessionNumber}`,
                                `Date: ${sessionDetail.date}`,
                                `Score: ${value}${status}`,
                                `Activities: ${sessionDetail.totalActivities}`
                            ];
                        }
                    }
                },
                legend: {
                    display: true,
                    position: 'top',
                }
            }
        }
    });
});
</script>
<?php endif; ?>

<!-- 🔍 Search and Filter Scripts -->
<script>
$(document).ready(function() {
    // Patient selection dropdown - navigate to selected patient
    $('#patientSelect').change(function() {
        const selectedPatient = $(this).val();
        const timeFilter = $('#timeFilter').val();
        if (selectedPatient) {
            window.location.href = '?patient=' + encodeURIComponent(selectedPatient) + '&time_filter=' + timeFilter;
        }
    });

    // Time filter dropdown
    $('#timeFilter').change(function() {
        const selectedPatient = $('#patientSelect').val();
        const timeFilter = $(this).val();
        if (selectedPatient) {
            window.location.href = '?patient=' + encodeURIComponent(selectedPatient) + '&time_filter=' + timeFilter;
        }
    });

    // Table patient filter
    $('#tablePatientFilter').change(function() {
        const selectedPatient = $(this).val();
        
        if (selectedPatient === '') {
            // Show all rows
            $('#progressTable tbody tr').show();
            $('#noResults').addClass('hidden');
        } else {
            // Show only rows for selected patient
            let hasVisible = false;
            $('#progressTable tbody tr').each(function() {
                const patientName = $(this).data('patient');
                if (patientName === selectedPatient) {
                    $(this).show();
                    hasVisible = true;
                } else {
                    $(this).hide();
                }
            });
            
            // Show no results message if no matches
            if (!hasVisible) {
                $('#noResults').removeClass('hidden');
            } else {
                $('#noResults').addClass('hidden');
            }
        }
        
        // Update search visibility
        updateSearchVisibility();
    });

    // Search functionality
    $("#searchInput").on("input", function() {
        const value = $(this).val().toLowerCase().trim();
        
        // If search is empty, show all visible rows based on current filter
        if (value === '') {
            const selectedPatient = $('#tablePatientFilter').val();
            if (selectedPatient === '') {
                // Show all rows
                $('#progressTable tbody tr').show();
                $('#noResults').addClass('hidden');
            } else {
                // Show only rows for selected patient
                let hasVisible = false;
                $('#progressTable tbody tr').each(function() {
                    const patientName = $(this).data('patient');
                    if (patientName === selectedPatient) {
                        $(this).show();
                        hasVisible = true;
                    } else {
                        $(this).hide();
                    }
                });
                
                if (!hasVisible) {
                    $('#noResults').removeClass('hidden');
                } else {
                    $('#noResults').addClass('hidden');
                }
            }
        } else {
            // Perform search
            updateSearchVisibility(value);
        }
    });

    function updateSearchVisibility(searchTerm = '') {
        let hasVisible = false;
        const selectedPatient = $('#tablePatientFilter').val();
        
        $("#progressTable tbody tr").each(function() {
            const patientName = $(this).data('patient');
            const text = $(this).text().toLowerCase();
            const match = text.indexOf(searchTerm) > -1;
            
            // Check if row matches both patient filter AND search term
            const patientMatch = selectedPatient === '' || patientName === selectedPatient;
            
            if (match && patientMatch) {
                $(this).show();
                hasVisible = true;
            } else {
                $(this).hide();
            }
        });

        if (!hasVisible) {
            $("#noResults").removeClass("hidden");
        } else {
            $("#noResults").addClass("hidden");
        }
    }
    
    // Clear search when page loads
    $('#searchInput').val('');
});
</script>

<!-- 🖨️ Print & Download Logic -->
<script>
function printProgress(btn) {
    const patient = btn.getAttribute('data-patient') || '';
    const date = btn.getAttribute('data-date') || '';
    const therapist = btn.getAttribute('data-therapist') || '';
    let details = [];

    const detailsRaw = btn.getAttribute('data-details') || '';
    if (detailsRaw) {
        try { 
            details = JSON.parse(atob(detailsRaw)); 
        } catch (e) { 
            console.error('Error parsing details:', e);
            details = [{ activity: 'Unable to parse details' }]; 
        }
    }

    let html = `
        <html>
        <head>
            <title>Patient Progress Report</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; line-height: 1.6; }
                h2 { color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; }
                .detail-item { background: #f9f9f9; padding: 10px; margin: 10px 0; border-left: 4px solid #007cba; }
                .footer { margin-top: 30px; padding-top: 10px; border-top: 1px solid #ccc; text-align: center; color: #666; }
            </style>
        </head>
        <body>
            <h2>Patient Progress Report</h2>
            <p><strong>Patient:</strong> ${patient}</p>
            <p><strong>Date:</strong> ${date}</p>
            <p><strong>Therapist:</strong> ${therapist}</p>
            <h3>Session Details:</h3>
    `;
    
    if (details.length > 0) {
        details.forEach(item => {
            html += `
                <div class="detail-item">
                    <strong>Activity:</strong> ${item.activity || 'N/A'}<br>
                    <strong>Score:</strong> ${item.score || 'N/A'}<br>
                    <strong>Dealing:</strong> ${item.dealing || 'N/A'}<br>
                    <strong>Behavior:</strong> ${item.behavior || 'N/A'}
                </div>
            `;
        });
    } else {
        html += '<p>No details available for this session.</p>';
    }
    
    html += `
            <div class="footer">
                <p>Generated by MajeCare Platform on ${new Date().toLocaleDateString()}</p>
            </div>
        </body>
        </html>
    `;

    const printWindow = window.open('', '_blank', 'width=800,height=600');
    printWindow.document.write(html);
    printWindow.document.close();
    printWindow.focus();
    
    // Wait for content to load before printing
    printWindow.onload = function() {
        printWindow.print();
        // printWindow.close(); // Uncomment to auto-close after printing
    };
}

async function downloadProgress(btn) {
    // Check if jsPDF is available
    if (typeof jspdf === 'undefined' || !jspdf.jsPDF) {
        console.error('jsPDF not loaded');
        alert('PDF generation library not available. Please try printing instead.');
        return;
    }

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    const patient = btn.getAttribute('data-patient') || '';
    const date = btn.getAttribute('data-date') || '';
    const therapist = btn.getAttribute('data-therapist') || '';
    let details = [];

    const detailsRaw = btn.getAttribute('data-details') || '';
    if (detailsRaw) {
        try { 
            details = JSON.parse(atob(detailsRaw)); 
        } catch (e) { 
            console.error('Error parsing details:', e);
            details = [{ activity: 'Unable to parse details' }]; 
        }
    }

    // Set up PDF document
    doc.setFontSize(16);
    doc.setTextColor(40);
    doc.text('Patient Progress Report', 105, 20, null, null, 'center');
    
    doc.setFontSize(11);
    let yPosition = 40;
    
    // Patient information
    doc.text(`Patient: ${patient}`, 20, yPosition);
    yPosition += 8;
    doc.text(`Date: ${date}`, 20, yPosition);
    yPosition += 8;
    doc.text(`Therapist: ${therapist}`, 20, yPosition);
    yPosition += 15;
    
    // Session details header
    doc.setFontSize(12);
    doc.text('Session Details:', 20, yPosition);
    yPosition += 10;
    
    // Session details
    doc.setFontSize(10);
    if (details.length > 0) {
        details.forEach((item, index) => {
            // Check if we need a new page
            if (yPosition > 270) {
                doc.addPage();
                yPosition = 20;
            }
            
            // Activity background
            doc.setFillColor(240, 240, 240);
            doc.rect(15, yPosition - 5, 180, 25, 'F');
            
            // Activity details
            doc.setTextColor(0);
            doc.setFont(undefined, 'bold');
            doc.text(`Activity: ${item.activity || 'N/A'}`, 20, yPosition);
            doc.setFont(undefined, 'normal');
            
            doc.text(`Score: ${item.score || 'N/A'}`, 20, yPosition + 5);
            doc.text(`Dealing: ${item.dealing || 'N/A'}`, 20, yPosition + 10);
            doc.text(`Behavior: ${item.behavior || 'N/A'}`, 20, yPosition + 15);
            
            yPosition += 30;
        });
    } else {
        doc.text('No details available for this session.', 20, yPosition);
        yPosition += 10;
    }
    
    // Footer
    yPosition += 10;
    doc.setFontSize(8);
    doc.setTextColor(100);
    doc.text(`Generated by MajeCare Platform on ${new Date().toLocaleDateString()}`, 105, yPosition, null, null, 'center');
    
    // Save the PDF
    const fileName = `Progress_${patient}_${date.replace(/[/\\?%*:|"<>]/g, '-')}.pdf`;
    doc.save(fileName);
}

// ✅ FIXED: Improved SweetAlert Delete Confirmation with proper form submission
$(document).ready(function() {
    $(document).on('click', '.delete-btn', function() {
        const progressId = $(this).data('progress-id');
        const patientName = $(this).data('patient-name');
        const sessionDate = $(this).data('session-date');
        
        Swal.fire({
            title: 'Are you sure?',
            html: `<div class="text-left">
                <p class="mb-2">You are about to delete a progress record for:</p>
                <p class="font-semibold">Patient: ${patientName}</p>
                <p class="font-semibold">Session Date: ${sessionDate}</p>
                <p class="mt-3 text-red-600 font-semibold">This action cannot be undone!</p>
            </div>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-lg',
                confirmButton: 'px-4 py-2 rounded',
                cancelButton: 'px-4 py-2 rounded'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // ✅ FIXED: Create a form and submit it with all necessary parameters
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = window.location.href; // Submit to current URL with all GET parameters
                
                const progressIdInput = document.createElement('input');
                progressIdInput.type = 'hidden';
                progressIdInput.name = 'progress_id';
                progressIdInput.value = progressId;
                
                const deleteProgressInput = document.createElement('input');
                deleteProgressInput.type = 'hidden';
                deleteProgressInput.name = 'delete_progress';
                deleteProgressInput.value = '1';
                
                form.appendChild(progressIdInput);
                form.appendChild(deleteProgressInput);
                document.body.appendChild(form);
                
                // Show loading state
                Swal.fire({
                    title: 'Deleting...',
                    text: 'Please wait while we delete the progress record',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Submit the form
                form.submit();
            }
        });
    });
});
</script>

<style>
/* Highlight styling for search results */
mark {
    background-color: #fef08a; /* Yellow-200 */
    padding: 0.1rem 0.2rem;
    border-radius: 0.25rem;
    color: #000;
}

/* Print styles */
@media print {
    .no-print {
        display: none !important;
    }
    
    body {
        background: white !important;
        color: black !important;
    }
    
    .bg-gray-50 {
        background: white !important;
    }
    
    .shadow, .rounded-lg {
        box-shadow: none !important;
        border-radius: 0 !important;
    }
}

/* Ensure proper spacing for the page */
.mb-\[500px\] {
    margin-bottom: 500px;
}

/* SweetAlert custom styles */
.swal2-popup {
    border-radius: 12px !important;
}

.swal2-confirm {
    border-radius: 6px !important;
}

.swal2-cancel {
    border-radius: 6px !important;
}

/* Updated button colors */
.print-btn {
    background-color: #556673 !important;
}

.print-btn:hover {
    background-color: #445161 !important;
}

.download-btn {
    background-color: #21C4D7 !important;
}

.download-btn:hover {
    background-color: #1ba9b9 !important;
}
</style>
</body>
</html>