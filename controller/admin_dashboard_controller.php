<?php
session_start();
include '../connection/dbconnection.php';

// Top Stats
$stats = [];
$stats['total_centers'] = $conn->query("SELECT COUNT(*) FROM center WHERE document_status='accepted'")->fetch_row()[0];
$stats['total_patients'] = $conn->query("SELECT COUNT(DISTINCT patient_name) FROM appointments")->fetch_row()[0];
$stats['behavioral_analysts'] = $conn->query("SELECT COUNT(*) FROM user WHERE profile_id=4")->fetch_row()[0];
$stats['active_subs'] = $conn->query("SELECT COUNT(*) FROM subscriptions WHERE isPaid=1")->fetch_row()[0];
$stats['monthly_revenue'] = $conn->query("SELECT IFNULL(SUM(amount),0) FROM subscriptions WHERE isPaid=1 AND MONTH(start_date)=MONTH(CURRENT_DATE())")->fetch_row()[0];

// Revenue Chart (monthly revenue for current year)
$revenue = [];
for ($m = 1; $m <= 12; $m++) {
    $stmt = $conn->prepare("SELECT IFNULL(SUM(amount),0) FROM subscriptions WHERE isPaid=1 AND MONTH(start_date)=? AND YEAR(start_date)=YEAR(CURRENT_DATE())");
    $stmt->bind_param("i", $m);
    $stmt->execute();
    $stmt->bind_result($sum);
    $stmt->fetch();
    $revenue[] = $sum;
    $stmt->close();
}

// Recent Subscriptions
$recent_subs = [];
$res = $conn->query("
    SELECT s.*, c.center_name
    FROM subscriptions s
    LEFT JOIN user u ON s.user_id = u.id
    LEFT JOIN center c ON u.center_Id = c.Id
    ORDER BY s.start_date DESC
    LIMIT 5
");

while ($row = $res->fetch_assoc()) {
    $recent_subs[] = [
        'center' => $row['center_name'] ?: 'No Center Registered',
        'plan' => $row['plan'],
        'amount' => $row['amount'],
        'date'  => date('M d, Y', strtotime($row['start_date'])),
        'status' => $row['isPaid'] ? 'Paid' : 'Pending'
    ];
}


// Calendar Events (appointments)
$events = [];
$res = $conn->query("SELECT appointment_type, patient_name, appointment_date FROM appointments WHERE appointment_date >= CURDATE() ORDER BY appointment_date ASC LIMIT 10");
while ($row = $res->fetch_assoc()) {
    $events[] = [
        'title' => $row['appointment_type'] . ' - ' . $row['patient_name'],
        'start' => $row['appointment_date']
    ];
}

// Output all as JSON
echo json_encode([
    'stats' => $stats,
    'revenue' => $revenue,
    'recent_subs' => $recent_subs,
    'events' => $events
]);
?>