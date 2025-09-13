<?php
ob_start(); // start output buffering
session_start();
$page_title = "Manage Quizzes";
require_once 'includes/header.php';
require_once '../config/db.php';

// This page is simplified to only manage the quiz titles.
// A full implementation would link to separate pages for managing questions and answers per quiz.

// Fetch all quizzes for display
$quizzes = $conn->query("SELECT * FROM tbl_quizzes ORDER BY qu_title ASC")->fetch_all(MYSQLI_ASSOC);
ob_end_flush(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Modern color scheme */
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --info: #4895ef;
            --warning: #f72585;
            --danger: #e63946;
            --light: #f8f9fa;
            --dark: #212529;
            --grey: #6c757d;
            --light-grey: #e9ecef;
        }
        
        body {
            background-color: #f5f7fb;
            color: #333;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .page-header {
            color: var(--dark);
            padding-bottom: 15px;
            margin-bottom: 20px;
            border-bottom: 2px solid var(--primary);
            position: relative;
            font-weight: 700;
        }
        
        .page-header:after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: var(--secondary);
        }
        
        .page-description {
            color: var(--grey);
            margin-bottom: 30px;
            padding: 15px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--info);
        }
        
        /* Button styles */
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .btn i {
            margin-right: 8px;
        }
        
        .btn-primary {
           background: linear-gradient(90deg, #330647ff, #a634dbff);
            color: white;
        }
        
        .btn-primary:hover {
           background: linear-gradient(90deg, #a634dbff, #480381ff);
            color: white;
        }
        
        .btn-info {
           background: linear-gradient(90deg, #a634dbff, #480381ff);
            color: white;
        }
        
        .btn-info:hover {
           background: linear-gradient(90deg, #330647ff, #a634dbff);
            color: white;
        }
        
        /* Table styles */
        .quizzes-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease;
        }
        
        .quizzes-table th {
           background: linear-gradient(90deg, #a634dbff, #480381ff);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .quizzes-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-grey);
            transition: background 0.2s ease;
        }
        
        .quizzes-table tr:last-child td {
            border-bottom: none;
        }
        
        .quizzes-table tr:hover td {
            background: rgba(67, 97, 238, 0.05);
        }
        
        .quiz-title {
            font-weight: 600;
            color: var(--dark);
        }
        
        .quiz-description {
            color: var(--grey);
            font-size: 0.9rem;
            margin-top: 5px;
            line-height: 1.4;
        }
        
        /* Animation keyframes */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease;
        }
        
        .empty-state i {
            font-size: 4rem;
            color: var(--light-grey);
            margin-bottom: 20px;
            display: block;
        }
        
        .empty-state p {
            color: var(--grey);
            font-size: 1.2rem;
            margin-bottom: 25px;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .quizzes-table {
                display: block;
                overflow-x: auto;
            }
            
            .quizzes-table td:nth-child(2) {
                min-width: 200px;
            }
            
            .btn {
                display: flex;
                justify-content: center;
                margin-right: 0;
                margin-bottom: 5px;
            }
        }
        
        /* Stats badges */
        .stats-badge {
            display: inline-flex;
            align-items: center;
            background: var(--light);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            color: var(--grey);
            margin-top: 8px;
        }
        
        .stats-badge i {
            margin-right: 5px;
            font-size: 0.7rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="page-header">Manage Quizzes</h1>
        
        <div class="page-description">
            <p><i class="fas fa-info-circle"></i> This section lists the main quizzes. Click "Manage Questions" to add, edit, or remove questions and answers for each quiz.</p>
        </div>

        <?php if (count($quizzes) > 0): ?>
            <table class="quizzes-table">
                <thead>
                    <tr>
                        <th width="25%">Title</th>
                        <th width="45%">Description</th>
                        <th width="30%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($quizzes as $quiz): ?>
                    <tr>
                        <td>
                            <div class="quiz-title"><?php echo htmlspecialchars($quiz['qu_title']); ?></div>
                            <div class="stats-badge">
                                <i class="fas fa-poll"></i> ID: <?php echo $quiz['qu_id']; ?>
                            </div>
                        </td>
                        <td>
                            <div class="quiz-description"><?php echo htmlspecialchars($quiz['qu_description']); ?></div>
                        </td>
                        <td>
                            <a href="manage_questions.php?quiz_id=<?php echo $quiz['qu_id']; ?>" class="btn btn-info">
                                <i class="fas fa-tasks"></i> Manage Questions
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <p>No quizzes found. Quizzes will appear here once created.</p>
                <div class="page-description">
                    <p><i class="fas fa-lightbulb"></i> To create a new quiz, you may need to use a separate quiz creation interface or import function.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in animation to table rows
            const rows = document.querySelectorAll('.quizzes-table tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });
            
            // Add hover effects to buttons
            const buttons = document.querySelectorAll('.btn');
            buttons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                    this.style.boxShadow = '0 6px 12px rgba(0, 0, 0, 0.15)';
                });
                
                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
                });
            });
        });
    </script>
</body>
</html>

<?php require_once 'includes/footer.php'; ?>