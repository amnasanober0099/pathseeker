<?php
ob_start(); // start output buffering
session_start();
$page_title = "View Feedback";
require_once 'includes/header.php';
require_once '../config/db.php';

// --- HANDLE STATUS CHANGE REQUEST ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $feedback_id = intval($_GET['id']);
    $action = $_GET['action'];
    $admin_id = $_SESSION['admin_id'];

    $allowed_statuses = ['resolved', 'in-progress', 'new'];
    
    if (in_array($action, $allowed_statuses)) {
        // We also update the admin ID to track who handled the feedback
        $sql = "UPDATE tbl_feedback SET fe_status = ?, fe_ad_id = ? WHERE fe_id = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sii", $action, $admin_id, $feedback_id);
            if ($stmt->execute()) {
                header("Location: view_feedback.php?status=updated");
                exit();
            }
            $stmt->close();
        }
    }
}

// --- FETCH ALL FEEDBACK ---
$feedback_items = [];
// A LEFT JOIN is used so we still get feedback from guests (where us_id is NULL)
$sql = "SELECT f.fe_id, f.fe_type, f.fe_message, f.fe_status, f.fe_submitted_at, u.us_name 
        FROM tbl_feedback f
        LEFT JOIN tbl_users u ON f.fe_us_id = u.us_id
        ORDER BY f.fe_status ASC, f.fe_submitted_at DESC";

$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $feedback_items[] = $row;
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
         background: linear-gradient(90deg, #330647ff, #a634dbff);
            color: white;
        }
        
        .btn-success:hover {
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
        .feedback-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease;
        }
        
        .feedback-table th {
          background: linear-gradient(90deg, #330647ff, #a634dbff);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .feedback-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-grey);
            transition: background 0.2s ease;
        }
        
        .feedback-table tr:last-child td {
            border-bottom: none;
        }
        
        .feedback-table tr:hover td {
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
        
        .status-new {
            background: rgba(230, 57, 70, 0.15);
            color: var(--danger);
        }
        
        .status-in-progress {
            background: rgba(255, 154, 61, 0.15);
            color: #ff9a3d;
        }
        
        .status-resolved {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
        }
        
        /* Feedback message styling */
        .feedback-message {
            color: var(--dark);
            margin-bottom: 5px;
            line-height: 1.4;
        }
        
        /* Type badges */
        .type-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }
        
        .type-bug {
            background: rgba(230, 57, 70, 0.15);
            color: var(--danger);
        }
        
        .type-suggestion {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
        }
        
        .type-compliment {
            background: rgba(255, 193, 7, 0.15);
            color: #ffc107;
        }
        
        /* User styling */
        .user-name {
            font-weight: 600;
            color: var(--dark);
        }
        
        .guest-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 0.7rem;
            background: var(--light);
            color: var(--grey);
            margin-top: 5px;
        }
        
        /* Date styling */
        .feedback-date {
            color: var(--grey);
            font-size: 0.9rem;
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
            .feedback-table {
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
        
        /* Modal for detailed view */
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
        
        .view-details-btn {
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
        <h1 class="page-header">User Feedback Management</h1>
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'updated'): ?>
            <div class="status-message status-updated">
                <i class="fas fa-check-circle"></i> Feedback status has been successfully updated.
            </div>
        <?php endif; ?>

        <?php if (!empty($feedback_items)): ?>
            <table class="feedback-table">
                <thead>
                    <tr>
                        <th width="15%">Submitted By</th>
                        <th width="10%">Type</th>
                        <th width="35%">Message</th>
                        <th width="10%">Status</th>
                        <th width="15%">Date</th>
                        <th width="15%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($feedback_items as $item): ?>
                    <tr>
                        <td>
                            <div class="user-name"><?php echo htmlspecialchars($item['us_name'] ?? 'Guest User'); ?></div>
                            <?php if (!isset($item['us_name'])): ?>
                                <span class="guest-badge">Guest</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                            $type_class = 'type-suggestion';
                            if ($item['fe_type'] == 'bug') $type_class = 'type-bug';
                            if ($item['fe_type'] == 'compliment') $type_class = 'type-compliment';
                            ?>
                            <span class="type-badge <?php echo $type_class; ?>">
                                <?php echo htmlspecialchars($item['fe_type']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="feedback-message"><?php echo htmlspecialchars($item['fe_message']); ?></div>
                            <span class="view-details-btn" onclick="viewFeedbackDetails(<?php echo $item['fe_id']; ?>, '<?php echo htmlspecialchars($item['us_name'] ?? 'Guest'); ?>', '<?php echo htmlspecialchars($item['fe_type']); ?>', '<?php echo htmlspecialchars($item['fe_status']); ?>', `<?php echo htmlspecialchars($item['fe_message']); ?>`, '<?php echo date("d-M-Y, g:i A", strtotime($item['fe_submitted_at'])); ?>')">
                                <i class="fas fa-eye"></i> View Details
                            </span>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo str_replace(' ', '-', $item['fe_status']); ?>">
                                <i class="fas fa-circle"></i> <?php echo ucfirst(htmlspecialchars($item['fe_status'])); ?>
                            </span>
                        </td>
                        <td class="feedback-date"><?php echo date("d-M-Y", strtotime($item['fe_submitted_at'])); ?></td>
                        <td class="action-buttons">
                            <?php if ($item['fe_status'] != 'resolved'): ?>
                                <a href="?action=resolved&id=<?php echo $item['fe_id']; ?>" class="btn btn-success" onclick="return confirm('Mark this feedback as resolved?');">
                                    <i class="fas fa-check"></i> Resolved
                                </a>
                            <?php endif; ?>
                            <?php if ($item['fe_status'] != 'in-progress'): ?>
                                <a href="?action=in-progress&id=<?php echo $item['fe_id']; ?>" class="btn btn-info" onclick="return confirm('Mark this feedback as in progress?');">
                                    <i class="fas fa-spinner"></i> In Progress
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-comments"></i>
                <p>No feedback has been submitted yet.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal for viewing feedback details -->
    <div class="modal" id="feedbackModal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <h3>Feedback Details</h3>
            <div style="margin-top: 20px;">
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
                    <div>
                        <strong>Submitted By:</strong> <span id="modalUser"></span>
                    </div>
                    <div>
                        <strong>Type:</strong> <span id="modalType" class="type-badge"></span>
                    </div>
                    <div>
                        <strong>Status:</strong> <span id="modalStatus" class="status-badge"></span>
                    </div>
                </div>
                <div style="margin-bottom: 15px;">
                    <strong>Date:</strong> <span id="modalDate"></span>
                </div>
                <div>
                    <strong>Message:</strong>
                    <div id="modalMessage" style="margin-top: 10px; padding: 15px; background: var(--light); border-radius: 6px; line-height: 1.6;"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in animation to table rows
            const rows = document.querySelectorAll('.feedback-table tr');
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
        function viewFeedbackDetails(id, user, type, status, message, date) {
            document.getElementById('modalUser').textContent = user;
            
            const modalType = document.getElementById('modalType');
            modalType.textContent = type;
            modalType.className = 'type-badge type-' + type;
            
            const modalStatus = document.getElementById('modalStatus');
            modalStatus.textContent = status;
            modalStatus.className = 'status-badge status-' + status.replace(' ', '-');
            
            document.getElementById('modalMessage').textContent = message;
            document.getElementById('modalDate').textContent = date;
            
            document.getElementById('feedbackModal').style.display = 'flex';
        }
        