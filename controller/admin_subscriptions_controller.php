<?php
session_start();
include '../connection/dbconnection.php';

// --- SAFETY CHECK ---
if (!isset($_SESSION['username']) || !in_array($_SESSION['profile_id'], [1,5])) {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

// --- SUMMARY COUNTS ---
$stats = [];
$stats['active_subs'] = $conn->query("SELECT COUNT(*) FROM subscriptions WHERE isPaid = 1")->fetch_row()[0];
$stats['expiring_soon'] = $conn->query("
    SELECT COUNT(*) FROM subscriptions 
    WHERE end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
")->fetch_row()[0];
$stats['failed_payments'] = $conn->query("SELECT COUNT(*) FROM subscriptions WHERE isPaid = 0")->fetch_row()[0];

// --- SUBSCRIPTION LIST ---
$subscriptions = [];
$sql = "
    SELECT 
        c.center_name AS center,
        s.plan,
        CASE WHEN s.isPaid = 1 THEN 'Paid' ELSE 'Pending' END AS status,
        DATE_FORMAT(s.start_date, '%b %d, %Y') AS start,
        DATE_FORMAT(s.end_date, '%b %d, %Y') AS end,
        IF(DATEDIFF(s.end_date, NOW()) > 0, 'Yes', 'No') AS auto_renewal
    FROM subscriptions s
    LEFT JOIN user u ON s.user_id = u.id
    LEFT JOIN center c ON u.center_Id = c.Id
    ORDER BY s.start_date DESC
";
$res = $conn->query($sql);
while ($row = $res->fetch_assoc()) {
    $subscriptions[] = $row;
}

// --- RECENT ACTIVITY ---
$recent = [];
$res = $conn->query("
    SELECT 
        c.center_name AS center,
        s.plan,
        DATE_FORMAT(s.start_date, '%b %d, %Y') AS date,
        CASE WHEN s.isPaid = 1 THEN 'Paid' ELSE 'Pending' END AS status
    FROM subscriptions s
    LEFT JOIN user u ON s.user_id = u.id
    LEFT JOIN center c ON u.center_Id = c.Id
    ORDER BY s.start_date DESC
    LIMIT 5
");
while ($row = $res->fetch_assoc()) {
    $recent[] = $row;
}

// --- OUTPUT JSON ---
echo json_encode([
    'stats' => $stats,
    'subscriptions' => $subscriptions,
    'recent' => $recent
]);
?>
