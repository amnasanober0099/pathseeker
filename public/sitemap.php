<?php
// Set the page title
$page_title = "Sitemap - PathSeeker";

// Include the header
require_once '../includes/header.php';
?>

<style>
    .sitemap-container {
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .sitemap-section {
        margin-bottom: 25px;
    }
    .sitemap-section h3 {
        border-bottom: 2px solid #eee;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }
    .sitemap-section ul {
        list-style: none;
        padding-left: 0;
    }
    .sitemap-section ul li {
        margin-bottom: 8px;
    }
    .sitemap-section ul li a {
        text-decoration: none;
        color: #5cb85c;
    }
    .sitemap-section ul li a:hover {
        text-decoration: underline;
    }
</style>

<div class="sitemap-container">
    <h1>Sitemap</h1>
    <p>Navigate through the pages of the PathSeeker application.</p>

    <div class="sitemap-section">
        <h3>Main Pages</h3>
        <ul>
            <li><a href="index.php">Homepage</a></li>
            <li><a href="careers.php">Career Bank</a></li>
            <li><a href="multimedia.php">Multimedia Center</a></li>
            <li><a href="resources.php">Resource Library</a></li>
            <li><a href="success_stories.php">Success Stories</a></li>
            <li><a href="feedback.php">Submit Feedback</a></li>
        </ul>
    </div>

    <div class="sitemap-section">
        <h3>User Account</h3>
        <ul>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="dashboard.php">My Dashboard</a></li>
                <li><a href="profile.php">My Profile</a></li>
                <li><a href="edit_profile.php">Edit Profile</a></li>
                <li><a href="my_bookmarks.php">My Bookmarks</a></li>
                <li><a href="quiz.php">Interest Quiz</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
                <li><a href="forgot_password.php">Forgot Password</a></li>
            <?php endif; ?>
        </ul>
    </div>

    <div class="sitemap-section">
        <h3>Administrator</h3>
        <ul>
            <li><a href="admin/login.php">Admin Panel Login</a></li>
        </ul>
    </div>
</div>

<?php
// Include the footer
require_once '../includes/footer.php';
?>