<?php
ob_start(); // start output buffering
session_start();
$page_title = "Dashboard";
// The header file includes the security check.
require_once 'includes/header.php';
require_once '../config/db.php';

// --- FETCH STATISTICS ---
// 1. Total Users
$total_users = $conn->query("SELECT COUNT(*) FROM tbl_users")->fetch_row()[0];

// 2. Total Careers
$total_careers = $conn->query("SELECT COUNT(*) FROM tbl_careers")->fetch_row()[0];

// 3. Pending Success Stories
$pending_stories = $conn->query("SELECT COUNT(*) FROM tbl_success_stories WHERE ss_status = 'pending'")->fetch_row()[0];

// 4. New Feedback
$new_feedback = $conn->query("SELECT COUNT(*) FROM tbl_feedback WHERE fe_status = 'new'")->fetch_row()[0];

$conn->close();
ob_end_flush(); 
?>

<style>
    /* Base styles */
    body {
        background-color: #f5f7fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    h1 {
        color: #2c3e50;
        margin-bottom: 25px;
        font-weight: 600;
    }
    
    /* Stats grid layout */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }
    
    /* Stat card styling */
    .stat-card {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        text-align: center;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        opacity: 0;
        transform: translateY(20px);
    }
    
    .stat-card:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: #3498db;
    }
    
    .stat-card:nth-child(2):before { background: #2ecc71; }
    .stat-card:nth-child(3):before { background: #e74c3c; }
    .stat-card:nth-child(4):before { background: #f39c12; }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    
    .stat-card .number {
        font-size: 2.8rem;
        font-weight: 700;
        color: #2c3e50;
        margin: 15px 0;
        display: block;
        transition: all 0.3s ease;
    }
    
    .stat-card:hover .number {
        transform: scale(1.05);
    }
    
    .stat-card .label {
        font-size: 1rem;
        color: #7f8c8d;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 500;
    }
    
    .stat-card .icon {
        font-size: 2.2rem;
        margin-bottom: 10px;
        opacity: 0.8;
    }
    
    /* Quick actions section */
    .quick-actions {
        background: #fff;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-top: 30px;
    }
    
    .quick-actions h2 {
        color: #2c3e50;
        margin-bottom: 20px;
        font-weight: 600;
        font-size: 1.5rem;
    }
    
    .action-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .action-btn {
        display: flex;
        align-items: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        text-decoration: none;
        color: #2c3e50;
        transition: all 0.3s ease;
        border-left: 4px solid #3498db;
    }
    
    .action-btn:hover {
        background: #e8f4fc;
        transform: translateX(5px);
    }
    
    .action-btn i {
        margin-right: 10px;
        font-size: 1.2rem;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .stat-card {
            padding: 20px 15px;
        }
        
        .stat-card .number {
            font-size: 2.2rem;
        }
    }
    
    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .action-grid {
            grid-template-columns: 1fr;
        }
    }
    
    /* Animation keyframes */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<h1>Admin Dashboard</h1>

<div class="stats-grid">
    <div class="stat-card">
        <div class="icon">👥</div>
        <span class="number"><?php echo $total_users; ?></span>
        <div class="label">Total Users</div>
    </div>
    <div class="stat-card">
        <div class="icon">💼</div>
        <span class="number"><?php echo $total_careers; ?></span>
        <div class="label">Total Careers</div>
    </div>
    <div class="stat-card">
        <div class="icon">📝</div>
        <span class="number"><?php echo $pending_stories; ?></span>
        <div class="label">Pending Stories</div>
    </div>
    <div class="stat-card">
        <div class="icon">💬</div>
        <span class="number"><?php echo $new_feedback; ?></span>
        <div class="label">New Feedback</div>
    </div>
</div>

<div class="quick-actions">
    <h2>Quick Actions</h2>
    <div class="action-grid">
        <a href="manage_users.php" class="action-btn">
            <i>👥</i> Manage Users
        </a>
        <a href="manage_careers.php" class="action-btn">
            <i>💼</i> Manage Careers
        </a>
        <a href="success_stories.php" class="action-btn">
            <i>📝</i> Review Stories
        </a>
        <a href="feedback.php" class="action-btn">
            <i>💬</i> View Feedback
        </a>
    </div>
</div>

<script>
    // Animate stat cards on page load
    document.addEventListener('DOMContentLoaded', function() {
        const statCards = document.querySelectorAll('.stat-card');
        
        statCards.forEach((card, index) => {
            // Apply animation with delay based on index
            setTimeout(() => {
                card.style.animation = `fadeInUp 0.5s ease forwards`;
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 150 * index);
        });
        
        // Add counting animation to numbers
        const statNumbers = document.querySelectorAll('.stat-card .number');
        statNumbers.forEach(numberEl => {
            const finalValue = parseInt(numberEl.textContent);
            let startValue = 0;
            const duration = 1500;
            const startTime = performance.now();
            
            function updateNumber(currentTime) {
                const elapsedTime = currentTime - startTime;
                if (elapsedTime < duration) {
                    const progress = elapsedTime / duration;
                    const currentValue = Math.floor(progress * finalValue);
                    numberEl.textContent = currentValue;
                    requestAnimationFrame(updateNumber);
                } else {
                    numberEl.textContent = finalValue;
                }
            }
            
            requestAnimationFrame(updateNumber);
        });
    });
</script>

<?php
require_once 'includes/footer.php';
?>

