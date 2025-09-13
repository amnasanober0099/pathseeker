<?php
$page_title = "Search Results - PathSeeker";
require_once '../includes/header.php';
require_once '../config/db.php';

// Get the search query from the URL
$search_query = $_GET['q'] ?? '';
$search_term = "%" . strtolower(trim($search_query)) . "%";

$career_results = [];
$multimedia_results = [];

if (!empty(trim($search_query))) {

    // Special case: agar user "careers" likhe to saare careers dikhao
    if (strtolower(trim($search_query)) === "careers") {
        $sql_all_careers = "SELECT ca_id, ca_title, ca_description FROM tbl_careers ORDER BY ca_title ASC";
        $career_results = $conn->query($sql_all_careers)->fetch_all(MYSQLI_ASSOC);
    } else {
        // --- Search Careers ---
        $sql_careers = "SELECT ca_id, ca_title, ca_description 
                        FROM tbl_careers 
                        WHERE LOWER(ca_title) LIKE ? 
                           OR LOWER(ca_domain) LIKE ? 
                           OR LOWER(ca_job_demand) LIKE ? 
                           OR LOWER(ca_tags) LIKE ?";
        if ($stmt = $conn->prepare($sql_careers)) {
            $stmt->bind_param("ssss", $search_term, $search_term, $search_term, $search_term);
            $stmt->execute();
            $career_results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        }
    }

    // --- Search Multimedia ---
    $sql_multimedia = "SELECT mu_id, mu_title, mu_tags 
                       FROM tbl_multimedia 
                       WHERE LOWER(mu_title) LIKE ? 
                          OR LOWER(mu_type) LIKE ? 
                          OR LOWER(mu_tags) LIKE ?";
    if ($stmt = $conn->prepare($sql_multimedia)) {
        $stmt->bind_param("sss", $search_term, $search_term, $search_term);
        $stmt->execute();
        $multimedia_results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    }
}

$conn->close();
?>

<style>
.page-header {
    text-align: center;
    margin: 30px 0;
}
.search-results-section {
    margin-bottom: 40px;
}
.result-item {
    padding: 15px;
    border-radius: 8px;
    border: 1px solid #eee;
    margin-bottom: 15px;
    transition: all 0.3s ease;
    background: #fff;
}
.result-item:hover {
    background: #f9f9ff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-3px);
}
.result-item h4 a {
    text-decoration: none;
    font-weight: bold;
    color: #6a11cb;
}
.result-item h4 a:hover {
    text-decoration: underline;
    color: #ff9800;
}
.result-item p {
    margin: 8px 0 0 0;
    font-size: 0.9em;
    color: #555;
}
</style>

<div class="page-header">
    <h1>Search Results</h1>
    <?php if (!empty(trim($search_query))): ?>
        <p>Showing results for: <strong>"<?php echo htmlspecialchars($search_query); ?>"</strong></p>
    <?php else: ?>
        <p>Please enter a search term.</p>
    <?php endif; ?>
</div>

<div class="container">
    <div class="search-results-section">
        <h2>Career Results</h2>
        <?php if (!empty($career_results)): ?>
            <?php foreach ($career_results as $item): ?>
                <div class="result-item">
                    <h4>
                        <a href="career_details.php?id=<?php echo $item['ca_id']; ?>">
                            <?php echo htmlspecialchars($item['ca_title']); ?>
                        </a>
                    </h4>
                    <p><?php echo htmlspecialchars(substr($item['ca_description'], 0, 150)); ?>...</p>
                </div>
            <?php endforeach; ?>
        <?php elseif(!empty(trim($search_query))): ?>
            <p>No careers found matching your search.</p>
        <?php endif; ?>
    </div>

    <div class="search-results-section">
        <h2>Multimedia Results</h2>
        <?php if (!empty($multimedia_results)): ?>
            <?php foreach ($multimedia_results as $item): ?>
                <div class="result-item">
                    <h4>
                        <a href="multimedia_details.php?id=<?php echo $item['mu_id']; ?>">
                            <?php echo htmlspecialchars($item['mu_title']); ?>
                        </a>
                    </h4>
                    <p><?php echo htmlspecialchars($item['mu_tags']); ?></p>
                </div>
            <?php endforeach; ?>
        <?php elseif(!empty(trim($search_query))): ?>
            <p>No multimedia resources found matching your search.</p>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
