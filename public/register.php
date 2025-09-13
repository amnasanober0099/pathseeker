<?php
// We must start the session to check if a user is logged in
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include the database connection file.
require_once '../config/db.php';

// Initialize variables
$name = $email = $password = $confirm_password = $role = "";
$errors = [];

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Validate Full Name
    if (empty(trim($_POST["name"]))) {
        $errors['name'] = "Please enter your full name.";
    } else {
        $name = trim($_POST["name"]);
    }

    // 2. Validate Email
    if (empty(trim($_POST["email"]))) {
        $errors['email'] = "Please enter your email.";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Invalid email format.";
        } else {
            // Check if email already exists
            $sql = "SELECT us_id FROM tbl_users WHERE us_email = ?";
            if ($stmt = $conn->prepare($sql)) {
                $stmt->bind_param("s", $email);
                if ($stmt->execute()) {
                    $stmt->store_result();
                    if ($stmt->num_rows == 1) {
                        $errors['email'] = "This email is already registered.";
                    }
                }
                $stmt->close();
            }
        }
    }

    // 3. Validate Password
    if (empty(trim($_POST["password"]))) {
        $errors['password'] = "Please enter a password.";
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $errors['password'] = "Password must have at least 6 characters.";
    } else {
        $password = trim($_POST["password"]);
    }

    // 4. Validate Confirm Password
    if (empty(trim($_POST["confirm_password"]))) {
        $errors['confirm_password'] = "Please confirm your password.";
    } else {
        $confirm_password = trim($_POST["confirm_password"]);
        if (empty($errors['password']) && ($password != $confirm_password)) {
            $errors['confirm_password'] = "The passwords did not match.";
        }
    }
    
    // 5. Validate Role
    $allowed_roles = ['student', 'graduate', 'professional'];
    if (empty($_POST["role"]) || !in_array($_POST["role"], $allowed_roles)) {
        $errors['role'] = "Please select a valid role.";
    } else {
        $role = $_POST["role"];
    }

    // If there are no errors, insert into the database
    if (empty($errors)) {
        $sql = "INSERT INTO tbl_users (us_name, us_email, us_password, us_role) VALUES (?, ?, ?, ?)";
        if ($stmt = $conn->prepare($sql)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bind_param("ssss", $name, $email, $hashed_password, $role);
            if ($stmt->execute()) {
                header("location: login.php?status=success");
                exit();
            }
        }
    }
    
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <link rel="icon" href="../assets/images/favicon.ico" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="../assets/images/favicon.png" />
    
    <title>Register - PathSeeker</title>
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" type="text/css" href="../assets/css/assets.css">
    
    <link rel="stylesheet" type="text/css" href="../assets/css/typography.css">
    
    <link rel="stylesheet" type="text/css" href="../assets/css/shortcodes/shortcodes.css">
    
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <link class="skin" rel="stylesheet" type="text/css" href="../assets/css/color/color-1.css">
</head>
<body id="bg">
<div class="page-wraper">

    <div class="account-form">
        <div class="account-head" style="background-image:url(assets/images/background/bg2.jpg);">
            <a href="index.php"><img src="../assets/images/logo-white-2.png" alt=""></a>
        </div>
        <div class="account-form-inner">
            <div class="account-container">
                <div class="heading-bx left">
                    <h2 class="title-head">Sign Up for an <span>Account</span></h2>
                    <p>Already have an account? <a href="login.php">Login here</a></p>
                </div>  
                <form class="contact-bx" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="row placeani">
                        <div class="col-lg-12">
                            <?php if (!empty($errors)): ?>
                                <div class="alert alert-danger">
                                    <?php foreach ($errors as $error): ?>
                                        <span><?php echo $error; ?></span><br>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <div class="input-group">
                                    <label>Full Name</label>
                                    <input name="name" type="text" required class="form-control" value="<?php echo htmlspecialchars($name); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <div class="input-group">
                                    <label>Your Email</label>
                                    <input name="email" type="email" required class="form-control" value="<?php echo htmlspecialchars($email); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <div class="input-group"> 
                                    <label>Your Password</label>
                                    <input name="password" type="password" class="form-control" required>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <div class="input-group"> 
                                    <label>Confirm Password</label>
                                    <input name="confirm_password" type="password" class="form-control" required>
                                </div>
                            </div>
                        </div>
                         <div class="col-lg-12">
                            <div class="form-group"><label>I am a...</label>
                                <div class="input-group">
                                    
                                    <select name="role" class="form-control">
                                        <option value="" disabled <?php if(empty($role)) echo 'selected';?>>-- Select your role --</option>
                                        <option value="student" <?php if ($role == "student") echo "selected"; ?>>Student</option>
                                        <option value="graduate" <?php if ($role == "graduate") echo "selected"; ?>>Graduate</option>
                                        <option value="professional" <?php if ($role == "professional") echo "selected"; ?>>Working Professional</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 m-b30">
                            <button name="submit" type="submit" value="Submit" class="btn button-md">Sign Up</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="../assets/js/jquery.min.js"></script>
<script src="../assets/js/functions.js"></script>
</body>
</html>