<?php
ob_start(); // start output buffering
session_start();
$page_title = "Manage Careers";
require_once 'includes/header.php';
require_once '../config/db.php';

// --- HANDLE POST REQUESTS (ADD/EDIT) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $domain      = trim($_POST['domain']);
    $avg_salary  = trim($_POST['avg_salary']);
    $job_demand  = trim($_POST['job_demand']);
    $tags        = trim($_POST['tags']);
    $admin_id    = $_SESSION['admin_id'];
    $career_id   = $_POST['career_id'] ?? null;

    // --- Handle Image Upload ---
    $image_path = null;
    if (!empty($_FILES['career_image']['name'])) {
        $upload_dir = "../uploads/careers/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $filename     = time() . "_" . basename($_FILES['career_image']['name']);
        $target_file  = $upload_dir . $filename;

        if (move_uploaded_file($_FILES['career_image']['tmp_name'], $target_file)) {
            $image_path = "uploads/careers/" . $filename;

            // If editing → delete old image
            if ($career_id) {
                $old = $conn->query("SELECT ca_image_path FROM tbl_careers WHERE ca_id=$career_id")->fetch_assoc();
                if ($old && !empty($old['ca_image_path']) && file_exists("../" . $old['ca_image_path'])) {
                    unlink("../" . $old['ca_image_path']);
                }
            }
        }
    }

    // --- UPDATE existing career ---
    if ($career_id) {
        if ($image_path) {
            $sql  = "UPDATE tbl_careers 
                     SET ca_title=?, ca_description=?, ca_domain=?, ca_avg_salary=?, ca_job_demand=?, ca_tags=?, ca_image_path=? 
                     WHERE ca_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssdsssi", $title, $description, $domain, $avg_salary, $job_demand, $tags, $image_path, $career_id);
        } else {
            $sql  = "UPDATE tbl_careers 
                     SET ca_title=?, ca_description=?, ca_domain=?, ca_avg_salary=?, ca_job_demand=?, ca_tags=? 
                     WHERE ca_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssdssi", $title, $description, $domain, $avg_salary, $job_demand, $tags, $career_id);
        }
    } 
    // --- INSERT new career ---
    else {
        $sql  = "INSERT INTO tbl_careers 
                 (ca_title, ca_description, ca_domain, ca_avg_salary, ca_job_demand, ca_tags, ca_image_path, ca_ad_id) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdsssi", $title, $description, $domain, $avg_salary, $job_demand, $tags, $image_path, $admin_id);
    }

    if ($stmt->execute()) {
        $_SESSION['flash_message'] = [
            'type'    => 'success',
            'message' => 'Career ' . ($career_id ? 'updated' : 'added') . ' successfully!'
        ];
        header("Location: manage_careers.php");
        exit();
    } else {
        $_SESSION['flash_message'] = [
            'type'    => 'danger',
            'message' => 'Error: ' . $stmt->error
        ];
    }
    $stmt->close();
}

// --- HANDLE DELETE REQUEST (GET) ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $career_id = intval($_GET['id']);

    // Delete image file too
    $res = $conn->query("SELECT ca_image_path FROM tbl_careers WHERE ca_id=$career_id");
    if ($res && $res->num_rows > 0) {
        $old = $res->fetch_assoc();
        if (!empty($old['ca_image_path']) && file_exists("../" . $old['ca_image_path'])) {
            unlink("../" . $old['ca_image_path']);
        }
    }

    $sql  = "DELETE FROM tbl_careers WHERE ca_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $career_id);
    if ($stmt->execute()) {
        $_SESSION['flash_message'] = [
            'type'    => 'success',
            'message' => 'Career deleted successfully!'
        ];
    } else {
        $_SESSION['flash_message'] = [
            'type'    => 'danger',
            'message' => 'Error deleting career: ' . $stmt->error
        ];
    }
    $stmt->close();
    header("Location: manage_careers.php");
    exit();
}

// --- FETCH DATA FOR DISPLAY ---
$careers = [];
$result  = $conn->query("SELECT * FROM tbl_careers ORDER BY ca_title ASC");
while ($row = $result->fetch_assoc()) {
    $careers[] = $row;
}

// --- PREPARE FOR ADD/EDIT FORM ---
$action          = $_GET['action'] ?? 'list';
$current_career  = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $career_id = intval($_GET['id']);
    $stmt      = $conn->prepare("SELECT * FROM tbl_careers WHERE ca_id = ?");
    $stmt->bind_param("i", $career_id);
    $stmt->execute();
    $result        = $stmt->get_result();
    $current_career = $result->fetch_assoc();
    $stmt->close();
}
ob_end_flush(); 
?>


<style>
    /* Custom styles for careers management */
    .add-new-btn {
        display: inline-block;
         background: linear-gradient(90deg, #330647ff, #a634dbff);
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        border-radius: 30px;
        margin-bottom: 25px;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }
    
    .add-new-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
         background: linear-gradient(90deg, #a14dc5ff, #3e0957ff);
    }
    
    .action-btn {
        display: inline-block;
        padding: 8px 15px;
        text-decoration: none;
        border-radius: 20px;
        margin-right: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    
    .edit-btn {
        background: linear-gradient(90deg, #f39c12, #e67e22);
        color: white;
        box-shadow: 0 3px 10px rgba(243, 156, 18, 0.3);
    }
    
    .edit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(243, 156, 18, 0.4);
        color: white;
    }
    
    .delete-btn {
        background: linear-gradient(90deg, #e74c3c, #c0392b);
        color: white;
        box-shadow: 0 3px 10px rgba(231, 76, 60, 0.3);
    }
    
    .delete-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(231, 76, 60, 0.4);
        color: white;
    }
    
    .careers-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
    }
    
    .careers-table th {
        background: linear-gradient(90deg, #a634dbff, #480381ff);
        color: white;
        padding: 15px;
        text-align: left;
        font-weight: 600;
    }
    
    .careers-table td {
        padding: 15px;
        border-bottom: 1px solid #f1f1f1;
        transition: background 0.2s ease;
    }
    
    .careers-table tr:last-child td {
        border-bottom: none;
    }
    
    .careers-table tr:hover td {
        background: #f9f9f9;
    }
    
    .form-container {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }
    
    .form-container h2 {
        color: #2c3e50;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
        font-weight: 600;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #2c3e50;
    }
    
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        outline: none;
    }
    
    textarea.form-control {
        min-height: 120px;
        resize: vertical;
    }
    
    .cancel-btn {
        display: inline-block;
        padding: 12px 20px;
        background: #95a5a6;
        color: white;
        text-decoration: none;
        border-radius: 30px;
        margin-left: 15px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .cancel-btn:hover {
        background: #7f8c8d;
        color: white;
    }
    
    /* Flash message styling */
    .flash-message {
        padding: 15px;
        margin-bottom: 25px;
        border-radius: 6px;
        font-weight: 500;
        animation: fadeIn 0.5s ease;
    }
    
    .flash-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }
    
    .flash-danger {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }
    
    /* Animation keyframes */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Demand badges */
    .demand-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .demand-low {
        background: #ffeeba;
        color: #856404;
    }
    
    .demand-medium {
        background: #b8daff;
        color: #004085;
    }
    
    .demand-high {
        background: #c3e6cb;
        color: #155724;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .careers-table {
            display: block;
            overflow-x: auto;
        }
        
        .action-btn {
            display: block;
            margin-bottom: 8px;
            text-align: center;
        }
    }
</style>
<?php
$page_title = "Manage Careers";
require_once 'includes/header.php';
require_once '../config/db.php';

// --- HANDLE POST REQUESTS (ADD/EDIT) ---
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $domain = trim($_POST['domain']);
    $avg_salary = trim($_POST['avg_salary']);
    $job_demand = trim($_POST['job_demand']);
    $tags = trim($_POST['tags']);
    $admin_id = $_SESSION['admin_id'];
    $career_id = $_POST['career_id'] ?? null;

    // --- IMAGE UPLOAD ---
    $image_name = null;
    $upload_dir = "../uploads/careers/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if (isset($_FILES['career_image']) && $_FILES['career_image']['error'] == 0) {
        $ext = pathinfo($_FILES['career_image']['name'], PATHINFO_EXTENSION);
        $image_name = time() . "_" . uniqid() . "." . strtolower($ext);
        move_uploaded_file($_FILES['career_image']['tmp_name'], $upload_dir . $image_name);
    }

    // UPDATE existing career
    if ($career_id) {
        // keep old image if not uploaded
        if (!$image_name) {
            $stmt_img = $conn->prepare("SELECT ca_image FROM tbl_careers WHERE ca_id=?");
            $stmt_img->bind_param("i", $career_id);
            $stmt_img->execute();
            $res_img = $stmt_img->get_result()->fetch_assoc();
            $image_name = $res_img['ca_image'];
            $stmt_img->close();
        }

        $sql = "UPDATE tbl_careers 
                SET ca_title=?, ca_description=?, ca_domain=?, ca_avg_salary=?, ca_job_demand=?, ca_tags=?, ca_image=? 
                WHERE ca_id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdsssi", $title, $description, $domain, $avg_salary, $job_demand, $tags, $image_name, $career_id);
    } 
    // INSERT new career
    else {
        $sql = "INSERT INTO tbl_careers 
                (ca_title, ca_description, ca_domain, ca_avg_salary, ca_job_demand, ca_tags, ca_image, ca_ad_id) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssdsssi", $title, $description, $domain, $avg_salary, $job_demand, $tags, $image_name, $admin_id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['flash_message'] = [
            'type' => 'success',
            'message' => 'Career ' . ($career_id ? 'updated' : 'added') . ' successfully!'
        ];
        header("Location: manage_careers.php");
        exit();
    } else {
        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'message' => 'Error: ' . $stmt->error
        ];
    }
    $stmt->close();
}

// --- HANDLE DELETE REQUEST (GET) ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $career_id = $_GET['id'];

    // remove image file
    $stmt_img = $conn->prepare("SELECT ca_image FROM tbl_careers WHERE ca_id=?");
    $stmt_img->bind_param("i", $career_id);
    $stmt_img->execute();
    $res_img = $stmt_img->get_result()->fetch_assoc();
    if ($res_img && $res_img['ca_image'] && file_exists("../uploads/careers/" . $res_img['ca_image'])) {
        unlink("../uploads/careers/" . $res_img['ca_image']);
    }
    $stmt_img->close();

    $sql = "DELETE FROM tbl_careers WHERE ca_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $career_id);
    if ($stmt->execute()) {
        $_SESSION['flash_message'] = [
            'type' => 'success',
            'message' => 'Career deleted successfully!'
        ];
    } else {
        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'message' => 'Error deleting career: ' . $stmt->error
        ];
    }
    $stmt->close();
    header("Location: manage_careers.php");
    exit();
}

// --- FETCH DATA FOR DISPLAY ---
$careers = [];
$result = $conn->query("SELECT * FROM tbl_careers ORDER BY ca_title ASC");
while ($row = $result->fetch_assoc()) {
    $careers[] = $row;
}

// --- PREPARE FOR ADD/EDIT FORM ---
$action = $_GET['action'] ?? 'list';
$current_career = null;
if (($action == 'edit') && isset($_GET['id'])) {
    $career_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM tbl_careers WHERE ca_id = ?");
    $stmt->bind_param("i", $career_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $current_career = $result->fetch_assoc();
    $stmt->close();
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header">Manage Careers</h1>
            
            <!-- Flash messages -->
            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="flash-message flash-<?php echo $_SESSION['flash_message']['type']; ?>">
                    <?php echo $_SESSION['flash_message']['message']; ?>
                </div>
                <?php unset($_SESSION['flash_message']); ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($action == 'list'): ?>
        <a href="?action=add" class="add-new-btn">
            <i class="ti-plus"></i> Add New Career
        </a>
        
        <table class="careers-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Domain</th>
                    <th>Average Salary</th>
                    <th>Demand</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($careers as $career): ?>
                <tr>
                    <td>
                        <?php if (!empty($career['ca_image_path'])): ?>
                            <img src="../<?php echo htmlspecialchars($career['ca_image_path']); ?>" alt="career-img" width="60">
                        <?php else: ?>
                            <span>No Image</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($career['ca_title']); ?></td>
                    <td><?php echo htmlspecialchars($career['ca_domain']); ?></td>
                    <td>$<?php echo number_format($career['ca_avg_salary'], 2); ?></td>
                    <td>
                        <?php 
                        $demand_class = '';
                        if ($career['ca_job_demand'] == 'Low') $demand_class = 'demand-low';
                        if ($career['ca_job_demand'] == 'Medium') $demand_class = 'demand-medium';
                        if ($career['ca_job_demand'] == 'High') $demand_class = 'demand-high';
                        ?>
                        <span class="demand-badge <?php echo $demand_class; ?>">
                            <?php echo htmlspecialchars($career['ca_job_demand']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="?action=edit&id=<?php echo $career['ca_id']; ?>" class="action-btn edit-btn">
                            <i class="ti-pencil"></i> Edit
                        </a>
                        <a href="?action=delete&id=<?php echo $career['ca_id']; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this career?');">
                            <i class="ti-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php elseif ($action == 'add' || $action == 'edit'): ?>
        <div class="form-container">
            <h2><?php echo ($action == 'edit') ? 'Edit Career' : 'Add New Career'; ?></h2>
            <form action="manage_careers.php" method="post" enctype="multipart/form-data">
                <?php if ($action == 'edit'): ?>
                    <input type="hidden" name="career_id" value="<?php echo $current_career['ca_id']; ?>">
                    <input type="hidden" name="current_image_path" value="<?php echo htmlspecialchars($current_career['ca_image_path'] ?? ''); ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="title">Title</label>
                    <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($current_career['ca_title'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($current_career['ca_description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="domain">Domain</label>
                    <input type="text" id="domain" name="domain" class="form-control" value="<?php echo htmlspecialchars($current_career['ca_domain'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="avg_salary">Average Salary ($)</label>
                    <input type="number" id="avg_salary" name="avg_salary" step="0.01" class="form-control" value="<?php echo htmlspecialchars($current_career['ca_avg_salary'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="job_demand">Job Demand</label>
                    <select id="job_demand" name="job_demand" class="form-control" required>
                        <option value="Low" <?php echo (($current_career['ca_job_demand'] ?? '') == 'Low') ? 'selected' : ''; ?>>Low</option>
                        <option value="Medium" <?php echo (($current_career['ca_job_demand'] ?? '') == 'Medium') ? 'selected' : ''; ?>>Medium</option>
                        <option value="High" <?php echo (($current_career['ca_job_demand'] ?? '') == 'High') ? 'selected' : ''; ?>>High</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tags">Tags (comma-separated)</label>
                    <input type="text" id="tags" name="tags" class="form-control" value="<?php echo htmlspecialchars($current_career['ca_tags'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="career_image">Career Image</label>
                    <input type="file" id="career_image" name="career_image" class="form-control">
                    <?php if (!empty($current_career['ca_image_path'])): ?>
                        <p>Current: <img src="../<?php echo htmlspecialchars($current_career['ca_image_path']); ?>" width="80" style="border-radius:4px;"></p>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="add-new-btn">
                    <i class="ti-save"></i> <?php echo ($action == 'edit') ? 'Update Career' : 'Save Career'; ?>
                </button>
                <a href="manage_careers.php" class="cancel-btn">Cancel</a>
            </form>
        </div>
    <?php endif; ?>
</div>


<script>
    // Add animation to table rows
    document.addEventListener('DOMContentLoaded', function() {
        const tableRows = document.querySelectorAll('.careers-table tbody tr');
        
        tableRows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                row.style.transition = 'all 0.4s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateX(0)';
            }, 100 * index);
        });
    });
</script>

<?php
require_once 'includes/footer.php';
?>