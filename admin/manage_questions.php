<?php
ob_start(); // start output buffering
session_start();
$page_title = "Manage Questions";
require_once 'includes/header.php';
require_once '../config/db.php';

// --- VALIDATE QUIZ ID ---
if (!isset($_GET['quiz_id']) || !is_numeric($_GET['quiz_id'])) {
    header("Location: manage_quizzes.php");
    exit();
}
$quiz_id = intval($_GET['quiz_id']);

// Fetch quiz details to display in the header
$quiz = $conn->prepare("SELECT qu_title FROM tbl_quizzes WHERE qu_id = ?");
$quiz->bind_param("i", $quiz_id);
$quiz->execute();
$quiz_title = $quiz->get_result()->fetch_assoc()['qu_title'] ?? 'Unknown Quiz';
$quiz->close();


// --- HANDLE POST/GET ACTIONS ---
$action = $_REQUEST['action'] ?? '';

// ADD QUESTION
if ($action == 'add_question' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO tbl_questions (qe_qu_id, qe_text, qe_ad_id) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $quiz_id, $_POST['question_text'], $_SESSION['admin_id']);
    $stmt->execute();
    header("Location: manage_questions.php?quiz_id=$quiz_id"); exit();
}

// ADD ANSWER
if ($action == 'add_answer' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO tbl_answers (an_qe_id, an_text, an_career_tags, an_ad_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issi", $_POST['question_id'], $_POST['answer_text'], $_POST['career_tags'], $_SESSION['admin_id']);
    $stmt->execute();
    header("Location: manage_questions.php?quiz_id=$quiz_id"); exit();
}

// DELETE QUESTION
if ($action == 'delete_question' && isset($_GET['qe_id'])) {
    $stmt = $conn->prepare("DELETE FROM tbl_questions WHERE qe_id = ?");
    $stmt->bind_param("i", $_GET['qe_id']);
    $stmt->execute(); // Answers will be deleted by CASCADE constraint
    header("Location: manage_questions.php?quiz_id=$quiz_id"); exit();
}

// DELETE ANSWER
if ($action == 'delete_answer' && isset($_GET['an_id'])) {
    $stmt = $conn->prepare("DELETE FROM tbl_answers WHERE an_id = ?");
    $stmt->bind_param("i", $_GET['an_id']);
    $stmt->execute();
    header("Location: manage_questions.php?quiz_id=$quiz_id"); exit();
}


// --- FETCH ALL QUESTIONS AND THEIR ANSWERS FOR THIS QUIZ ---
$questions = [];
$stmt_q = $conn->prepare("SELECT * FROM tbl_questions WHERE qe_qu_id = ? ORDER BY qe_id ASC");
$stmt_q->bind_param("i", $quiz_id);
$stmt_q->execute();
$result_q = $stmt_q->get_result();

while ($question = $result_q->fetch_assoc()) {
    $stmt_a = $conn->prepare("SELECT * FROM tbl_answers WHERE an_qe_id = ? ORDER BY an_id ASC");
    $stmt_a->bind_param("i", $question['qe_id']);
    $stmt_a->execute();
    $question['answers'] = $stmt_a->get_result()->fetch_all(MYSQLI_ASSOC);
    $questions[] = $question;
    $stmt_a->close();
}
$stmt_q->close();
$conn->close();
ob_end_flush(); 
?>

<style>
    .question-card { background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 25px; padding: 20px; }
    .question-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px; }
    .question-header h3 { margin: 0; }
    .answers-list { list-style: none; padding-left: 15px; border-left: 3px solid #f0f0f0; }
    .answers-list li { padding: 8px 0; display: flex; justify-content: space-between; align-items: center; }
    .answer-tags { font-size: 0.8em; background: #eee; padding: 3px 8px; border-radius: 10px; color: #555; }
    .add-form { margin-top: 15px; padding-top: 15px; border-top: 1px dashed #ddd; }
    /* Action buttons */
    .action-btn { background-color: #5bc0de; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; margin-left: 5px; } .delete-btn { background-color: #d9534f; } .add-new-btn { display: inline-block; margin-bottom: 20px; background-color: #5cb85c; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; } .form-container { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; } .form-group { margin-bottom: 15px; } label { display: block; margin-bottom: 5px; font-weight: bold; } input[type=text], textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
</style>

<h1>Manage Questions for: "<?php echo htmlspecialchars($quiz_title); ?>"</h1>
<a href="manage_quizzes.php" style="margin-bottom: 20px; display: inline-block;">&larr; Back to All Quizzes</a>

<div class="form-container">
    <h3>Add New Question</h3>
    <form action="manage_questions.php" method="post">
        <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
        <input type="hidden" name="action" value="add_question">
        <div class="form-group">
            <label for="question_text">Question Text</label>
            <textarea name="question_text" id="question_text" rows="2" required></textarea>
        </div>
        <button type="submit" class="add-new-btn">Save Question</button>
    </form>
</div>


<?php foreach ($questions as $q): ?>
<div class="question-card">
    <div class="question-header">
        <h3>Q: <?php echo htmlspecialchars($q['qe_text']); ?></h3>
        <div>
            <a href="?action=delete_question&qe_id=<?php echo $q['qe_id']; ?>&quiz_id=<?php echo $quiz_id; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure? This will delete the question and all its answers.');">Delete Question</a>
        </div>
    </div>
    
    <h4>Answers:</h4>
    <ul class="answers-list">
        <?php foreach ($q['answers'] as $a): ?>
        <li>
            <span><?php echo htmlspecialchars($a['an_text']); ?> <span class="answer-tags"><?php echo htmlspecialchars($a['an_career_tags']); ?></span></span>
            <a href="?action=delete_answer&an_id=<?php echo $a['an_id']; ?>&quiz_id=<?php echo $quiz_id; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure?');">Delete</a>
        </li>
        <?php endforeach; ?>
    </ul>
    
    <div class="add-form">
        <form action="manage_questions.php" method="post">
            <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
            <input type="hidden" name="question_id" value="<?php echo $q['qe_id']; ?>">
            <input type="hidden" name="action" value="add_answer">
            <div class="form-group">
                <label for="answer_text_<?php echo $q['qe_id']; ?>">New Answer Text</label>
                <input type="text" name="answer_text" id="answer_text_<?php echo $q['qe_id']; ?>" required>
            </div>
            <div class="form-group">
                <label for="career_tags_<?php echo $q['qe_id']; ?>">Career Tags (comma-separated)</label>
                <input type="text" name="career_tags" id="career_tags_<?php echo $q['qe_id']; ?>" required>
            </div>
            <button type="submit" class="add-new-btn" style="padding: 5px 10px; font-size: 0.9em;">Add Answer</button>
        </form>
    </div>
</div>
<?php endforeach; ?>


<?php require_once 'includes/footer.php'; ?>