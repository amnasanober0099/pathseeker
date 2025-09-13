<?php
// Set the page title
$page_title = "Share Your Story - PathSeeker";

require_once '../includes/header.php';
require_once '../config/db.php';

// --- AUTH CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=auth");
    exit();
}

$title = $content = "";
$errors = [];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["title"]))) {
        $errors['title'] = "Please enter a title for your story.";
    } else {
        $title = trim($_POST["title"]);
    }

    if (empty(trim($_POST["content"]))) {
        $errors['content'] = "Please write your story before submitting.";
    } else {
        $content = trim($_POST["content"]);
    }

    if (empty($errors)) {
        $sql = "INSERT INTO tbl_success_stories (ss_us_id, ss_title, ss_content, ss_status) VALUES (?, ?, ?, 'pending')";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("iss", $_SESSION['user_id'], $title, $content);
            if ($stmt->execute()) {
                echo "<script>window.location.href='success_stories.php?status=submitted';</script>";
                exit();
            } else {
                $errors['submit'] = "Something went wrong. Please try again later.";
            }
            $stmt->close();
        }
    }
    $conn->close();
}
?>

<!-- External Libraries -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
body { background: #f4f6f9; font-family: 'Segoe UI', sans-serif; }

.form-container {
    background: #fff;
    padding: 40px 50px;
    border-radius: 15px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    max-width: 750px;
    margin: 50px auto;
    transition: all 0.3s ease;
}
.form-container:hover {
    transform: translateY(-5px);
    box-shadow: 0 18px 40px rgba(0,0,0,0.25);
}
.form-container h2 {
    text-align: center;
    font-size: 2.2rem;
    font-weight: bold;
    color: #333;
    margin-bottom: 10px;
}
.form-container p {
    text-align: center;
    color: #777;
    margin-bottom: 30px;
}
.form-group { margin-bottom: 25px; }
label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #444;
}
input[type="text"], textarea {
    width: 100%;
    padding: 14px 18px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 1em;
    transition: all 0.3s ease;
    background: #fafafa;
}
input[type="text"]:focus, textarea:focus {
    border-color: #ff9800;
    background: #fff8e1;
    box-shadow: 0 0 8px rgba(255,152,0,0.4);
    outline: none;
}
textarea { resize: vertical; min-height: 180px; }

.error-text { color: #e74c3c; font-size: 0.9em; margin-top: 5px; }

.btn {
    background: linear-gradient(90deg,#ff9800,#f44336);
    color: #fff;
    padding: 14px 25px;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    font-size: 18px;
    font-weight: bold;
    width: 100%;
    text-transform: uppercase;
    transition: all 0.3s ease;
}
.btn:hover {
    background: linear-gradient(90deg,#f44336,#ff9800);
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.3);
}
</style>

<div class="form-container animate__animated animate__fadeInUp" data-aos="zoom-in">
    <h2>🌟 Share Your Success Story</h2>
    <p>Inspire others by telling how PathSeeker helped you in your career journey. Your story will be reviewed before publishing.</p>
    
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <?php if (!empty($errors['submit'])) echo '<p class="error-text text-center">' . $errors['submit'] . '</p>'; ?>
        
        <div class="form-group" data-aos="fade-right">
            <label for="title">📌 Story Title</label>
            <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($title); ?>">
            <?php if (!empty($errors['title'])) echo '<p class="error-text">' . $errors['title'] . '</p>'; ?>
        </div>

        <div class="form-group" data-aos="fade-left">
            <label for="content">📝 Your Story</label>
            <textarea name="content" id="content"><?php echo htmlspecialchars($content); ?></textarea>
            <?php if (!empty($errors['content'])) echo '<p class="error-text">' . $errors['content'] . '</p>'; ?>
        </div>
        
        <div class="form-group" data-aos="zoom-in">
            <input type="submit" class="btn" value="🚀 Submit for Review">
        </div>
    </form>
</div>

<script>
AOS.init({ duration: 1000, once: true });
</script>

<?php require_once '../includes/footer.php'; ?>
