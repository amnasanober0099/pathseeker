<?php
$page_title = "My Profile - PathSeeker";
require_once '../includes/header.php';
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all profile data
$stmt_user = $conn->prepare("SELECT us_name, us_email, us_role, us_resume_path FROM tbl_users WHERE us_id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

$education = $conn->query("SELECT * FROM tbl_education WHERE ed_us_id = $user_id ORDER BY ed_end_year DESC")->fetch_all(MYSQLI_ASSOC);
$experience = $conn->query("SELECT * FROM tbl_experience WHERE ex_us_id = $user_id ORDER BY ex_start_date DESC")->fetch_all(MYSQLI_ASSOC);
$skills = $conn->query("SELECT * FROM tbl_skills WHERE sk_us_id = $user_id ORDER BY sk_name ASC")->fetch_all(MYSQLI_ASSOC);
$interests = $conn->query("SELECT * FROM tbl_interests WHERE in_us_id = $user_id ORDER BY in_name ASC")->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
/* Page container */
.profile-container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 0 20px;
}

/* Profile Header */
.profile-header {
    display: flex; justify-content: space-between; align-items: center;
    margin-bottom: 40px; padding: 25px;
    border-radius: 12px;
    background: linear-gradient(90deg, #ffc107, #ffeb3b); /* yellow gradient */
    color: #222;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
.profile-header h1 { margin: 0; font-size: 2.2rem; font-weight: bold; }
.edit-btn {
    background: #6a1b9a; color: #fff; padding: 10px 20px;
    text-decoration: none; border-radius: 30px; font-weight: bold;
    transition: all 0.3s ease;
}
.edit-btn:hover {
    background: #8e24aa;
    transform: scale(1.05);
}

/* Section Cards */
.profile-section {
    background: #fff; padding: 30px; border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    transition: all 0.3s ease;
}
.profile-section:hover { transform: translateY(-5px); }

/* Section Headings */
.profile-section h3 {
    margin-top: 0;
    border-bottom: 2px solid #eee;
    padding-bottom: 12px;
    font-size: 1.5rem;
    color: #6a1b9a; /* purple */
}

/* Text + Empty State */
.empty-state { color: #777; font-style: italic; margin-top: 10px; }
.record-item { padding: 15px 0; border-bottom: 1px solid #f0f0f0; }
.record-item:last-child { border-bottom: none; }
.record-item p { margin: 5px 0 0 0; font-size: 0.95em; color: #555; }

/* Skills + Interests */
.skill-item {
    display: inline-block;
    background: #ffecb3; /* light yellow */
    color: #333;
    padding: 8px 15px;
    border-radius: 20px;
    margin: 6px 6px 6px 0;
    font-size: 0.9em;
    font-weight: bold;
    transition: all 0.3s ease;
}
.skill-item:hover {
    background: #6a1b9a;
    color: #fff;
    transform: scale(1.1);
}

.download-link { color: #6a1b9a; font-weight: bold; text-decoration: none; }
.download-link:hover { text-decoration: underline; color:#8e24aa; }

/* Responsive */
@media (max-width: 768px) {
    .profile-header { flex-direction: column; text-align: center; gap: 15px; }
}
</style>

<div class="profile-container">
    <div class="profile-header animate__animated animate__fadeInDown">
        <h1>My Career Passport</h1>
        <a href="edit_profile.php" class="edit-btn">✏️ Edit Profile</a>
    </div>

    <div class="profile-section" data-aos="fade-up">
        <h3><?php echo htmlspecialchars($user['us_name']); ?></h3>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['us_email']); ?></p>
        <p><strong>Role:</strong> <span style="text-transform: capitalize;"><?php echo htmlspecialchars($user['us_role']); ?></span></p>
        <?php if (!empty($user['us_resume_path'])): ?>
            <p><strong>Resume:</strong> <a href="<?php echo htmlspecialchars($user['us_resume_path']); ?>" class="download-link" target="_blank">📄 Download Resume</a></p>
        <?php endif; ?>
    </div>

    <div class="profile-section" data-aos="fade-up" data-aos-delay="100">
        <h3>🎓 Education</h3>
        <?php if (!empty($education)): ?>
            <?php foreach ($education as $edu): ?>
                <div class="record-item">
                    <strong><?php echo htmlspecialchars($edu['ed_degree']); ?></strong><br>
                    <small><?php echo htmlspecialchars($edu['ed_institute']); ?> (<?php echo $edu['ed_start_year']; ?> - <?php echo $edu['ed_end_year']; ?>)</small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">You haven't added any education records yet. <a href="edit_profile.php">Add one now</a>.</p>
        <?php endif; ?>
    </div>

    <div class="profile-section" data-aos="fade-up" data-aos-delay="200">
        <h3>💼 Work Experience</h3>
        <?php if (!empty($experience)): ?>
            <?php foreach ($experience as $exp): ?>
                <div class="record-item">
                    <strong><?php echo htmlspecialchars($exp['ex_title']); ?></strong> at <?php echo htmlspecialchars($exp['ex_company']); ?><br>
                    <small><?php echo date('M Y', strtotime($exp['ex_start_date'])); ?> - <?php echo $exp['ex_end_date'] ? date('M Y', strtotime($exp['ex_end_date'])) : 'Present'; ?></small>
                    <p><?php echo nl2br(htmlspecialchars($exp['ex_description'])); ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">You haven't added any work experience yet. <a href="edit_profile.php">Add some now</a>.</p>
        <?php endif; ?>
    </div>

    <div class="profile-section" data-aos="fade-up" data-aos-delay="300">
        <h3>🛠 Skills</h3>
        <?php if (!empty($skills)): ?>
            <?php foreach ($skills as $skill): ?>
                <span class="skill-item"><?php echo htmlspecialchars($skill['sk_name']); ?> (<?php echo htmlspecialchars($skill['sk_level']); ?>)</span>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">You haven't added any skills yet. <a href="edit_profile.php">Add some now</a>.</p>
        <?php endif; ?>
    </div>

    <div class="profile-section" data-aos="fade-up" data-aos-delay="400">
        <h3>💡 Interests</h3>
        <?php if (!empty($interests)): ?>
            <?php foreach ($interests as $interest): ?>
                <span class="skill-item"><?php echo htmlspecialchars($interest['in_name']); ?></span>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="empty-state">You haven't added any interests yet. <a href="edit_profile.php">Add some now</a>.</p>
        <?php endif; ?>
    </div>
</div>

<script>
AOS.init({ duration: 1200, once: true });
</script>

<?php require_once '../includes/footer.php'; ?>
