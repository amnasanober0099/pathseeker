<?php
// This is our API endpoint. It only returns JSON data.
header('Content-Type: application/json');

require_once '../config/db.php';

// --- FILTERING LOGIC ---
$filter_domain = $_GET['domain'] ?? '';
$filter_demand = $_GET['demand'] ?? '';
$filter_skill = $_GET['skill'] ?? '';
$filter_salary = $_GET['salary'] ?? '';

// UPDATED: Added the new ca_image_path column to the SELECT statement
$sql = "SELECT ca_id, ca_title, ca_description, ca_domain, ca_image_path, ca_avg_salary, ca_job_demand FROM tbl_careers";

$where_conditions = [];
$params = [];
$types = '';

if (!empty($filter_domain)) {
    $where_conditions[] = "ca_domain = ?";
    $params[] = $filter_domain;
    $types .= 's';
}
if (!empty($filter_demand)) {
    $where_conditions[] = "ca_job_demand = ?";
    $params[] = $filter_demand;
    $types .= 's';
}
if (!empty($filter_skill)) {
    $where_conditions[] = "ca_tags LIKE ?";
    $params[] = "%" . $filter_skill . "%";
    $types .= 's';
}
if (!empty($filter_salary) && is_numeric($filter_salary)) {
    $where_conditions[] = "ca_avg_salary >= ?";
    $params[] = $filter_salary;
    $types .= 'i';
}

if (!empty($where_conditions)) {
    $sql .= " WHERE " . implode(" AND ", $where_conditions);
}
$sql .= " ORDER BY ca_title ASC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$careers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

echo json_encode($careers);
exit();
?>