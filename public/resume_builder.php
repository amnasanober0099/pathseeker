<?php
// Set the page title
$page_title = "Resume Builder - PathSeeker";

require_once '../includes/header.php';

// --- AUTHENTICATION CHECK ---
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<style>
.resume-container {
    max-width: 1100px;
    margin: 50px auto;
    padding: 0 20px;
}
.page-header {
    text-align: center;
    margin-bottom: 50px;
}
.page-header h1 {
    font-size: 2.5rem;
    font-weight: bold;
    color: #333;
}
.page-header p {
    color: #666;
    font-size: 1rem;
    margin-top: 10px;
}
.template-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}
.template-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    padding: 25px;
    text-align: center;
    transition: all 0.3s ease;
}
.template-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}
.template-preview {
    height: 220px;
    border-radius: 8px;
    background: linear-gradient(135deg,#f5f5f5,#e0e0e0);
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #888;
    font-style: italic;
    font-size: 0.95rem;
}
.template-card h3 {
    font-size: 1.3rem;
    font-weight: bold;
    margin-bottom: 10px;
    color: #222;
}
.template-card p {
    font-size: 0.95rem;
    color: #555;
    margin-bottom: 20px;
}
/* Yellow → Purple button */
.template-card .btn {
    background: linear-gradient(90deg,#ffc107,#ffeb3b); /* yellow */
    color: #222;
    border: none;
    padding: 10px 25px;
    border-radius: 25px;
    font-weight: bold;
    transition: all 0.3s ease;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}
.template-card .btn:hover {
    background: linear-gradient(90deg,#6a1b9a,#8e24aa); /* purple hover */
    color: #fff;
    transform: scale(1.05);
    box-shadow: 0 6px 15px rgba(106,27,154,0.4);
}
</style>

<div class="resume-container">
    <div class="page-header animate__animated animate__fadeInDown">
        <h1>📄 Resume Builder</h1>
        <p>Choose a template to generate your professional resume using your profile data.</p>
    </div>

    <form action="generate_resume.php" method="post" target="_blank">
        <div class="template-grid">
            
            <div class="template-card" data-aos="fade-up">
                <div class="template-preview">Preview: Modern</div>
                <h3>Modern</h3>
                <p>A clean, single-column layout perfect for tech and corporate roles.</p>
                <button type="submit" name="template" value="modern" class="btn">Select Modern</button>
            </div>

            <div class="template-card" data-aos="fade-up" data-aos-delay="100">
                <div class="template-preview">Preview: Classic</div>
                <h3>Classic</h3>
                <p>A timeless, professional design suitable for traditional industries.</p>
                <button type="submit" name="template" value="classic" class="btn">Select Classic</button>
            </div>

            <div class="template-card" data-aos="fade-up" data-aos-delay="200">
                <div class="template-preview">Preview: Creative</div>
                <h3>Creative</h3>
                <p>A stylish design with a sidebar, great for creative fields.</p>
                <button type="submit" name="template" value="creative" class="btn">Select Creative</button>
            </div>

        </div>
    </form>
</div>

<script>
AOS.init({ duration: 1200, once: true });
</script>

<?php require_once '../includes/footer.php'; ?>
