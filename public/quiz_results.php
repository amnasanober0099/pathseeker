<?php
ob_start(); // start output buffering
session_start();
// ===============================
// Page Setup
// ===============================
$page_title = "Quiz Results - PathSeeker";

// Includes
require_once '../includes/header.php';
require_once '../config/db.php';

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// --- INPUT VALIDATION ---
if ($_SERVER["REQUEST_METHOD"] != "POST" || empty($_POST['answers'])) {
    header("Location: quiz.php");
    exit();
}

// --- PROCESS ANSWERS ---
$submitted_answer_ids = $_POST['answers'];
$tag_counts = [];

// Fetch answer tags
$placeholders = implode(',', array_fill(0, count($submitted_answer_ids), '?'));
$sql = "SELECT an_career_tags FROM tbl_answers WHERE an_id IN ($placeholders)";
if ($stmt = $conn->prepare($sql)) {
    $types = str_repeat('i', count($submitted_answer_ids));
    $stmt->bind_param($types, ...$submitted_answer_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $tags = explode(',', $row['an_career_tags']);
        foreach ($tags as $tag) {
            $tag = trim($tag);
            if (!empty($tag)) {
                $tag_counts[$tag] = ($tag_counts[$tag] ?? 0) + 1;
            }
        }
    }
    $stmt->close();
}

// Find top tag
$top_tag = "General";
if (!empty($tag_counts)) {
    arsort($tag_counts);
    $top_tag = key($tag_counts);
}

// Save quiz attempt
$user_id = $_SESSION['user_id'];
$quiz_id = 1;
$sql_attempt = "INSERT INTO tbl_quiz_attempts (qa_us_id, qa_qu_id, qa_completed_at) VALUES (?, ?, NOW())";
if ($stmt_attempt = $conn->prepare($sql_attempt)) {
    $stmt_attempt->bind_param("ii", $user_id, $quiz_id);
    $stmt_attempt->execute();
    $attempt_id = $conn->insert_id;
    $stmt_attempt->close();

    $sql_user_answers = "INSERT INTO tbl_user_answers (ua_qa_id, ua_an_id) VALUES (?, ?)";
    if ($stmt_user_answers = $conn->prepare($sql_user_answers)) {
        foreach ($submitted_answer_ids as $answer_id) {
            $stmt_user_answers->bind_param("ii", $attempt_id, $answer_id);
            $stmt_user_answers->execute();
        }
        $stmt_user_answers->close();
    }
}

// Fetch recommended careers
$recommended_careers = [];
$sql_careers = "SELECT ca_id, ca_title, ca_description FROM tbl_careers WHERE ca_tags LIKE ?";
if ($stmt_careers = $conn->prepare($sql_careers)) {
    $search_term = "%" . $top_tag . "%";
    $stmt_careers->bind_param("s", $search_term);
    $stmt_careers->execute();
    $result_careers = $stmt_careers->get_result();
    while ($row_career = $result_careers->fetch_assoc()) {
        $recommended_careers[] = $row_career;
    }
    $stmt_careers->close();
}
$conn->close();
ob_end_flush(); 
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

<style>
body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; }
.results-container { text-align: center; padding: 40px; }

/* Results Summary */
.results-summary {
    background: linear-gradient(135deg, #ffc107, #ffeb3b); /* yellow gradient */
    color: #222;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    max-width: 700px;
    margin: auto;
}
.results-summary h1 { margin: 0; font-size: 2.5rem; font-weight: bold; color: #6a1b9a; } /* purple heading */
.results-summary p { margin-top: 10px; font-size: 1.2rem; color: #333; }

/* Top interest badge */
.top-interest {
    background: #fff9c4; /* light yellow */
    color: #6a1b9a; /* purple text */
    padding: 12px 30px;
    border-radius: 30px;
    display: inline-block;
    margin-top: 20px;
    font-weight: bold;
    font-size: 1.2rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

/* Recommendations */
.recommendations-header {
    margin: 50px 0 30px;
    font-size: 2rem;
    font-weight: bold;
    color: #333;
}
.career-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    padding: 20px;
}
.career-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: transform .3s ease, box-shadow .3s ease;
}
.career-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(106,27,154,0.3); /* purple shadow */
}
.career-card h3 {
    margin-top: 0;
    color: #6a1b9a; /* purple headings */
    font-size: 1.4rem;
}
.career-card p { color: #555; font-size: 0.95rem; line-height: 1.4; }

/* Buttons */
.read-more-btn {
    display: inline-block;
    margin-top: 15px;
    background: linear-gradient(90deg, #ffc107, #ffeb3b); /* yellow */
    color: #222;
    padding: 10px 20px;
    border-radius: 25px;
    text-decoration: none;
    font-size: 0.95rem;
    transition: all 0.3s ease;
    font-weight: 600;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
.read-more-btn:hover {
    background: linear-gradient(90deg, #6a1b9a, #8e24aa); /* purple hover */
    color: #fff;
    box-shadow: 0 6px 15px rgba(106,27,154,0.4);
}
</style>

<div class="results-container animate__animated animate__fadeIn">
    <div class="results-summary" data-aos="zoom-in">
        <h1>🎉 Your Quiz Results</h1>
        <p>Based on your answers, your primary area of interest is:</p>
        <h2 class="top-interest"><?= htmlspecialchars($top_tag); ?></h2>
    </div>

    <h2 class="recommendations-header" data-aos="fade-up">Recommended Careers For You</h2>

    <?php if (!empty($recommended_careers)): ?>
        <div class="career-grid">
            <?php foreach ($recommended_careers as $career): ?>
                <div class="career-card" data-aos="fade-up">
                    <h3>🚀 <?= htmlspecialchars($career['ca_title']); ?></h3>
                    <p><?= htmlspecialchars(substr($career['ca_description'], 0, 150)) . '...'; ?></p>
                    <a href="career_details.php?id=<?= $career['ca_id']; ?>" class="read-more-btn">Read More</a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No specific careers found for your top interest. Try exploring our <a href="careers.php">Career Bank</a>!</p>
    <?php endif; ?>
</div>

<script>
AOS.init({ duration: 1000, once: true });

// 🎉 Confetti on load
window.onload = () => {
    confetti({
        particleCount: 150,
        spread: 100,
        origin: { y: 0.6 }
    });
};
</script>

<?php require_once '../includes/footer.php'; ?>
