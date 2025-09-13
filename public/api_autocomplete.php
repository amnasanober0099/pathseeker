<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$term = $_GET['term'] ?? '';

if (strlen($term) < 1) { 
    echo json_encode([]); 
    exit(); 
}

$search_term = "%" . strtolower($term) . "%";
$results = [];

// (All the search logic for pages, careers, domains, and multimedia remains the same)
$pages = [
    ["title" => "Home", "url" => "index.php"],
    ["title" => "Careers", "url" => "careers.php"],
    ["title" => "Quiz", "url" => "quiz.php"],
    ["title" => "Multimedia", "url" => "multimedia.php"],
    ["title" => "Resources", "url" => "resources.php"],
    ["title" => "Success Stories", "url" => "success_stories.php"],
];
foreach ($pages as $page) {
    if (stripos($page["title"], $term) !== false) {
        $results[] = ["label" => $page["title"], "url" => $page["url"], "type" => "Page"];
    }
}
$sql_careers = "SELECT ca_id, ca_title FROM tbl_careers WHERE LOWER(ca_title) LIKE ? OR LOWER(ca_tags) LIKE ?";
if ($stmt = $conn->prepare($sql_careers)) {
    $stmt->bind_param("ss", $search_term, $search_term); $stmt->execute(); $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) { $results[] = ["label" => $row['ca_title'], "url" => "career_details.php?id=".$row['ca_id'], "type" => "Career"]; }
    $stmt->close();
}
$sql_domains = "SELECT DISTINCT ca_domain FROM tbl_careers WHERE LOWER(ca_domain) LIKE ?";
if ($stmt = $conn->prepare($sql_domains)) {
    $stmt->bind_param("s", $search_term); $stmt->execute(); $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) { $results[] = ["label" => $row['ca_domain'], "url" => "careers.php", "type" => "Domain"]; }
    $stmt->close();
}
$sql_media = "SELECT mu_id, mu_title FROM tbl_multimedia WHERE LOWER(mu_title) LIKE ? OR LOWER(mu_tags) LIKE ?";
if ($stmt = $conn->prepare($sql_media)) {
    $stmt->bind_param("ss", $search_term, $search_term); $stmt->execute(); $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) { $results[] = ["label" => $row['mu_title'], "url" => "multimedia_details.php?id=".$row['mu_id'], "type" => "Multimedia"]; }
    $stmt->close();
}
$conn->close();

// Remove duplicates
$unique_results = [];
$seen_labels = [];
foreach ($results as $result) {
    if (!in_array($result['label'], $seen_labels)) {
        $unique_results[] = $result;
        $seen_labels[] = $result['label'];
    }
}

// --- NEW: Check if results are empty ---
if (empty($unique_results)) {
    // If no results, send a special message
    echo json_encode([["label" => "No suggestions found", "url" => "#", "disabled" => true]]);
} else {
    // Otherwise, send the results
    echo json_encode(array_slice($unique_results, 0, 10));
}

?>