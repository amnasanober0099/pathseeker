<?php
// Set the page title
$page_title = "My Bookmarks - PathSeeker";

require_once '../includes/header.php';
require_once '../config/db.php';

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- HANDLE DELETE REQUEST ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'delete_bookmark') {
    $bookmark_id_to_delete = $_POST['bookmark_id'];

    $sql_delete = "DELETE FROM tbl_bookmarks WHERE bo_id = ? AND bo_us_id = ?";
    if ($stmt_delete = $conn->prepare($sql_delete)) {
        $stmt_delete->bind_param("ii", $bookmark_id_to_delete, $user_id);
        $stmt_delete->execute();
        $stmt_delete->close();
    }
    echo "<script>window.location.href='my_bookmarks.php';</script>";
    exit();
}

// --- FETCH BOOKMARKS (Careers only for now) ---
$bookmarks = [];
$sql = "SELECT b.bo_id, b.bo_item_type, c.ca_id, c.ca_title, c.ca_description 
        FROM tbl_bookmarks b
        JOIN tbl_careers c ON b.bo_item_id = c.ca_id
        WHERE b.bo_us_id = ? AND b.bo_item_type = 'career'";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $bookmarks[] = $row;
    }
    $stmt->close();
}

$conn->close();
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
.bookmarks-container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 0 20px;
}
.page-header {
    text-align: center;
    margin-bottom: 40px;
}
.page-header h1 {
    font-size: 2.2rem;
    font-weight: bold;
    color: #333;
}
.page-header p {
    color: #666;
    font-size: 1rem;
}
.bookmark-item {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 25px;
    margin-bottom: 20px;
    transition: all 0.3s ease;
}
.bookmark-item:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}
.bookmark-info h3 {
    margin: 0;
    font-size: 1.2rem;
}
.bookmark-info h3 a {
    text-decoration: none;
    color: #222;
    font-weight: bold;
}
.bookmark-info h3 a:hover { color: #ff9800; }
.bookmark-info .type {
    display: inline-block;
    margin-top: 8px;
    font-size: 0.85rem;
    background: #17a2b8;
    color: #fff;
    padding: 3px 10px;
    border-radius: 12px;
    text-transform: capitalize;
}
.remove-btn {
    background: #f44336;
    color: #fff;
    border: none;
    padding: 8px 14px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s ease;
}
.remove-btn:hover {
    background: #d32f2f;
    transform: scale(1.05);
}
.no-bookmarks {
    text-align: center;
    padding: 50px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
}
.no-bookmarks a {
    color: #ff9800;
    font-weight: bold;
    text-decoration: none;
}
</style>

<div class="bookmarks-container">
    <div class="page-header animate__animated animate__fadeInDown">
        <h1>🔖 My Bookmarks</h1>
        <p>All your saved careers, resources, and videos in one place.</p>
    </div>

    <?php if (!empty($bookmarks)): ?>
        <?php foreach ($bookmarks as $bookmark): ?>
            <div class="bookmark-item" data-aos="fade-up">
                <div class="bookmark-info">
                    <h3>
                        <?php if ($bookmark['bo_item_type'] == 'career'): ?>
                            <a href="career_details.php?id=<?= $bookmark['ca_id']; ?>">
                                <?= htmlspecialchars($bookmark['ca_title']); ?>
                            </a>
                        <?php endif; ?>
                    </h3>
                    <span class="type"><?= htmlspecialchars($bookmark['bo_item_type']); ?></span>
                </div>
                <form method="post" style="margin:0;">
                    <input type="hidden" name="action" value="delete_bookmark">
                    <input type="hidden" name="bookmark_id" value="<?= $bookmark['bo_id']; ?>">
                    <button type="submit" class="remove-btn">Remove</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="no-bookmarks animate__animated animate__fadeInUp">
            <p>You haven't bookmarked any items yet. Start exploring the 
               <a href="careers.php">Career Bank</a>!</p>
        </div>
    <?php endif; ?>
</div>

<script>AOS.init({ duration: 1200, once: true });</script>

<?php require_once '../includes/footer.php'; ?>
