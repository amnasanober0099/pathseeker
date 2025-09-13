<?php
ob_start(); // start output buffering
session_start();

$page_title = "Approve Success Stories";
require_once 'includes/header.php';
require_once '../config/db.php';

// --- HANDLE STATUS CHANGE REQUEST ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $story_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    // Define allowed statuses to prevent invalid inputs
    $allowed_statuses = ['approved', 'rejected', 'pending'];
    
    if (in_array($action, $allowed_statuses)) {
        $sql = "UPDATE tbl_success_stories SET ss_status = ? WHERE ss_id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("si", $action, $story_id);
            if ($stmt->execute()) {
                header("Location: approve_stories.php?status=updated");
                exit();
            } else {
                echo "Error updating record.";
            }
            $stmt->close();
        }
    }
}

// --- FETCH ALL STORIES ---
$stories = [];
// Join with tbl_users to get the submitter's name
$sql = "SELECT ss.ss_id, ss.ss_title, ss.ss_content, ss.ss_status, u.us_name 
        FROM tbl_success_stories ss
        JOIN tbl_users u ON ss.ss_us_id = u.us_id
        ORDER BY ss.ss_status ASC, ss.ss_id DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $stories[] = $row;
    }
}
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
            margin-bottom: 30px;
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
        
        /* Status message */
        .status-message {
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 6px;
            font-weight: 500;
            animation: fadeIn 0.5s ease;
        }
        
        .status-updated {
            background: #E8F5E9;
            color: #2E7D32;
            border-left: 4px solid #4CAF50;
        }
        
        /* Button styles */
        .btn {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            font-size: 0.9rem;
            margin: 3px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .btn i {
            margin-right: 6px;
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success), var(--info));
            color: white;
        }
        
        .btn-success:hover {
            background: linear-gradient(135deg, var(--info), var(--success));
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger), var(--warning));
            color: white;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, var(--warning), var(--danger));
            color: white;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ff9a3d, #ff6b6b);
            color: white;
        }
        
        .btn-warning:hover {
            background: linear-gradient(135deg, #ff6b6b, #ff9a3d);
            color: white;
        }
        
        /* Table styles */
        .stories-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease;
        }
        
        .stories-table th {
            background: linear-gradient(90deg, #a634dbff, #480381ff);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .stories-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-grey);
            transition: background 0.2s ease;
        }
        
        .stories-table tr:last-child td {
            border-bottom: none;
        }
        
        .stories-table tr:hover td {
            background: rgba(67, 97, 238, 0.05);
        }
        
        /* Status badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .status-pending {
            background: rgba(255, 154, 61, 0.15);
            color: #ff9a3d;
        }
        
        .status-approved {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
        }
        
        .status-rejected {
            background: rgba(230, 57, 70, 0.15);
            color: var(--danger);
        }
        
        /* Story title styling */
        .story-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 5px;
        }
        
        .story-content {
            color: var(--grey);
            font-size: 0.9rem;
            margin-top: 8px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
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
            .stories-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                display: flex;
                flex-direction: column;
            }
            
            .btn {
                display: flex;
                justify-content: center;
                margin: 5px 0;
            }
        }
        
        /* Modal for story content */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }
        
        .modal-content {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 600px;
            max-height: 80%;
            overflow: auto;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .close-modal {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--grey);
        }
        
        .view-content-btn {
            background: var(--light);
            color: var(--dark);
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            margin-top: 8px;
            display: inline-block;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="page-header">Approve Success Stories</h1>
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'updated'): ?>
            <div class="status-message status-updated">
                <i class="fas fa-check-circle"></i> Story status has been successfully updated.
            </div>
        <?php endif; ?>

        <?php if (!empty($stories)): ?>
            <table class="stories-table">
                <thead>
                    <tr>
                        <th width="35%">Story</th>
                        <th width="15%">Submitted By</th>
                        <th width="15%">Status</th>
                        <th width="35%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stories as $story): ?>
                    <tr>
                        <td>
                            <div class="story-title"><?php echo htmlspecialchars($story['ss_title']); ?></div>
                            <div class="story-content"><?php echo htmlspecialchars($story['ss_content']); ?></div>
                            <span class="view-content-btn" onclick="viewStoryContent(<?php echo $story['ss_id']; ?>, '<?php echo htmlspecialchars($story['ss_title']); ?>', `<?php echo htmlspecialchars($story['ss_content']); ?>`)">
                                <i class="fas fa-eye"></i> View Full Content
                            </span>
                        </td>
                        <td><?php echo htmlspecialchars($story['us_name']); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo htmlspecialchars($story['ss_status']); ?>">
                                <i class="fas fa-circle"></i> <?php echo ucfirst(htmlspecialchars($story['ss_status'])); ?>
                            </span>
                        </td>
                        <td class="action-buttons">
                            <?php if ($story['ss_status'] != 'approved'): ?>
                                <a href="?action=approved&id=<?php echo $story['ss_id']; ?>" class="btn btn-success" onclick="return confirm('Approve this success story?');">
                                    <i class="fas fa-check"></i> Approve
                                </a>
                            <?php endif; ?>
                            <?php if ($story['ss_status'] != 'rejected'): ?>
                                <a href="?action=rejected&id=<?php echo $story['ss_id']; ?>" class="btn btn-danger" onclick="return confirm('Reject this success story?');">
                                    <i class="fas fa-times"></i> Reject
                                </a>
                            <?php endif; ?>
                            <?php if ($story['ss_status'] != 'pending'): ?>
                                <a href="?action=pending&id=<?php echo $story['ss_id']; ?>" class="btn btn-warning" onclick="return confirm('Set this story back to pending status?');">
                                    <i class="fas fa-clock"></i> Set to Pending
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <p>No success stories have been submitted yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal for viewing full story content -->
    <div class="modal" id="storyModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <h3 id="modalTitle"></h3>
            <div id="modalContent" style="margin-top: 20px; line-height: 1.6;"></div>
        </div>
    </div>

    <script>
        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in animation to table rows
            const rows = document.querySelectorAll('.stories-table tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });
            
            // Auto-hide status message after 5 seconds
            const statusMessage = document.querySelector('.status-message');
            if (statusMessage) {
                setTimeout(() => {
                    statusMessage.style.opacity = '0';
                    statusMessage.style.transition = 'opacity 0.5s ease';
                    setTimeout(() => {
                        statusMessage.style.display = 'none';
                    }, 500);
                }, 5000);
            }
        });
        
        // Modal functions
        function viewStoryContent(id, title, content) {
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('modalContent').textContent = content;
            document.getElementById('storyModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('storyModal').style.display = 'none';
        }
        
        // Close modal when clicking outside content
        window.onclick = function(event) {
            const modal = document.getElementById('storyModal');
            if (event.target === modal) {
                closeModal();
            }
        };
    </script>
</body>
</html>

<?php
$conn->close();
require_once 'includes/footer.php';
?>