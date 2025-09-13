<?php
ob_start(); // start output buffering
session_start();
// ===============================
// Page Setup
// ===============================
$page_title = "Interest Quiz - PathSeeker";

// Includes
require_once '../includes/header.php';
require_once '../config/db.php';

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// --- FETCH QUIZ DATA ---
$quiz_data = [];
$quiz_id = 1;

$sql = "SELECT q.qe_id, q.qe_text, a.an_id, a.an_text 
        FROM tbl_questions q
        JOIN tbl_answers a ON q.qe_id = a.an_qe_id
        WHERE q.qe_qu_id = ?
        ORDER BY q.qe_id, a.an_id";

if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("i", $quiz_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $question_id = $row['qe_id'];
        if (!isset($quiz_data[$question_id])) {
            $quiz_data[$question_id] = [
                'text' => $row['qe_text'],
                'answers' => []
            ];
        }
        $quiz_data[$question_id]['answers'][] = [
            'id' => $row['an_id'],
            'text' => $row['an_text']
        ];
    }
    $stmt->close();
}
$conn->close();
ob_end_flush(); 
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; }
.quiz-container { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.15); max-width: 900px; margin: 50px auto; }
.quiz-header { text-align: center; margin-bottom: 40px; }
.quiz-header h1 { font-size: 2.5rem; font-weight: bold; color: #333; }
.quiz-header p { font-size: 1.1rem; color: #666; }

/* Progress bar */
.progress { height: 14px; border-radius: 7px; background: #eaeaea; margin-bottom: 40px; overflow: hidden; position: relative; }
.progress-bar { height: 100%; background: linear-gradient(90deg, #ffc107, #ffeb3b); width: 0%; transition: width 0.4s ease; }

/* Question block */
.question-block { margin-bottom: 35px; padding: 20px; border-radius: 10px; background: #fafafa; box-shadow: inset 0 0 8px rgba(0,0,0,0.05); }
.question-text { font-size: 1.3em; font-weight: 600; color: #222; margin-bottom: 20px; }
.answers-list { list-style: none; padding-left: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px; }
.answers-list input[type="radio"] { display: none; }
.answers-list label { 
    display: block; 
    padding: 15px; 
    border: 2px solid #ddd; 
    border-radius: 8px; 
    cursor: pointer; 
    font-size: 1em; 
    color: #444; 
    background: #fff; 
    transition: all 0.3s ease; 
    text-align: center; 
}
.answers-list label:hover { 
    border-color: #6a1b9a; 
    background: #f3e5f5; /* light purple */
}
.answers-list input[type="radio"]:checked + label { 
    border-color: #ffc107; 
    background: #fff9c4; 
    color: #222; 
    font-weight: bold; 
    transform: scale(1.05); 
    box-shadow: 0 4px 12px rgba(0,0,0,0.2); 
}

/* Submit Button */
.submit-btn { 
    background: linear-gradient(90deg, #ffc107, #ffeb3b); /* yellow */
    color: #222; 
    padding: 15px 25px; 
    border: none; 
    border-radius: 6px; 
    cursor: pointer; 
    font-size: 18px; 
    display: block; 
    width: 100%; 
    font-weight: bold; 
    transition: all 0.3s ease; 
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}
.submit-btn:hover { 
    transform: translateY(-2px) scale(1.03); 
    background: linear-gradient(90deg, #6a1b9a, #8e24aa); /* purple hover */
    box-shadow: 0 6px 15px rgba(106,27,154,0.4);
    color: #fff;
}
</style>

<div class="quiz-container animate__animated animate__fadeInUp" data-aos="fade-up">
    <div class="quiz-header">
        <h1>✨ Interest Quiz</h1>
        <p>Answer the questions below to get a personalized career recommendation.</p>
    </div>

    <!-- Progress Bar -->
    <div class="progress">
        <div class="progress-bar" id="quizProgress"></div>
    </div>
    <p class="text-center" id="progressText"><strong>0%</strong> Completed</p>

    <form action="quiz_results.php" method="post" id="quizForm">
        <?php $total_q = count($quiz_data); $q_count = 0; ?>
        <?php foreach ($quiz_data as $question_id => $question): $q_count++; ?>
            <div class="question-block" data-aos="fade-up" data-aos-delay="<?= $q_count * 100 ?>">
                <p class="question-text"><?= htmlspecialchars($question['text']); ?></p>
                <ul class="answers-list">
                    <?php foreach ($question['answers'] as $answer): ?>
                        <li>
                            <input type="radio" id="ans<?= $answer['id']; ?>" name="answers[<?= $question_id; ?>]" value="<?= $answer['id']; ?>" required>
                            <label for="ans<?= $answer['id']; ?>"><?= htmlspecialchars($answer['text']); ?></label>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>

        <button type="submit" class="submit-btn">🚀 Submit Answers</button>
    </form>
</div>

<script>
AOS.init({ duration: 1000, once: true });

const totalQuestions = <?= $total_q; ?>;
const form = document.getElementById('quizForm');
const progressBar = document.getElementById('quizProgress');
const progressText = document.getElementById('progressText');

form.addEventListener('change', () => {
    let answered = document.querySelectorAll('input[type="radio"]:checked').length;
    let progress = (answered / totalQuestions) * 100;
    progressBar.style.width = progress + "%";
    progressText.innerHTML = "<strong>" + Math.round(progress) + "%</strong> Completed";
});
</script>

<?php require_once '../includes/footer.php'; ?>
