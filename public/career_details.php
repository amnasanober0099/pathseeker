<?php
// ===============================
// Page Setup
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/db.php';

$user_id = $_SESSION['user_id'] ?? null;
$career = null;
$career_id = 0;
$is_bookmarked = false;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $career_id = intval($_GET['id']);
} else {
    header("Location: careers.php");
    exit();
}

// ===============================
// Track User Activity
// ===============================
if ($user_id) {
    $check_sql = "SELECT uh_id FROM tbl_user_history 
                  WHERE uh_us_id = ? AND uh_item_id = ? 
                  AND uh_item_type = 'career' 
                  AND uh_timestamp > (NOW() - INTERVAL 15 MINUTE)";
    if ($check_stmt = $conn->prepare($check_sql)) {
        $check_stmt->bind_param("ii", $user_id, $career_id);
        $check_stmt->execute();
        $check_stmt->store_result();
        if ($check_stmt->num_rows == 0) {
            $log_sql = "INSERT INTO tbl_user_history (uh_us_id, uh_item_id, uh_item_type) VALUES (?, ?, 'career')";
            if ($log_stmt = $conn->prepare($log_sql)) {
                $log_stmt->bind_param("ii", $user_id, $career_id);
                $log_stmt->execute();
                $log_stmt->close();
            }
        }
        $check_stmt->close();
    }
}

// ===============================
// Handle Bookmark
// ===============================
if ($_SERVER["REQUEST_METHOD"] == "POST" && ($_POST['action'] ?? '') == 'bookmark') {
    if (!$user_id) {
        header("Location: login.php?error=loginrequired");
        exit();
    }
    $career_to_bookmark = intval($_POST['career_id']);
    $check_sql = "SELECT bo_id FROM tbl_bookmarks WHERE bo_us_id = ? AND bo_item_id = ? AND bo_item_type = 'career'";
    if ($check_stmt = $conn->prepare($check_sql)) {
        $check_stmt->bind_param("ii", $user_id, $career_to_bookmark);
        $check_stmt->execute();
        $check_stmt->store_result();
        if ($check_stmt->num_rows == 0) {
            $insert_sql = "INSERT INTO tbl_bookmarks (bo_us_id, bo_item_id, bo_item_type) VALUES (?, ?, 'career')";
            if ($insert_stmt = $conn->prepare($insert_sql)) {
                $insert_stmt->bind_param("ii", $user_id, $career_to_bookmark);
                $insert_stmt->execute();
                $insert_stmt->close();
            }
        }
        $check_stmt->close();
    }
    header("Location: career_details.php?id=" . $career_to_bookmark);
    exit();
}

// ===============================
// Fetch Career Data
// ===============================
$sql = "SELECT * FROM tbl_careers WHERE ca_id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $career_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $career = $result->fetch_assoc();
        if ($user_id) {
            $bm_sql = "SELECT bo_id FROM tbl_bookmarks WHERE bo_us_id = ? AND bo_item_id = ? AND bo_item_type = 'career'";
            if ($bm_stmt = $conn->prepare($bm_sql)) {
                $bm_stmt->bind_param("ii", $user_id, $career_id);
                $bm_stmt->execute();
                $bm_stmt->store_result();
                if ($bm_stmt->num_rows > 0) $is_bookmarked = true;
                $bm_stmt->close();
            }
        }
    }
    $stmt->close();
}

$page_title = $career ? htmlspecialchars($career['ca_title']) : "Career Not Found";
require_once '../includes/header.php';
?>

<!-- AOS + Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
    .career-details .career-img {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        margin-bottom: 20px;
    }

    .career-details .career-img img {
        width: 100%;
        height: 320px;
        object-fit: cover;
    }

    .career-description {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    .career-sidebar {
        background: #fff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 20px;
    }

    /* Salary Box */
    .career-sidebar .salary {
        background: linear-gradient(135deg, #ffc107, #ffeb3b);
        /* yellow */
        color: #222;
        text-align: center;
        padding: 25px;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
    }

    .career-sidebar .salary h4 {
        font-size: 2rem;
        margin-bottom: 5px;
        color: #6a1b9a;
    }

    /* Bookmark Button */
    .bookmark-btn {
        background: linear-gradient(90deg, #ffc107, #ffeb3b);
        border: none;
        color: #222;
        padding: 12px 18px;
        border-radius: 30px;
        font-weight: bold;
        transition: all .3s ease;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .bookmark-btn:hover {
        background: linear-gradient(90deg, #6a1b9a, #8e24aa);
        /* purple hover */
        color: #fff;
        transform: scale(1.05);
    }

    .bookmark-btn.disabled {
        background: #aaa !important;
        cursor: not-allowed;
        color: #fff;
    }

    /* Skill Tags */
    .skill-tag {
        background: #f9f9f9;
        padding: 6px 12px;
        margin: 5px 5px 0 0;
        border-radius: 20px;
        font-size: 0.9rem;
        display: inline-block;
        transition: all .3s ease;
    }

    .skill-tag:hover {
        background: #6a1b9a;
        color: #fff;
    }
</style>

<div class="page-content bg-white career-details">
    <!-- Banner -->
    <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner2.jpg);">
        <div class="container">
            <div class="page-banner-entry text-center">
                <h1 class="text-white animate__animated animate__fadeInDown">
                    <?= $career ? htmlspecialchars($career['ca_title']) : "Career Details"; ?>
                </h1>
            </div>
        </div>
    </div>

    <!-- Breadcrumb -->
    <div class="breadcrumb-row">
        <div class="container">
            <ul class="list-inline animate__animated animate__fadeIn animate__delay-1s">
                <li><a href="index.php">Home</a></li>
                <li><a href="careers.php">Careers</a></li>
                <li><?= $career ? htmlspecialchars($career['ca_title']) : "Details"; ?></li>
            </ul>
        </div>
    </div>

    <!-- Content -->
    <div class="content-block">
        <div class="section-area section-sp1">
            <div class="container">
                <?php if ($career) : ?>
                    <div class="row g-4">
                        <!-- Left Content -->
                        <div class="col-lg-8" data-aos="fade-up">
                            <div class="career-img">
                                <img src="../<?= $career['ca_image_path']; ?>" alt="">
                            </div>
                            <div class="career-description">
                                <h3 class="mb-3">Description</h3>
                                <p><?= nl2br(htmlspecialchars($career['ca_description'])); ?></p>
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="col-lg-4" data-aos="fade-left">
                            <div class="career-sidebar">
                                <div class="salary">
                                    <h4>$<?= number_format($career['ca_avg_salary']); ?></h4>
                                    <span>Average Yearly Salary</span>
                                </div>
                                <form method="post" action="career_details.php?id=<?= $career_id; ?>" class="text-center mb-4">
                                    <input type="hidden" name="action" value="bookmark">
                                    <input type="hidden" name="career_id" value="<?= $career_id; ?>">
                                    <?php if ($is_bookmarked) : ?>
                                        <button type="submit" class="bookmark-btn disabled" disabled>✓ Bookmarked</button>
                                    <?php else : ?>
                                        <button type="submit" class="bookmark-btn">Bookmark this Career</button>
                                    <?php endif; ?>
                                </form>
                                <div class="mb-3"><strong>Job Demand:</strong> <?= htmlspecialchars($career['ca_job_demand']); ?></div>
                                <div class="mb-3"><strong>Domain:</strong> <?= htmlspecialchars($career['ca_domain']); ?></div>
                                <h5>Related Skills</h5>
                                <?php foreach (explode(',', $career['ca_tags']) as $tag) : ?>
                                    <span class="skill-tag"><?= htmlspecialchars(trim($tag)); ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php else : ?>
                    <div class="text-center">
                        <h1>Career Not Found</h1>
                        <p>Sorry, we could not find the career you were looking for.</p>
                        <a href="careers.php" class="btn btn-dark">&larr; Back to All Careers</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    AOS.init({
        duration: 1000,
        once: true
    });
</script>

<?php
$conn->close();
require_once '../includes/footer.php';
?>