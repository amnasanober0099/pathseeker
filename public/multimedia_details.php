<?php
require_once '../config/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- HELPER FUNCTION ---
function getYoutubeEmbedUrl($url) {
    $video_id = '';
    $query_string = parse_url($url, PHP_URL_QUERY);
    parse_str($query_string, $query_params);
    if (isset($query_params['v'])) {
        $video_id = $query_params['v'];
    }
    return !empty($video_id) ? "https://www.youtube.com/embed/$video_id" : '';
}

// --- VALIDATE ID ---
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: multimedia.php");
    exit();
}
$media_id = intval($_GET['id']);

// --- FETCH MULTIMEDIA ---
$media = null;
$sql = "SELECT mu_id, mu_title, mu_type, mu_url, mu_tags FROM tbl_multimedia WHERE mu_id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $media_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $media = $result->fetch_assoc();
    }
    $stmt->close();
}
if (!$media) {
    $page_title = "Resource Not Found";
} else {
    $page_title = htmlspecialchars($media['mu_title']);
}

// --- HANDLE RATING SUBMISSION ---
$success_msg = $error_msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['rating_submit'])) {
    if (!isset($_SESSION['user_id'])) {
        $error_msg = "Please login to rate.";
    } else {
        $us_id = $_SESSION['user_id'];
        $rating = intval($_POST['rating']);
        if ($rating >= 1 && $rating <= 5) {
            $sql = "INSERT INTO tbl_multimedia_ratings (mr_mu_id, mr_us_id, mr_rating) 
                    VALUES (?, ?, ?) 
                    ON DUPLICATE KEY UPDATE mr_rating = VALUES(mr_rating)";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("iii", $media_id, $us_id, $rating);
                if ($stmt->execute()) {
                    $success_msg = "Thanks! Your rating has been submitted.";
                } else {
                    $error_msg = "Error submitting rating.";
                }
                $stmt->close();
            }
        }
    }
}

// --- FETCH AVERAGE RATING ---
$avg_rating = 0; $total_ratings = 0; $user_rating = null;
$sql = "SELECT AVG(mr_rating) as avg_rating, COUNT(*) as total FROM tbl_multimedia_ratings WHERE mr_mu_id = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $media_id);
    $stmt->execute();
    $stmt->bind_result($avg_rating, $total_ratings);
    $stmt->fetch();
    $stmt->close();
}
if (isset($_SESSION['user_id'])) {
    $sql = "SELECT mr_rating FROM tbl_multimedia_ratings WHERE mr_mu_id = ? AND mr_us_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("ii", $media_id, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->bind_result($user_rating);
        $stmt->fetch();
        $stmt->close();
    }
}

require_once '../includes/header.php';
?>

<!-- ======== STYLING ======== -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
body { background:#f5f7fa; font-family:'Segoe UI',sans-serif; }
.media-details-container {
    max-width: 900px; margin:40px auto; background:#fff;
    padding:30px; border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
}
.media-details-container h1 { font-size:2rem; font-weight:700; color:#333; }
.media-player {
    position:relative; padding-bottom:56.25%; height:0;
    overflow:hidden; border-radius:12px; margin-top:20px;
}
.media-player iframe {
    position:absolute; top:0; left:0; width:100%; height:100%; border-radius:12px;
}
.media-meta { margin-top:15px; color:#666; font-size:0.95rem; }

/* Rating Section */
.rating-section { margin-top:30px; text-align:center; }
.stars input { display:none; }
.stars label {
    font-size:2rem; color:#ccc; cursor:pointer; transition:0.3s;
}
.stars input:checked ~ label,
.stars label:hover,
.stars label:hover ~ label {
    color:#ffc107; /* yellow stars */
}
.rating-info { margin-top:15px; font-size:1rem; color:#333; }

/* Alerts */
.alert { padding:10px; border-radius:6px; margin-top:15px; }
.alert-success { background:#e8f5e9; color:#2e7d32; }
.alert-danger { background:#ffebee; color:#c62828; }

/* Buttons (Yellow -> Purple) */
.back-link {
    display:inline-block;
    margin-top:30px;
    padding:10px 20px;
    border-radius:25px;
    background:linear-gradient(90deg,#ffc107,#ffeb3b); /* yellow */
    color:#222;
    font-weight:600;
    text-decoration:none;
    transition:all .3s;
    box-shadow:0 3px 8px rgba(0,0,0,0.15);
}
.back-link:hover {
    background:linear-gradient(90deg,#6a1b9a,#8e24aa); /* purple hover */
    color:#fff;
    box-shadow:0 6px 15px rgba(106,27,154,0.4);
}
</style>

<div class="media-details-container animate__animated animate__fadeInUp" data-aos="fade-up">
    <?php if ($media): ?>
        <h1><?= htmlspecialchars($media['mu_title']); ?></h1>
        <p class="media-meta"><strong>Type:</strong> <?= ucfirst(htmlspecialchars($media['mu_type'])); ?> 
        | <strong>Tags:</strong> <?= htmlspecialchars($media['mu_tags'] ?? 'None'); ?></p>

        <?php if ($media['mu_type'] == 'video' && strpos($media['mu_url'], 'youtube.com') !== false): ?>
            <?php $embed_url = getYoutubeEmbedUrl($media['mu_url']); ?>
            <?php if (!empty($embed_url)): ?>
                <div class="media-player" data-aos="zoom-in">
                    <iframe src="<?= $embed_url; ?>" title="<?= htmlspecialchars($media['mu_title']); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <!-- Rating Section -->
        <div class="rating-section" data-aos="fade-up">
            <h3>Rate this Video</h3>
            <?php if ($success_msg): ?><div class="alert alert-success"><?= $success_msg; ?></div><?php endif; ?>
            <?php if ($error_msg): ?><div class="alert alert-danger"><?= $error_msg; ?></div><?php endif; ?>

            <?php if (isset($_SESSION['user_id'])): ?>
                <form method="POST">
                    <div class="stars">
                        <?php for($i=5;$i>=1;$i--): ?>
                            <input type="radio" id="star<?= $i; ?>" name="rating" value="<?= $i; ?>" <?= ($user_rating==$i)?"checked":""; ?>>
                            <label for="star<?= $i; ?>">★</label>
                        <?php endfor; ?>
                    </div>
                    <button type="submit" name="rating_submit" class="back-link" style="margin-top:15px;">Submit Rating</button>
                </form>
            <?php else: ?>
                <p class="text-muted">Login to submit your rating.</p>
            <?php endif; ?>

            <div class="rating-info">
                ⭐ Average Rating: <?= round($avg_rating,1); ?>/5 (<?= $total_ratings; ?> votes)
            </div>
        </div>

        <a href="multimedia.php" class="back-link">&larr; Back to Multimedia Center</a>
    <?php else: ?>
        <h1>Resource Not Found</h1>
        <p>Sorry, we could not find the multimedia resource you were looking for.</p>
        <a href="multimedia.php" class="back-link">&larr; Back</a>
    <?php endif; ?>
</div>

<script>
AOS.init({ duration: 1000, once: true });
</script>

<?php
$conn->close();
require_once '../includes/footer.php';
?>
