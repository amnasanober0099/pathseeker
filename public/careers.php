<?php
// ===============================
// Page Setup
// ===============================
$page_title = "Explore Careers - PathSeeker";

// Includes
require_once '../includes/header.php';
require_once '../config/db.php';

// ===============================
// Data Fetching
// ===============================
$sql = "SELECT * FROM tbl_careers 
        ORDER BY ca_title ASC";
$result = $conn->query($sql);



// ===============================
// Data Fetching for Filters and Initial View
// ===============================
// Fetch all unique domains for the filter dropdown
$domains = $conn->query("SELECT DISTINCT ca_domain FROM tbl_careers WHERE ca_domain IS NOT NULL AND ca_domain != '' ORDER BY ca_domain ASC")->fetch_all(MYSQLI_ASSOC);

// Fetch unique tags for the skills dropdown
$tags_result = $conn->query("SELECT DISTINCT ca_tags FROM tbl_careers WHERE ca_tags IS NOT NULL AND ca_tags != ''");
$all_skills = [];
while ($row = $tags_result->fetch_assoc()) {
    $tags = explode(',', $row['ca_tags']);
    foreach ($tags as $tag) {
        $trimmed_tag = trim($tag);
        if (!empty($trimmed_tag) && !in_array($trimmed_tag, $all_skills)) {
            $all_skills[] = $trimmed_tag;
        }
    }
}
sort($all_skills);

// Fetch all careers for the initial page load
$initial_careers = $conn->query("SELECT * FROM tbl_careers ORDER BY ca_title ASC")->fetch_all(MYSQLI_ASSOC);
?>

<!-- AOS + Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
    /* Career Card Styling */
    .career-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all .3s ease;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
        position: relative;
    }

    .career-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
    }

    .career-card img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .career-info {
        padding: 18px;
        text-align: center;
    }

    .career-info h5 a {
        color: #222;
        font-weight: 600;
        text-decoration: none;
        transition: color .3s ease;
    }

    .career-info h5 a:hover {
        color: #6a1b9a;
        /* purple hover */
    }

    .career-meta {
        font-size: 0.9rem;
        color: #555;
    }

    .career-desc {
        font-size: 14px;
        line-height: 1.6;
        color: #555;
        padding: 0 18px 18px;
        text-align: justify;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .learn-btn {
        margin: 0 18px 18px;
        background: linear-gradient(90deg, #ffc107, #ffeb3b);
        /* yellow gradient */
        border: none;
        color: #222;
        font-weight: 600;
        border-radius: 30px;
        padding: 10px 20px;
        font-size: 14px;
        transition: all 0.3s ease;
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
    }

    .learn-btn:hover {
        transform: scale(1.08);
        background: linear-gradient(90deg, #6a1b9a, #8e24aa);
        /* purple hover */
        box-shadow: 0 6px 15px rgba(106, 27, 154, 0.4);
        color: #fff;
    }
</style>

<!-- ===============================
     Page Content
=============================== -->
<div class="page-content bg-white">

    <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner3.jpg);">
        <div class="container">
            <div class="page-banner-entry text-center">
                <h1 class="text-white">Explore Careers</h1>
            </div>
        </div>
    </div>
    <div class="breadcrumb-row">
        <div class="container">
            <ul class="list-inline">
                <li><a href="index.php">Home</a></li>
                <li>Explore Careers</li>
            </ul>
        </div>
    </div>

    <div class="filter-bar shadow-sm bg-white p-3 mb-4 container">
        <div class="row">
            <div class="col-md-3">
                <select id="filter-domain" name="domain" class="form-control">
                    <option value="">All Domains</option>
                    <?php foreach ($domains as $domain) : ?>
                        <option value="<?php echo htmlspecialchars($domain['ca_domain']); ?>"><?php echo htmlspecialchars($domain['ca_domain']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select id="filter-demand" name="demand" class="form-control">
                    <option value="">All Demands</option>
                    <option value="High">High</option>
                    <option value="Medium">Medium</option>
                    <option value="Low">Low</option>
                </select>
            </div>
            <div class="col-md-3">
                <select id="filter-skill" name="skill" class="form-control">
                    <option value="">All Skills</option>
                    <?php foreach ($all_skills as $skill) : ?>
                        <option value="<?php echo htmlspecialchars($skill); ?>"><?php echo htmlspecialchars($skill); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select id="filter-salary" name="salary" class="form-control">
                    <option value="">Any Salary</option>
                    <option value="50000">$50,000+</option>
                    <option value="80000">$80,000+</option>
                    <option value="120000">$120,000+</option>
                </select>
            </div>
        </div>
    </div>

    <div class="content-block">
        <div class="section-area section-sp1" style="padding-top: 0;">
            <div class="container">
                <div class="row g-4" id="careerGrid">
                    <?php if ($initial_careers) : ?>
                        <?php foreach ($initial_careers as $career) : ?>
                            <div class="col-md-6 col-lg-4 col-sm-12">
                                <div class="career-card h-100">
                                    <img src="../<?php echo !empty($career['ca_image_path']) ? htmlspecialchars($career['ca_image_path']) : 'assets/images/careers/placeholder.jpg'; ?>" alt="Career Image">
                                    <div class="career-info">
                                        <h5><a href="career_details.php?id=<?= $career['ca_id']; ?>"><?= htmlspecialchars($career['ca_title']); ?></a></h5>
                                        <p class="career-meta"><strong>Domain:</strong> <?= htmlspecialchars($career['ca_domain']); ?><br><strong>Demand:</strong> <?= htmlspecialchars($career['ca_job_demand']); ?></p>
                                    </div>
                                    <p class="career-desc"><?= htmlspecialchars(substr($career['ca_description'], 0, 120)); ?>...</p>
                                    <div class="text-center mt-auto">
                                        <a href="career_details.php?id=<?= $career['ca_id']; ?>" class="btn learn-btn">🌟 Explore More</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="col-lg-12">
                            <div class="alert alert-info text-center">No careers have been added yet.</div>
                        </div>
                    <?php endif; ?>
                </div>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const domainFilter = document.getElementById('filter-domain');
    const demandFilter = document.getElementById('filter-demand');
    const skillFilter = document.getElementById('filter-skill');
    const salaryFilter = document.getElementById('filter-salary');
    const careerGrid = document.getElementById('careerGrid');

    function updateCareers() {
        const domain = domainFilter.value;
        const demand = demandFilter.value;
        const skill = skillFilter.value;
        const salary = salaryFilter.value;

        const url = `api_filter_careers.php?domain=${domain}&demand=${demand}&skill=${skill}&salary=${salary}`;

        fetch(url)
            .then(response => response.json())
            .then(data => renderCareers(data))
            .catch(error => console.error('Error fetching careers:', error));
    }

    function renderCareers(careers) {
        careerGrid.innerHTML = '';
        if (careers.length === 0) {
            careerGrid.innerHTML = '<div class="col-12"><div class="alert alert-warning text-center">No careers found matching your criteria.</div></div>';
            return;
        }
        careers.forEach(career => {
            const imagePath = career.ca_image_path ? career.ca_image_path : 'assets/images/careers/placeholder.jpg';
            const careerCard = `
                <div class="col-md-6 col-lg-4 col-sm-12">
                    <div class="career-card h-100">
                    <img src="../${imagePath}" alt="Career Image">
                        <div class="career-info">
                            <h5><a href="career_details.php?id=${career.ca_id}">${career.ca_title}</a></h5>
                            <p class="career-meta"><strong>Domain:</strong> ${career.ca_domain}<br><strong>Demand:</strong> ${career.ca_job_demand}</p>
                        </div>
                        <p class="career-desc">${career.ca_description.substring(0, 120)}...</p>
                        <div class="text-center mt-auto">
                            <a href="career_details.php?id=${career.ca_id}" class="btn learn-btn">🌟 Explore More </a>
                        </div>
                    </div>
                </div>`;
            careerGrid.innerHTML += careerCard;
        });
    }

    // Add event listeners to all filters
    domainFilter.addEventListener('change', updateCareers);
    demandFilter.addEventListener('change', updateCareers);
    skillFilter.addEventListener('change', updateCareers);
    salaryFilter.addEventListener('change', updateCareers);
});
</script>

<?php
$conn->close();
require_once '../includes/footer.php';
?>