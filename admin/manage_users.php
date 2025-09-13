<?php
ob_start(); // start output buffering
session_start();
$page_title = "Manage Users";
require_once 'includes/header.php';
require_once '../config/db.php';

// --- HANDLE DELETE REQUEST ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $user_id_to_delete = $_GET['id'];

    // For security, you might want to prevent deleting the very first user or the logged-in admin's user account.
    // We will keep it simple here, but that's a good feature for a real-world app.

    $sql = "DELETE FROM tbl_users WHERE us_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $user_id_to_delete);
        if ($stmt->execute()) {
            // Redirect to the same page to see the updated list
            header("Location: manage_users.php?status=deleted");
            exit();
        } else {
            echo "Error deleting record.";
        }
        $stmt->close();
    }
}

// --- FETCH ALL USERS ---
$users = [];
$sql = "SELECT us_id, us_name, us_email, us_role, us_created_at FROM tbl_users ORDER BY us_created_at DESC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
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
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }
        
        .btn i {
            margin-right: 6px;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger), var(--warning));
            color: white;
        }
        
        .btn-danger:hover {
            background: linear-gradient(135deg, var(--warning), var(--danger));
            color: white;
        }
        
        /* Table styles */
        .users-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease;
        }
        
        .users-table th {
           background: linear-gradient(90deg, #330647ff, #a634dbff);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .users-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-grey);
            transition: background 0.2s ease;
        }
        
        .users-table tr:last-child td {
            border-bottom: none;
        }
        
        .users-table tr:hover td {
            background: rgba(67, 97, 238, 0.05);
        }
        
        /* Role badges */
        .role-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .role-admin {
            background: rgba(230, 57, 70, 0.15);
            color: var(--danger);
        }
        
        .role-user {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
        }
        
        .role-editor {
            background: rgba(247, 37, 133, 0.15);
            color: var(--warning);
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
            .users-table {
                display: block;
                overflow-x: auto;
            }
            
            .users-table td:nth-child(1),
            .users-table th:nth-child(1) {
                display: none;
            }
            
            .btn {
                display: flex;
                justify-content: center;
                margin-right: 0;
                margin-bottom: 5px;
            }
        }
        
        /* Status message */
        .status-message {
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 6px;
            font-weight: 500;
            animation: fadeIn 0.5s ease;
        }
        
        .status-deleted {
            background: #FFEBEE;
            color: #C62828;
            border-left: 4px solid #F44336;
        }
        
        /* User email styling */
        .user-email {
            color: var(--info);
            word-break: break-all;
        }
        
        /* Date styling */
        .user-date {
            color: var(--grey);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="page-header">Manage Users</h1>
        
        <?php if (isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
            <div class="status-message status-deleted">
                <i class="fas fa-check-circle"></i> User has been successfully deleted.
            </div>
        <?php endif; ?>

        <?php if (!empty($users)): ?>
            <table class="users-table">
                <thead>
                    <tr>
                        <th width="5%">ID</th>
                        <th width="20%">Name</th>
                        <th width="25%">Email</th>
                        <th width="15%">Role</th>
                        <th width="20%">Registered On</th>
                        <th width="15%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['us_id']; ?></td>
                        <td><?php echo htmlspecialchars($user['us_name']); ?></td>
                        <td class="user-email"><?php echo htmlspecialchars($user['us_email']); ?></td>
                        <td>
                            <?php 
                            $role_class = 'role-user';
                            if ($user['us_role'] == 'admin') $role_class = 'role-admin';
                            if ($user['us_role'] == 'editor') $role_class = 'role-editor';
                            ?>
                            <span class="role-badge <?php echo $role_class; ?>">
                                <?php echo htmlspecialchars(ucfirst($user['us_role'])); ?>
                            </span>
                        </td>
                        <td class="user-date"><?php echo date("d-M-Y, g:i A", strtotime($user['us_created_at'])); ?></td>
                        <td>
                            <a href="?action=delete&id=<?php echo $user['us_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <p>No users found in the system.</p>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in animation to table rows
            const rows = document.querySelectorAll('.users-table tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });
            
            // Enhanced confirmation for delete actions
            const deleteButtons = document.querySelectorAll('.btn-danger');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this user? This action is permanent and cannot be undone.')) {
                        e.preventDefault();
                    }
                });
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
    </script>
</body>
</html>

<?php
$conn->close();
require_once 'includes/footer.php';
?>