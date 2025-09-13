<?php
$page_title = "Edit Profile - PathSeeker";
require_once '../includes/header.php';
require_once '../config/db.php';

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$errors = [];
$success_message = "";

// --- FORM HANDLING ---
// (Keep your same PHP form processing logic here)

// --- DATA FETCHING ---
$user_data = $conn->query("SELECT us_resume_path FROM tbl_users WHERE us_id = $user_id")->fetch_assoc();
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
/* Container */
.edit-container {
    max-width: 1000px;
    margin: 50px auto;
    padding: 0 20px;
}

/* Sections */
.profile-section {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    transition: all 0.3s ease;
}
.profile-section:hover { transform: translateY(-5px); }

.profile-section h3 {
    margin-top: 0;
    border-bottom: 2px solid #eee;
    padding-bottom: 12px;
    font-size: 1.4rem;
    color: #6a1b9a; /* purple heading */
}

/* Current items list */
.current-items-list { list-style: none; padding: 0; margin: 0; }
.current-item {
    display: flex; justify-content: space-between; align-items: center;
    padding: 12px 0; border-bottom: 1px solid #f0f0f0;
}
.current-item:last-child { border-bottom: none; }

/* Delete button */
.delete-btn {
    background: #e53935; color: white; border: none;
    padding: 6px 12px; border-radius: 6px;
    cursor: pointer; font-size: 0.9rem;
    transition: 0.3s ease;
}
.delete-btn:hover { background: #b71c1c; transform: scale(1.05); }

/* Forms */
.add-form { margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; }
.form-row { display: flex; gap: 15px; margin-bottom: 15px; flex-wrap: wrap; }
.form-row .form-group { flex: 1; min-width: 200px; }
.form-group { margin-bottom: 15px; }
label { display: block; margin-bottom: 6px; font-weight: bold; color: #444; }
input[type="text"], input[type="number"], input[type="date"], textarea, select, input[type="file"] {
    width: 100%; padding: 10px; border: 1px solid #ddd;
    border-radius: 6px; font-size: 0.95rem;
    transition: border 0.2s ease;
}
input:focus, textarea:focus, select:focus {
    border-color: #6a1b9a;
    outline: none;
}

/* Add button (Yellow → Purple) */
.btn-add {
    background: linear-gradient(90deg, #ffc107, #ffeb3b); /* yellow */
    color: #222;
    padding: 10px 20px;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
.btn-add:hover {
    transform: scale(1.05);
    background: linear-gradient(90deg, #6a1b9a, #8e24aa); /* purple hover */
    color: #fff;
    box-shadow: 0 6px 15px rgba(106,27,154,0.4);
}

/* Alerts */
.alert {
    padding: 15px; margin-bottom: 20px; border-radius: 8px;
    font-weight: 500;
}
.alert-danger { background: #f8d7da; color: #842029; }
.alert-success { background: #d1e7dd; color: #0f5132; }
</style>

<div class="edit-container">
    <h1 class="animate__animated animate__fadeInDown">✏️ Edit Your Career Passport</h1>

    <?php 
    if (!empty($success_message)) echo '<div class="alert alert-success animate__animated animate__fadeInUp">' . $success_message . '</div>';
    if (!empty($errors)) {
        echo '<div class="alert alert-danger animate__animated animate__fadeInUp"><ul>';
        foreach ($errors as $error) { echo '<li>' . $error . '</li>'; }
        echo '</ul></div>';
    }
    ?>

    <!-- Resume -->
    <div class="profile-section" data-aos="fade-up">
        <h3>📄 My Resume</h3>
        <?php if (!empty($user_data['us_resume_path'])): ?>
            <p>Current resume: <a href="<?= htmlspecialchars($user_data['us_resume_path']); ?>" target="_blank" style="color:#6a1b9a; font-weight:bold;">View Resume</a></p>
        <?php else: ?><p>You have not uploaded a resume yet.</p><?php endif; ?>
        <form method="post" enctype="multipart/form-data" class="add-form">
            <input type="hidden" name="action" value="upload_resume">
            <div class="form-group"><input type="file" name="resume" accept=".pdf" required></div>
            <button type="submit" class="btn-add">Upload Resume</button>
        </form>
    </div>

    <!-- Education -->
    <div class="profile-section" data-aos="fade-up">
        <h3>🎓 My Education</h3>
        <ul class="current-items-list">
            <?php foreach ($education as $edu): ?>
                <li class="current-item">
                    <span><strong><?= htmlspecialchars($edu['ed_degree']); ?></strong> at <?= htmlspecialchars($edu['ed_institute']); ?> (<?= $edu['ed_end_year']; ?>)</span>
                    <form method="post" style="margin:0;">
                        <input type="hidden" name="action" value="delete_education">
                        <input type="hidden" name="edu_id" value="<?= $edu['ed_id']; ?>">
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
        <form method="post" class="add-form">
            <h4>Add New Education</h4>
            <input type="hidden" name="action" value="add_education">
            <div class="form-row">
                <div class="form-group"><label>Degree</label><input type="text" name="degree" required></div>
                <div class="form-group"><label>Institute</label><input type="text" name="institute" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Start Year</label><input type="number" name="start_year" required></div>
                <div class="form-group"><label>End Year</label><input type="number" name="end_year" required></div>
            </div>
            <button type="submit" class="btn-add">Add Education</button>
        </form>
    </div>

    <!-- Experience -->
    <div class="profile-section" data-aos="fade-up">
        <h3>💼 My Work Experience</h3>
        <ul class="current-items-list">
            <?php foreach ($experience as $exp): ?>
                <li class="current-item">
                    <span><strong><?= htmlspecialchars($exp['ex_title']); ?></strong> at <?= htmlspecialchars($exp['ex_company']); ?></span>
                    <form method="post" style="margin:0;">
                        <input type="hidden" name="action" value="delete_experience">
                        <input type="hidden" name="exp_id" value="<?= $exp['ex_id']; ?>">
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
        <form method="post" class="add-form">
            <h4>Add New Experience</h4>
            <input type="hidden" name="action" value="add_experience">
            <div class="form-row">
                <div class="form-group"><label>Job Title</label><input type="text" name="job_title" required></div>
                <div class="form-group"><label>Company</label><input type="text" name="company_name" required></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Start Date</label><input type="date" name="start_date" required></div>
                <div class="form-group"><label>End Date</label><input type="date" name="end_date"></div>
            </div>
            <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
            <button type="submit" class="btn-add">Add Experience</button>
        </form>
    </div>

    <!-- Skills -->
    <div class="profile-section" data-aos="fade-up">
        <h3>🛠 My Skills</h3>
        <ul class="current-items-list">
            <?php foreach ($skills as $skill): ?>
                <li class="current-item">
                    <span><?= htmlspecialchars($skill['sk_name']); ?> (<?= htmlspecialchars($skill['sk_level']); ?>)</span>
                    <form method="post" style="margin:0;">
                        <input type="hidden" name="action" value="delete_skill">
                        <input type="hidden" name="skill_id" value="<?= $skill['sk_id']; ?>">
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
        <form method="post" class="add-form">
            <h4>Add New Skill</h4>
            <input type="hidden" name="action" value="add_skill">
            <div class="form-row">
                <div class="form-group"><label>Skill</label><input type="text" name="skill_name" required></div>
                <div class="form-group"><label>Level</label>
                    <select name="skill_level" required>
                        <option value="">-- Select --</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn-add">Add Skill</button>
        </form>
    </div>

    <!-- Interests -->
    <div class="profile-section" data-aos="fade-up">
        <h3>💡 My Interests</h3>
        <ul class="current-items-list">
            <?php foreach ($interests as $interest): ?>
                <li class="current-item">
                    <span><?= htmlspecialchars($interest['in_name']); ?></span>
                    <form method="post" style="margin:0;">
                        <input type="hidden" name="action" value="delete_interest">
                        <input type="hidden" name="interest_id" value="<?= $interest['in_id']; ?>">
                        <button type="submit" class="delete-btn">Delete</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
        <form method="post" class="add-form">
            <h4>Add New Interest</h4>
            <input type="hidden" name="action" value="add_interest">
            <div class="form-group"><label>Interest</label><input type="text" name="interest_name" required></div>
            <button type="submit" class="btn-add">Add Interest</button>
        </form>
    </div>
</div>

<script>AOS.init({ duration: 1200, once: true });</script>

<?php require_once '../includes/footer.php'; ?>
