<?php
$page_title = "Dashboard - PathSeeker";
require_once '../includes/header.php';
require_once '../config/db.php';

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'] ?? 'User';

// --- FETCH ALL DATA FOR DASHBOARD WIDGETS ---

// 1. Top Picks
$recommendations = [];
$history_tags_sql = "SELECT c.ca_tags 
                     FROM tbl_user_history uh 
                     JOIN tbl_careers c ON uh.uh_item_id = c.ca_id 
                     WHERE uh.uh_us_id = ? AND uh.uh_item_type = 'career'";
if ($stmt = $conn->prepare($history_tags_sql)) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $tag_counts = [];
    while ($row = $result->fetch_assoc()) {
        $tags = explode(',', $row['ca_tags']);
        foreach ($tags as $tag) {
            $tag = trim($tag);
            if (!empty($tag)) { $tag_counts[$tag] = ($tag_counts[$tag] ?? 0) + 1; }
        }
    }
    arsort($tag_counts);
    $favorite_tags = array_slice(array_keys($tag_counts), 0, 3);
    if (!empty($favorite_tags)) {
        $conditions = [];
        foreach ($favorite_tags as $tag) { 
            $conditions[] = "ca_tags LIKE '%" . $conn->real_escape_string($tag) . "%'"; 
        }
        $where_clause = implode(' OR ', $conditions);
        $viewed_ids_result = $conn->query("SELECT uh_item_id FROM tbl_user_history WHERE uh_us_id = $user_id AND uh_item_type = 'career'");
        $viewed_ids = array_map(fn($row) => $row['uh_item_id'], $viewed_ids_result->fetch_all(MYSQLI_ASSOC));
        $viewed_ids_list = !empty($viewed_ids) ? implode(',', $viewed_ids) : '0';
        $rec_sql = "SELECT ca_id, ca_title FROM tbl_careers WHERE ($where_clause) AND ca_id NOT IN ($viewed_ids_list) LIMIT 4";
        $recommendations = $conn->query($rec_sql)->fetch_all(MYSQLI_ASSOC);
    }
    $stmt->close();
}

// 2. Trending
$trending_sql = "SELECT c.ca_id, c.ca_title 
                 FROM tbl_user_history uh 
                 JOIN tbl_careers c ON uh.uh_item_id = c.ca_id 
                 WHERE uh.uh_item_type = 'career' 
                 GROUP BY c.ca_id, c.ca_title 
                 ORDER BY COUNT(uh.uh_item_id) DESC LIMIT 4";
$trending_careers = $conn->query($trending_sql)->fetch_all(MYSQLI_ASSOC);

// 3. Last Quiz
$last_quiz_attempt = $conn->query("SELECT qa_completed_at FROM tbl_quiz_attempts WHERE qa_us_id = $user_id ORDER BY qa_id DESC LIMIT 1")->fetch_assoc();

// 4. Bookmarks
$recent_bookmarks = $conn->query("SELECT c.ca_id, c.ca_title 
                                  FROM tbl_bookmarks b 
                                  JOIN tbl_careers c ON b.bo_item_id = c.ca_id 
                                  WHERE b.bo_us_id = $user_id AND b.bo_item_type = 'career' 
                                  ORDER BY b.bo_id DESC LIMIT 4")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
/* Dashboard Styling */
.dashboard-row {
    display: flex;
    flex-wrap: wrap;
    gap: 25px;
}
.dashboard-col {
    flex: 1 1 calc(50% - 25px);
    display: flex;
}
.widget-box {
    flex: 1;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    padding: 25px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: all 0.3s ease;
}
.widget-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(106,27,154,0.3); /* purple glow */
}
.wc-title h4 {
    font-size: 1.4rem;
    font-weight: bold;
    color: #6a1b9a; /* purple headings */
    margin-bottom: 15px;
    text-transform: uppercase;
}
.widget-inner {
    flex-grow: 1;
}
.widget-inner p {
    color: #555;
    font-size: 0.95rem;
}
ul.list-checked {
    list-style: none;
    padding-left: 0;
}
ul.list-checked li {
    padding: 8px 0;
    font-size: 1rem;
    position: relative;
    transition: all 0.2s ease;
}
ul.list-checked li:before {
    content: "✔";
    color: #ffc107; /* yellow checkmark */
    margin-right: 8px;
}
ul.list-checked li:hover {
    color: #6a1b9a; /* purple hover */
    transform: translateX(5px);
}

/* Buttons (Yellow -> Purple) */
.btn.radius-xl {
    border-radius: 30px;
    background: linear-gradient(90deg, #ffc107, #ffeb3b); /* yellow */
    color: #222;
    padding: 10px 20px;
    transition: 0.3s ease;
    font-weight: 600;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
.btn.radius-xl:hover {
    background: linear-gradient(90deg, #6a1b9a, #8e24aa); /* purple hover */
    color: #fff;
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(106,27,154,0.4);
}
.btn-link {
    color: #6a1b9a;
    font-weight: bold;
    text-decoration: none;
}
.btn-link:hover { text-decoration: underline; color:#8e24aa; }

.title-head {
    font-size: 2rem;
    font-weight: bold;
    color: #333;
}
.page-banner {
    text-align: center;
    padding: 80px 0;
    background-size: cover !important;
    background-position: center;
    color: #fff;
}
.page-banner h1 {
    font-size: 3rem;
    font-weight: bold;
    animation: fadeInDown 1s ease;
}
</style>

<div class="page-content bg-white">
    <div class="page-banner ovbl-dark" style="background-image:url(assets/images/banner/banner1.jpg);">
        <div class="container">
            <div class="page-banner-entry">
                <h1 class="text-white animate__animated animate__fadeInDown">Dashboard</h1>
            </div>
        </div>
    </div>

    <div class="breadcrumb-row">
        <div class="container">
            <ul class="list-inline animate__animated animate__fadeIn animate__delay-1s">
                <li><a href="index.php">Home</a></li>
                <li>Dashboard</li>
            </ul>
        </div>
    </div>

    <div class="section-area section-sp2">
        <div class="container">
            <div class="row">
                <div class="col-md-12 heading-bx text-center">
                    <h2 class="title-head text-uppercase m-b0 animate__animated animate__fadeInUp">
                        Welcome, <?php echo htmlspecialchars($user_name); ?>!
                    </h2>
                    <p class="animate__animated animate__fadeInUp animate__delay-1s">
                        This is your personal dashboard. Track your progress and find your next step here.
                    </p>
                </div>
            </div>

            <div class="dashboard-row">
                <!-- Top Picks -->
                <div class="dashboard-col" data-aos="zoom-in">
                    <div class="widget-box">
                        <div class="wc-title"><h4>Top Picks For You</h4></div>
                        <div class="widget-inner">
                            <?php if (!empty($recommendations)): ?>
                                <p>Based on your activity, you might like:</p>
                                <ul class="list-checked">
                                    <?php foreach ($recommendations as $rec): ?>
                                        <li><a href="career_details.php?id=<?php echo $rec['ca_id']; ?>">
                                            <?php echo htmlspecialchars($rec['ca_title']); ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p>Explore careers to get personalized recommendations.</p>
                                <a href="careers.php" class="btn radius-xl">Explore Careers</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Trending Careers -->
                <div class="dashboard-col" data-aos="zoom-in" data-aos-delay="100">
                    <div class="widget-box">
                        <div class="wc-title"><h4>Trending Careers</h4></div>
                        <div class="widget-inner">
                            <?php if (!empty($trending_careers)): ?>
                                <p>Most popular careers on PathSeeker:</p>
                                <ul class="list-checked">
                                    <?php foreach ($trending_careers as $career): ?>
                                        <li><a href="career_details.php?id=<?php echo $career['ca_id']; ?>">
                                            <?php echo htmlspecialchars($career['ca_title']); ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p>No trending data available yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Quiz Results -->
                <div class="dashboard-col" data-aos="zoom-in" data-aos-delay="200">
                    <div class="widget-box">
                        <div class="wc-title"><h4>Quiz Results</h4></div>
                        <div class="widget-inner">
                            <?php if ($last_quiz_attempt): ?>
                                <p>Your last quiz was on: 
                                    <strong><?php echo date("F j, Y", strtotime($last_quiz_attempt['qa_completed_at'])); ?></strong>.
                                </p>
                                <a href="quiz_results.php" class="btn radius-xl">View Latest Results</a>
                            <?php else: ?>
                                <p>You haven't taken the interest quiz yet. Discover your path now!</p>
                                <a href="quiz.php" class="btn radius-xl">Take the Quiz</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Bookmarks -->
                <div class="dashboard-col" data-aos="zoom-in" data-aos-delay="300">
                    <div class="widget-box">
                        <div class="wc-title"><h4>Recent Bookmarks</h4></div>
                        <div class="widget-inner">
                            <?php if (!empty($recent_bookmarks)): ?>
                                <p>Your most recently saved careers:</p>
                                <ul class="list-checked">
                                    <?php foreach ($recent_bookmarks as $bookmark): ?>
                                        <li><a href="career_details.php?id=<?php echo $bookmark['ca_id']; ?>">
                                            <?php echo htmlspecialchars($bookmark['ca_title']); ?></a></li>
                                    <?php endforeach; ?>
                                </ul>
                                <a href="my_bookmarks.php" class="btn-link">View All Bookmarks</a>
                            <?php else: ?>
                                <p>You haven't bookmarked any items yet.</p>
                                <a href="careers.php" class="btn radius-xl">Explore Careers</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> 
</div>

<script>
AOS.init({ duration: 1200, once: true });
</script>

<?php require_once '../includes/footer.php'; ?>
