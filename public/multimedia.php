<?php
// ===============================
// Page Setup
// ===============================
$page_title = "Multimedia Center - PathSeeker";

// Includes
require_once '../includes/header.php';
require_once '../config/db.php';

// --- Helper for YouTube embed thumbnail ---
function getYoutubeThumbnail($url) {
    $video_id = '';
    $query_string = parse_url($url, PHP_URL_QUERY);
    parse_str($query_string, $query_params);
    if (isset($query_params['v'])) {
        $video_id = $query_params['v'];
        return "https://img.youtube.com/vi/$video_id/hqdefault.jpg"; // Thumbnail
    }
    return "assets/images/blog/default.jpg"; // Fallback
}

// Fetch all multimedia
$sql = "SELECT * FROM tbl_multimedia ORDER BY mu_id DESC";
$result = $conn->query($sql);
?>

<!-- Inner Content Box ==== -->
<div class="page-content bg-light">
    <!-- Page Heading -->
    <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner1.jpg);">
        <div class="container">
            <div class="page-banner-entry text-center">
                <h1 class="text-white animate__animated animate__fadeInDown">🎥 Multimedia Center</h1>
                <p class="text-light animate__animated animate__fadeInUp">Watch, Learn & Get Inspired</p>
            </div>
        </div>
    </div>
    <div class="breadcrumb-row bg-white shadow-sm py-2">
        <div class="container">
            <ul class="list-inline m-0">
                <li><a href="index.php">Home</a></li>
                <li>Multimedia</li>
            </ul>
        </div>
    </div>
    <!-- Page Heading END -->

    <!-- Page Content -->
    <div class="content-block">
        <!-- Blog Grid -->
        <div class="section-area section-sp1">
            <div class="container">
                <div class="row g-4" id="masonry">
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while($media = $result->fetch_assoc()): ?>
                            <div class="col-lg-4 col-md-6 col-sm-12" data-aos="zoom-in">
                                <div class="card h-100 shadow-lg border-0 hover-scale">
                                    <div class="position-relative overflow-hidden rounded-top">
                                        <?php 
                                            $thumb = (strpos($media['mu_url'], 'youtube.com') !== false) 
                                                ? getYoutubeThumbnail($media['mu_url']) 
                                                : "assets/images/blog/default.jpg";
                                        ?>
                                        <a href="multimedia_details.php?id=<?= $media['mu_id']; ?>">
                                            <img src="<?= $thumb; ?>" class="card-img-top img-fluid thumb-zoom" alt="<?= htmlspecialchars($media['mu_title']); ?>">
                                        </a>
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title mb-2">
                                            <a href="multimedia_details.php?id=<?= $media['mu_id']; ?>" class="text-dark text-decoration-none">
                                                <?= htmlspecialchars($media['mu_title']); ?>
                                            </a>
                                        </h5>
                                        <p class="mb-1"><span class="badge bg-warning text-dark"><?= ucfirst(htmlspecialchars($media['mu_type'])); ?></span></p>
                                        <p class="text-muted small mb-3">
                                            <i class="fa fa-tags"></i> <?= ucfirst(htmlspecialchars($media['mu_tags'] ?? 'None')); ?>
                                        </p>
                                        <div class="mt-auto">
                                            <a href="multimedia_details.php?id=<?= $media['mu_id']; ?>" class="btn-watch">▶ WATCH NOW</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-center text-muted">No multimedia content available yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <!-- Blog Grid END -->
    </div>
    <!-- Page Content END -->
</div>
<!-- Inner Content END -->

<?php
$conn->close();
require_once '../includes/footer.php';
?>

<!-- ========== Extra Styling + Scripts ========== -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
AOS.init({ duration: 1000, once: true });
</script>

<style>
/* Card Hover Effects */
.hover-scale { transition: transform 0.3s ease, box-shadow 0.3s ease; }
.hover-scale:hover { transform: translateY(-8px); box-shadow: 0 12px 25px rgba(106,27,154,0.3); } /* purple shadow */

/* Thumbnail Zoom */
.thumb-zoom { transition: transform 0.4s ease; }
.thumb-zoom:hover { transform: scale(1.08); }

/* Watch Button */
.btn-watch {
    display: inline-block;
    background: linear-gradient(90deg, #ffc107, #ffeb3b); /* yellow gradient */
    color: #222;
    padding: 10px 20px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: bold;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
.btn-watch:hover {
    background: linear-gradient(90deg, #6a1b9a, #8e24aa); /* purple hover */
    color: #fff;
    box-shadow: 0 6px 15px rgba(106,27,154,0.4);
    transform: translateY(-2px);
}

/* Banner */
.page-banner-entry h1 { font-size: 3rem; font-weight: bold; }
.page-banner-entry p { font-size: 1.2rem; }

/* Responsive */
@media (max-width: 576px) {
    .page-banner-entry h1 { font-size: 2rem; }
}
</style>
