<?php
// Set the page title
$page_title = "Submit Feedback - PathSeeker";

// Include essential files
require_once '../includes/header.php';
require_once '../config/db.php';

// Initialize variables
$type = $message = "";
$errors = [];
$success_message = "";

// Process form when it's submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Validate feedback type
    $allowed_types = ['bug', 'suggestion', 'query'];
    if (empty($_POST["type"]) || !in_array($_POST["type"], $allowed_types)) {
        $errors['type'] = "Please select a valid feedback type.";
    } else {
        $type = $_POST["type"];
    }

    // 2. Validate message
    if (empty(trim($_POST["message"]))) {
        $errors['message'] = "Please enter your message.";
    } else {
        $message = trim($_POST["message"]);
    }

    // If there are no errors, insert into the database
    if (empty($errors)) {
        $sql = "INSERT INTO tbl_feedback (fe_us_id, fe_type, fe_message) VALUES (?, ?, ?)";
        
        if ($stmt = $conn->prepare($sql)) {
            // Check if a user is logged in. If so, use their ID. If not, use NULL.
            $user_id = $_SESSION['user_id'] ?? null;
            
            // Bind parameters. The 'i' for user_id will handle NULL correctly.
            $stmt->bind_param("iss", $user_id, $type, $message);
            
            if ($stmt->execute()) {
                $success_message = "Thank you! Your feedback has been submitted successfully.";
            } else {
                $errors['submit'] = "Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<style>
    .form-container { background: #fff; padding: 20px 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 600px; margin: 20px auto; }
    .form-container h2 { text-align: center; color: #333; }
    .form-group { margin-bottom: 20px; }
    label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
    select, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-family: Arial, sans-serif; font-size: 1em;}
    textarea { resize: vertical; min-height: 120px; }
    .error-text { color: #d9534f; font-size: 0.9em; margin-top: 5px;}
    .success-text { text-align: center; color: #3c763d; background-color: #dff0d8; border: 1px solid #d6e9c6; padding: 15px; border-radius: 4px; margin-bottom: 20px;}
    .btn { background-color: #5cb85c; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
    .btn:hover { background-color: #4cae4c; }
</style>

<div class="form-container">
    <h2>Submit Feedback</h2>
    <p>Have a suggestion, a bug to report, or a question? Let us know!</p>
    
    <?php if (!empty($success_message)): ?>
        <div class="success-text"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <?php if (!empty($errors['submit'])) echo '<p class="error-text">' . $errors['submit'] . '</p>'; ?>
        
        <div class="form-group">
            <label for="type">Feedback Type</label>
            <select name="type" id="type" required>
                <option value="" disabled selected>-- Please choose an option --</option>
                <option value="bug">Report a Bug</option>
                <option value="suggestion">Make a Suggestion</option>
                <option value="query">Ask a Question</option>
            </select>
            <?php if (!empty($errors['type'])) echo '<p class="error-text">' . $errors['type'] . '</p>'; ?>
        </div>

        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea name="message" id="message" required><?php echo htmlspecialchars($message); ?></textarea>
            <?php if (!empty($errors['message'])) echo '<p class="error-text">' . $errors['message'] . '</p>'; ?>
        </div>
        
        <div class="form-group">
            <input type="submit" class="btn" value="Send Feedback">
        </div>
    </form>
</div>

<?php
// Include the footer
require_once '../includes/footer.php';
?>