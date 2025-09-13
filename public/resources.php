<?php
// Set the page title
$page_title = "Resource Library - PathSeeker";

// Include essential files
require_once '../includes/header.php';
require_once '../config/db.php';

// --- DATA FETCHING ---
$sql = "SELECT re_id, re_title, re_type, re_file_path FROM tbl_resources ORDER BY re_title ASC";
$result = $conn->query($sql);
?>

<!-- Hero Banner -->
<div class="page-banner ovbl-dark" style="background: linear-gradient(135deg,#283e51,#485563); padding:80px 0; text-align:center;">
    <div class="container">
        <h1 class="text-white animate__animated animate__fadeInDown">
            📂 Document Resource Library
        </h1>
        <p class="text-light animate__animated animate__fadeInUp">
            Download helpful guides, checklists & templates for your career development.
        </p>
    </div>
</div>

<div class="section-area section-sp1">
    <div class="container">
        <div class="row g-4">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($resource = $result->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6" data-aos="zoom-in">
                        <div class="card shadow-lg border-0 h-100 hover-scale">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title mb-2">
                                    <?= htmlspecialchars($resource['re_title']); ?>
                                </h5>
                                <span class="badge bg-warning text-dark text-capitalize mb-3">
                                    <?= htmlspecialchars($resource['re_type']); ?>
                                </span>
                                <p class="text-muted small mb-3">Click below to download this resource instantly.</p>
                                <div class="mt-auto">
                                    <a href="<?= htmlspecialchars($resource['re_file_path']); ?>" download class="btn-download">⬇ Download</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        No resources have been added yet. Please check back later!
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$conn->close();
require_once '../includes/footer.php';
?>

<!-- Animations -->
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

/* Download Button */
.btn-download {
    display: inline-block;
    background: linear-gradient(90deg,#ffc107,#ffeb3b); /* yellow gradient */
    color: #222;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
.btn-download:hover {
    background: linear-gradient(90deg,#6a1b9a,#8e24aa); /* purple hover */
    color: #fff;
    box-shadow: 0 6px 15px rgba(106,27,154,0.4);
    transform: translateY(-2px);
}
</style>
