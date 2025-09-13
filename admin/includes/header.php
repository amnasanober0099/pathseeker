<?php
// We must start the session on all admin pages.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check: Redirect if not logged in as admin.
if (!isset($_SESSION['admin_loggedin']) || $_SESSION['admin_loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/favicon.png" />
    
    <title><?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?> - PathSeeker</title>
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" type="text/css" href="assets/css/assets.css">
    <link rel="stylesheet" type="text/css" href="assets/vendors/calendar/fullcalendar.css">
    
    <link rel="stylesheet" type="text/css" href="assets/css/typography.css">
    
    <link rel="stylesheet" type="text/css" href="assets/css/shortcodes/shortcodes.css">
    
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="assets/css/dashboard.css">
    <link class="skin" rel="stylesheet" type="text/css" href="assets/css/color/color-1.css">
</head>
<body class="ttr-opened-sidebar ttr-pinned-sidebar">
    
    <header class="ttr-header">
        <div class="ttr-header-wrapper">
            <div class="ttr-toggle-sidebar ttr-material-button">
                <i class="ti-close ttr-open-icon"></i>
                <i class="ti-menu ttr-close-icon"></i>
            </div>
            <div class="ttr-logo-box">
                <div>
                    <a href="index.php" class="ttr-logo">
                        <img class="ttr-logo-desktop" alt="" src="assets/images/logofinal.png" width="160" height="27">
                    </a>
                </div>
            </div>
            <div class="ttr-header-right ttr-with-seperator">
                <ul class="ttr-header-navigation">
                    <li>
                        <a href="../public/index.php" target="_blank" class="ttr-material-button"><i class="fa fa-external-link"></i> View Site</a>
                    </li>
                    <li>
                        <a href="#" class="ttr-material-button ttr-submenu-toggle"><span class="ttr-user-avatar"><img alt="" src="assets/images/testimonials/pic3.jpg" width="32" height="32"></span></a>
                        <div class="ttr-header-submenu">
                            <ul>
                                <li><span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span></li>
                                <li><a href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <div class="ttr-sidebar">
        <div class="ttr-sidebar-wrapper content-scroll">
            <div class="ttr-sidebar-logo">
                <a href="index.php"><img alt="" src="assets/images/logofinal.png" width="122" height="27"></a>
            </div>
            <nav class="ttr-sidebar-navi">
                <ul>
                    <li><a href="index.php" class="ttr-material-button"><span class="ttr-icon"><i class="ti-home"></i></span><span class="ttr-label">Dashboard</span></a></li>
                    <li><a href="manage_careers.php" class="ttr-material-button"><span class="ttr-icon"><i class="ti-briefcase"></i></span><span class="ttr-label">Manage Careers</span></a></li>
                    <li><a href="manage_multimedia.php" class="ttr-material-button"><span class="ttr-icon"><i class="ti-video-camera"></i></span><span class="ttr-label">Manage Multimedia</span></a></li>
                    <li><a href="manage_resources.php" class="ttr-material-button"><span class="ttr-icon"><i class="ti-files"></i></span><span class="ttr-label">Manage Resources</span></a></li>
                    <li><a href="manage_quizzes.php" class="ttr-material-button"><span class="ttr-icon"><i class="ti-help-alt"></i></span><span class="ttr-label">Manage Quizzes</span></a></li>
                    <li><a href="manage_users.php" class="ttr-material-button"><span class="ttr-icon"><i class="ti-user"></i></span><span class="ttr-label">Manage Users</span></a></li>
                    <li><a href="approve_stories.php" class="ttr-material-button"><span class="ttr-icon"><i class="ti-thumb-up"></i></span><span class="ttr-label">Approve Stories</span></a></li>
                    <li><a href="view_feedback.php" class="ttr-material-button"><span class="ttr-icon"><i class="ti-comments"></i></span><span class="ttr-label">View Feedback</span></a></li>
                    <li class="ttr-seperate"></li>
                </ul>
            </nav>
        </div>
    </div>
    <main class="ttr-wrapper">
        <div class="container-fluid">