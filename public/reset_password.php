<?php
// We must start the session to check if a user is logged in
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/db.php';

// Initialize variables
$email = $otp = "";
$errors = [];

// Process form when it's submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Validate all inputs
    $email = trim($_POST['email']);
    $otp = trim($_POST['otp']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = "Please enter a valid email."; }
    if (empty($otp) || !is_numeric($otp) || strlen($otp) != 6) { $errors[] = "Please enter a valid 6-digit OTP."; }
    if (empty($new_password) || strlen($new_password) < 6) { $errors[] = "Password must be at least 6 characters long."; }
    if ($new_password !== $confirm_password) { $errors[] = "Passwords do not match."; }

    // If there are no validation errors, proceed
    if (empty($errors)) {
        $sql = "SELECT us_id, us_otp, us_otp_expiry FROM tbl_users WHERE us_email = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows == 1) {
                $user = $result->fetch_assoc();
                
                $current_time = new DateTime();
                $otp_expiry_time = new DateTime($user['us_otp_expiry']);

                if ($user['us_otp'] == $otp && $current_time < $otp_expiry_time) {
                    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                    
                    $update_sql = "UPDATE tbl_users SET us_password = ?, us_otp = NULL, us_otp_expiry = NULL WHERE us_email = ?";
                    if ($update_stmt = $conn->prepare($update_sql)) {
                        $update_stmt->bind_param("ss", $hashed_password, $email);
                        if ($update_stmt->execute()) {
                            header("Location: login.php?status=resetsuccess");
                            exit();
                        }
                    }
                } else {
                    $errors[] = "The OTP is invalid or has expired. Please try again.";
                }
            } else {
                $errors[] = "No account found with that email address.";
            }
            $stmt->close();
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
    
    <title>Reset Password - PathSeeker</title>
    
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" type="text/css" href="../assets/css/assets.css">
    
    <link rel="stylesheet" type="text/css" href="../assets/css/typography.css">
    
    <link rel="stylesheet" type="text/css" href="../assets/css/shortcodes/shortcodes.css">
    
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <link class="skin" rel="stylesheet" type="text/css" href="../assets/css/color/color-1.css">
</head>
<body id="bg">
<div class="page-wraper">
    <div id="loading-icon-bx"></div>
    <div class="account-form">
        <div class="account-head" style="background-image:url(assets/images/background/bg2.jpg);">
            <a href="index.php"><img src="../assets/images/logo-white-2.png" alt=""></a>
        </div>
        <div class="account-form-inner">
            <div class="account-container">
                <div class="heading-bx left">
                    <h2 class="title-head">Reset Your <span>Password</span></h2>
                    <p>Back to <a href="login.php">Login</a></p>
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
                                    <label>Your Email Address</label>
                                    <input name="email" type="email" required class="form-control" value="<?php echo htmlspecialchars($email); ?>">
                                </div>
                            </div>
                        </div>
                         <div class="col-lg-12">
                            <div class="form-group">
                                <div class="input-group">
                                    <label>6-Digit OTP Code</label>
                                    <input name="otp" type="text" required class="form-control" value="<?php echo htmlspecialchars($otp); ?>">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <div class="input-group">
                                    <label>New Password</label>
                                    <input name="new_password" type="password" required class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <div class="input-group">
                                    <label>Confirm New Password</label>
                                    <input name="confirm_password" type="password" required class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 m-b30">
                            <button name="submit" type="submit" value="Submit" class="btn button-md">Reset Password</button>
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