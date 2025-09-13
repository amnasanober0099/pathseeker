<?php
// Set the page title
$page_title = "Success Stories - PathSeeker";

// Include essential files
require_once '../includes/header.php';
require_once '../config/db.php';

// --- DATA FETCHING ---
$sql = "SELECT s.ss_title, s.ss_content, u.us_name, u.us_role
        FROM tbl_success_stories s
        JOIN tbl_users u ON s.ss_us_id = u.us_id
        WHERE s.ss_status = 'approved' 
        ORDER BY s.ss_id DESC";

$stories = $conn->query($sql);
$conn->close();
?>

<!-- Styles & Animations -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
/* Banner */
.page-banner {
    padding: 120px 0;
    text-align: center;
    background: linear-gradient(135deg,#283e51,#485563);
}
.page-banner h1 {
    font-size: 3rem;
    font-weight: bold;
    color: #fff;
    margin-bottom: 15px;
}
.page-banner p {
    font-size: 1.2rem;
    color: #f1f1f1;
}

/* Section styling */
.story-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    text-align: center;
}
.story-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(106,27,154,0.3); /* purple glow */
}

/* User Info */
.story-user h5 { margin: 0; font-weight: bold; color: #333; font-size: 1.2rem; }
.story-user p { margin: 5px 0 15px; font-size: 0.9rem; color: #777; }

/* Story content */
.story-content h6 { font-weight: bold; color: #444; margin-bottom: 10px; font-size: 1.1rem; }
.story-content p { font-style: italic; color: #555; line-height: 1.6; }

/* Button (Yellow -> Purple) */
.share-btn {
    background: linear-gradient(90deg, #ffc107, #ffeb3b); /* yellow gradient */
    color: #222;
    padding: 12px 25px;
    border-radius: 30px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.3s;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
.share-btn:hover {
    background: linear-gradient(90deg, #6a1b9a, #8e24aa); /* purple hover */
    color: #fff;
    box-shadow: 0 6px 15px rgba(106,27,154,0.4);
}
</style>

<!-- Banner -->
<div class="page-banner ovbl-dark">
    <div class="container text-center">
        <h1 class="animate__animated animate__fadeInDown">✨ Success Stories ✨</h1>
        <p class="lead animate__animated animate__fadeInUp">Real journeys, real dreams achieved 🚀</p>
    </div>
</div>

<!-- Content -->
<div class="content-block section-sp2">
    <div class="container">

        <!-- Share Story Button -->
        <div class="row mb-5">
            <div class="col-12 text-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="submit_story.php" class="share-btn animate__animated animate__pulse animate__infinite">+ Share Your Story</a>
                <?php else: ?>
                    <p><a href="login.php" class="share-btn">Login to Share Your Story</a></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Stories -->
        <div class="row">
            <?php if ($stories && $stories->num_rows > 0): ?>
                <?php $delay = 0; while($story = $stories->fetch_assoc()): $delay += 100; ?>
                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                        <div class="story-card">
                            <div class="story-user">
                                <h5><?= htmlspecialchars($story['us_name']); ?></h5>
                                <p><?= ucfirst(htmlspecialchars($story['us_role'])); ?></p>
                            </div>
                            <div class="story-content">
                                <h6><?= htmlspecialchars($story['ss_title']); ?></h6>
                                <p>“<?= htmlspecialchars($story['ss_content']); ?>”</p>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <h4>No success stories yet.</h4>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
AOS.init({ duration: 1000, once: true });
</script>

<?php require_once '../includes/footer.php'; ?>
