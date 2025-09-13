<?php
ob_start(); // start output buffering
session_start();
$page_title = "Manage Multimedia";
require_once 'includes/header.php';
require_once '../config/db.php';

// Handle POST requests (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $type = trim($_POST['type']);
    $url = trim($_POST['url']);
    $tags = trim($_POST['tags']);
    $admin_id = $_SESSION['admin_id'];
    $media_id = $_POST['media_id'] ?? null;

    if ($media_id) {
        $sql = "UPDATE tbl_multimedia SET mu_title = ?, mu_type = ?, mu_url = ?, mu_tags = ? WHERE mu_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $title, $type, $url, $tags, $media_id);
    } else {
        $sql = "INSERT INTO tbl_multimedia (mu_title, mu_type, mu_url, mu_tags, mu_ad_id) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $title, $type, $url, $tags, $admin_id);
    }
    
    $stmt->execute();
    header("Location: manage_multimedia.php");
    exit();
}

// Handle DELETE request
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $media_id = $_GET['id'];
    $sql = "DELETE FROM tbl_multimedia WHERE mu_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $media_id);
    $stmt->execute();
    header("Location: manage_multimedia.php");
    exit();
}

// Fetch all multimedia for display
$multimedia = $conn->query("SELECT * FROM tbl_multimedia ORDER BY mu_title ASC")->fetch_all(MYSQLI_ASSOC);

// Prepare for Add/Edit form
$action = $_GET['action'] ?? 'list';
$current_media = null;
if (($action == 'edit') && isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM tbl_multimedia WHERE mu_id = ?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $current_media = $stmt->get_result()->fetch_assoc();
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
              background: linear-gradient(90deg, #a634dbff, #480381ff);
            color: white;
        }
        
        .btn-primary:hover {
           background: linear-gradient(90deg, #330647ff, #a634dbff);
            color: white;
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success), var(--info));
            color: white;
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ff9a3d, #ff6b6b);
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger), var(--warning));
            color: white;
        }
        
        .btn-info {
            background: linear-gradient(135deg, var(--info), var(--primary));
            color: white;
        }
        
        .add-new-btn {
            margin-bottom: 25px;
        }
        
        /* Table styles */
        .multimedia-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            animation: fadeIn 0.5s ease;
        }
        
        .multimedia-table th {
              background: linear-gradient(90deg, #a634dbff, #480381ff);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        .multimedia-table td {
            padding: 15px;
            border-bottom: 1px solid var(--light-grey);
            transition: background 0.2s ease;
        }
        
        .multimedia-table tr:last-child td {
            border-bottom: none;
        }
        
        .multimedia-table tr:hover td {
            background: rgba(67, 97, 238, 0.05);
        }
        
        /* Form styles */
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            animation: slideIn 0.4s ease;
        }
        
        .form-container h2 {
            color: var(--dark);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--light-grey);
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-grey);
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #fff;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        /* Type badges */
        .type-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .type-video {
            background: rgba(67, 97, 238, 0.15);
            color: var(--primary);
        }
        
        .type-podcast {
            background: rgba(76, 201, 240, 0.15);
            color: var(--success);
        }
        
        .type-animation {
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
            .multimedia-table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                display: flex;
                flex-direction: column;
                gap: 8px;
            }
            
            .btn {
                display: flex;
                justify-content: center;
                margin-right: 0;
                margin-bottom: 5px;
            }
            
            .form-container {
                padding: 20px;
            }
            
            .btn-group {
                flex-direction: column;
            }
        }
        
        /* Confirmation dialog enhancement */
        .confirmation-dialog {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            text-align: center;
        }
        
        /* Preview link styling */
        .preview-link {
            color: var(--info);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }
        
        .preview-link:hover {
            color: var(--primary);
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="page-header">Manage Multimedia</h1>

        <?php if ($action == 'list'): ?>
            <a href="?action=add" class="btn btn-primary add-new-btn">
                <i class="fas fa-plus"></i> Add New Multimedia
            </a>
            
            <?php if (count($multimedia) > 0): ?>
                <table class="multimedia-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Type</th>
                            <th>URL</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($multimedia as $media): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($media['mu_title']); ?></td>
                            <td>
                                <?php 
                                $type_class = '';
                                if ($media['mu_type'] == 'video') $type_class = 'type-video';
                                if ($media['mu_type'] == 'podcast') $type_class = 'type-podcast';
                                if ($media['mu_type'] == 'animation') $type_class = 'type-animation';
                                ?>
                                <span class="type-badge <?php echo $type_class; ?>">
                                    <?php echo htmlspecialchars(ucfirst($media['mu_type'])); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo htmlspecialchars($media['mu_url']); ?>" target="_blank" class="preview-link">
                                    <i class="fas fa-external-link-alt"></i> Preview
                                </a>
                            </td>
                            <td class="action-buttons">
                                <a href="?action=edit&id=<?php echo $media['mu_id']; ?>" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?action=delete&id=<?php echo $media['mu_id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item?');">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-film"></i>
                    <p>No multimedia found. Add your first multimedia to get started.</p>
                    <a href="?action=add" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Multimedia
                    </a>
                </div>
            <?php endif; ?>

        <?php elseif ($action == 'add' || $action == 'edit'): ?>
            <div class="form-container">
                <h2><?php echo ($action == 'edit') ? 'Edit Multimedia' : 'Add New Multimedia'; ?></h2>
                <form action="manage_multimedia.php" method="post">
                    <?php if ($action == 'edit'): ?>
                        <input type="hidden" name="media_id" value="<?php echo $current_media['mu_id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($current_media['mu_title'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="type">Type</label>
                        <select id="type" name="type" class="form-control" required>
                            <option value="video" <?php echo (($current_media['mu_type'] ?? '') == 'video') ? 'selected' : ''; ?>>Video</option>
                            <option value="podcast" <?php echo (($current_media['mu_type'] ?? '') == 'podcast') ? 'selected' : ''; ?>>Podcast</option>
                            <option value="animation" <?php echo (($current_media['mu_type'] ?? '') == 'animation') ? 'selected' : ''; ?>>Animation</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="url">URL</label>
                        <input type="text" id="url" name="url" class="form-control" value="<?php echo htmlspecialchars($current_media['mu_url'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="tags">Tags (comma-separated)</label>
                        <input type="text" id="tags" name="tags" class="form-control" value="<?php echo htmlspecialchars($current_media['mu_tags'] ?? ''); ?>">
                    </div>
                    
                    <div class="btn-group">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> <?php echo ($action == 'edit') ? 'Update' : 'Save'; ?>
                        </button>
                        <a href="manage_multimedia.php" class="btn btn-info">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Add some interactive animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add fade-in animation to table rows
            const rows = document.querySelectorAll('.multimedia-table tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });
            
            // Enhanced confirmation for delete actions
            const deleteButtons = document.querySelectorAll('.btn-danger');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
</body>
</html>

<?php require_once 'includes/footer.php'; ?>