<?php
session_start();
include '../connection/dbconnection.php';

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
    header("Location: ../pages/login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch guardian ID
$stmt = $conn->prepare("SELECT `id`, `first_name`, `last_name` FROM `user` WHERE `username` = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$guardian_id = $user['id'];

// Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Search filter
$search_sql = '';
$searchParams = [];
$searchTypes = '';

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $search_sql = " AND (
        CONCAT(u.first_name, ' ', u.last_name) LIKE ? OR
        p.id LIKE ? OR
        p.transaction_id LIKE ? OR
        p.service_type LIKE ? OR
        c.child_fullname LIKE ? OR
        ce.center_name LIKE ?
    )";

    $likeSearch = "%$search%";
    $searchParams = [$likeSearch, $likeSearch, $likeSearch, $likeSearch, $likeSearch, $likeSearch];
    $searchTypes = str_repeat('s', count($searchParams)); // "ssssss"
}

// Count total rows
$countQuery = "
    SELECT COUNT(*) as total 
    FROM payment p
    JOIN user u ON p.guardianId = u.id
    LEFT JOIN children c ON p.child_id = c.id
    LEFT JOIN center ce ON p.centerId = ce.id
    WHERE p.guardianId = ? $search_sql
";

$stmtCount = $conn->prepare($countQuery);

// Prepare parameters array for count query
$params = [$guardian_id];
$types = "i";

if (!empty($searchParams)) {
    $params = array_merge([$guardian_id], $searchParams);
    $types .= $searchTypes;
}

// MySQLi requires reference array for call_user_func_array
$bind_names = [];
$bind_names[] = &$types;
for ($i = 0; $i < count($params); $i++) {
    $bind_names[] = &$params[$i];
}
call_user_func_array([$stmtCount, 'bind_param'], $bind_names);

$stmtCount->execute();
$totalRows = $stmtCount->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch paginated data
$dataQuery = "
    SELECT 
        p.*, 
        CONCAT(u.first_name, ' ', u.last_name) AS guardian_name,
        c.child_fullname AS child_name,
        ce.center_name AS center_name
    FROM payment p
    JOIN user u ON p.guardianId = u.id
    LEFT JOIN children c ON p.child_id = c.id
    LEFT JOIN center ce ON p.centerId = ce.id
    WHERE p.guardianId = ? $search_sql
    ORDER BY p.id DESC
    LIMIT ?, ?
";

$stmtData = $conn->prepare($dataQuery);

// Prepare parameters array for data query
$params = [$guardian_id];
$types = "i";

if (!empty($searchParams)) {
    $params = array_merge([$guardian_id], $searchParams);
    $types .= $searchTypes;
}
$params[] = $offset;
$params[] = $limit;
$types .= "ii";

// Prepare references for call_user_func_array
$bind_names = [];
$bind_names[] = &$types;
for ($i = 0; $i < count($params); $i++) {
    $bind_names[] = &$params[$i];
}
call_user_func_array([$stmtData, 'bind_param'], $bind_names);

$stmtData->execute();
$results = $stmtData->get_result();


// Build transactions list
$transactions = [];
while ($row = $results->fetch_assoc()) {
    $service_type = !empty($row['service_type']) ? ucfirst(strtolower($row['service_type'])) : 'Unknown';

    $service_price = !empty($row['service_price']) ? (float)$row['service_price'] : 0;
    $professional_price = !empty($row['professional_fee']) ? (float)$row['professional_fee'] : 0;

    $service_fee = $service_price > 0 ? '₱' . number_format($service_price, 2) : '-';
    $professional_fee = $professional_price > 0 ? '₱' . number_format($professional_price, 2) : '-';
    $total_amount_value = $service_price + $professional_price;
    $total_amount = $total_amount_value > 0 ? '₱' . number_format($total_amount_value, 2) : '-';
    $status = ($row['service_price'] > 0 && !empty($row['payment_date'])) ? 'Paid' : 'Unpaid';

    $transactions[] = [
        'id' => $row['id'],
        'guardian_name' => $row['guardian_name'],
        'child_name' => $row['child_name'] ?? '-',
        'center_name' => $row['center_name'] ?? '-',
        'service_type' => $service_type,
        'service_fee' => $service_fee,
        'professional_fee' => $professional_fee,
        'total_amount' => $total_amount,
        'payment_date' => $row['payment_date'] ?? '-',
        'status' => $status,
        'transaction_id' => $row['transaction_id']
    ];
}

// Return as JSON
echo json_encode([
    'transactions' => $transactions,
    'totalPages' => $totalPages,
    'currentPage' => $page
]);
