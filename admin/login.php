<?php
session_start();
require_once '../config/db.php'; // Correct path for admin folder

// If admin already logged in
if (isset($_SESSION['admin_loggedin']) && $_SESSION['admin_loggedin'] === true) {
    header("Location: index.php");
    exit();
}

$email = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if (empty($email) || empty($password)) {
        $errors['login'] = "Please enter email and password.";
    } else {
        $sql = "SELECT ad_id, ad_name, ad_password FROM tbl_admin WHERE ad_email = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $email);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($id, $name, $db_password);
                    if ($stmt->fetch()) {
                        // ✅ Check hashed OR plain password
                        if (password_verify($password, $db_password) || $password === $db_password) {
                            $_SESSION["admin_loggedin"] = true;
                            $_SESSION["admin_id"] = $id;
                            $_SESSION["admin_name"] = $name;
                            header("Location: index.php");
                            exit();
                        } else {
                            $errors['login'] = "Invalid email or password.";
                        }
                    }
                } else {
                    $errors['login'] = "Invalid email or password.";
                }
            } else {
                $errors['login'] = "Oops! Something went wrong. Try again later.";
            }
            $stmt->close();
        }
    }
}
$conn->close();
ob_end_flush(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="../assets/images/favicon.png" />
    <title>Admin Login - PathSeeker</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Modern color scheme */
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --danger: #e63946;
            --light: #f8f9fa;
            --dark: #212529;
            --grey: #6c757d;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 450px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.8s ease;
        }
        
        .login-header {
            position: relative;
            height: 180px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><rect width="100" height="100" fill="%234361ee"/><path d="M0 0L100 100" stroke="%233f37c9" stroke-width="2"/><path d="M100 0L0 100" stroke="%233f37c9" stroke-width="2"/></svg>');
            background-size: cover;
        }
        
        .login-header img {
            max-width: 180px;
            filter: brightness(0) invert(1);
            transition: transform 0.3s ease;
        }
        
        .login-header img:hover {
            transform: scale(1.05);
        }
        
        .login-content {
            background: white;
            padding: 30px;
        }
        
        .login-heading {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .login-title {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
        }
        
        .login-title span {
            color: var(--primary);
            font-weight: 600;
        }
        
        .login-subtitle {
            color: var(--grey);
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .input-group {
            position: relative;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
        }
        
        .input-group i {
            position: absolute;
            left: 15px;
            top: 42px;
            color: var(--grey);
        }
        
        .form-control {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #e1e5eb;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background-color: #fff;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
        }
        
        .btn-login {
            display: block;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
            background: linear-gradient(135deg, var(--secondary), var(--primary));
        }
        
        .alert {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
            animation: shake 0.5s ease;
            display: flex;
            align-items: center;
        }
        
        .alert i {
            margin-right: 10px;
        }
        
        .alert-danger {
            background: #FFEBEE;
            color: #C62828;
            border-left: 4px solid #F44336;
        }
        
        /* Animation keyframes */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }
        
        /* Password toggle */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 42px;
            cursor: pointer;
            color: var(--grey);
        }
        
        /* Loading animation */
        .loading-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            display: none;
        }
        
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 576px) {
            .login-container {
                max-width: 100%;
            }
            
            .login-content {
                padding: 20px;
            }
            
            .login-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
<div class="loading-container">
    <div class="spinner"></div>
</div>
<div class="login-container">
    <div class="login-header">
        <a href="index.php"><img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 60'><text x='20' y='35' font-family='Arial' font-size='24' fill='white'>PathSeeker</text></svg>" alt="PathSeeker"></a>
    </div>
    <div class="login-content">
        <div class="login-heading">
            <h2 class="login-title">Admin Panel <span>Login</span></h2>
            <p class="login-subtitle">Access your administrative dashboard</p>
        </div>  
        <form method="POST" action="" id="loginForm">
            <div class="form-group">
                <?php 
                    if (!empty($errors['login'])) {
                        echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> ' . $errors['login'] . '</div>';
                    }      
                ?>
            </div>
            <div class="form-group">
                <div class="input-group">
                    <label for="email">Your Email</label>
                    <i class="fas fa-envelope"></i>
                    <input id="email" name="email" type="email" required class="form-control" value="<?php echo htmlspecialchars($email); ?>" placeholder="Enter your email address">
                </div>
            </div>
            <div class="form-group">
                <div class="input-group"> 
                    <label for="password">Your Password</label>
                    <i class="fas fa-lock"></i>
                    <input id="password" name="password" type="password" class="form-control" required placeholder="Enter your password">
                    <span class="password-toggle" onclick="togglePassword()">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
            <div class="form-group">
                <button name="submit" type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Enhanced functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Form submission loading indicator
        const loginForm = document.getElementById('loginForm');
        const loadingIcon = document.querySelector('.loading-container');
        
        if (loginForm) {
            loginForm.addEventListener('submit', function() {
                loadingIcon.style.display = 'flex';
            });
        }
        
        // Auto-hide error messages after 5 seconds
        const errorAlert = document.querySelector('.alert-danger');
        if (errorAlert) {
            setTimeout(() => {
                errorAlert.style.opacity = '0';
                errorAlert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    errorAlert.style.display = 'none';
                }, 500);
            }, 5000);
        }
    });
    
    // Password visibility toggle
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.querySelector('.password-toggle i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>
</body>
</html>