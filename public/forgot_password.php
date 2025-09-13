<?php
// Set the page title
$page_title = "Forgot Password - PathSeeker";

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include essential files
require_once '../config/db.php';

// If a user is already logged in, they don't need to be here
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

// Initialize variables
$email = "";
$errors = [];
$success_message = "";

// Process form when it's submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty(trim($_POST["email"]))) {
        $errors['email'] = "Please enter your email address.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Please enter a valid email address.";
    } else {
        $email = trim($_POST["email"]);
    }

    if (empty($errors)) {
        $sql = "SELECT us_id FROM tbl_users WHERE us_email = ?";
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows == 1) {
                $otp = random_int(100000, 999999);
                $otp_expiry = new DateTime();
                $otp_expiry->add(new DateInterval('PT10M'));
                $otp_expiry_str = $otp_expiry->format('Y-m-d H:i:s');

                $update_sql = "UPDATE tbl_users SET us_otp = ?, us_otp_expiry = ? WHERE us_email = ?";
                if ($update_stmt = $conn->prepare($update_sql)) {
                    $update_stmt->bind_param("sss", $otp, $otp_expiry_str, $email);
                    $update_stmt->execute();
                    $update_stmt->close();
                    
                    $success_message = "A password reset code has been generated. For testing, your OTP is: <strong>$otp</strong>. <a href='reset_password.php'>Click here to reset now</a>.";
                }
            } else {
                $success_message = "If an account with that email exists, instructions to reset your password have been sent.";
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
    
    <title><?php echo $page_title; ?></title>
    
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
                    <h2 class="title-head">Forget <span>Password</span></h2>
                    <p>Back to Login? <a href="login.php">Click here</a></p>
                </div>  
                <form class="contact-bx" method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                    <div class="row placeani">
                         <div class="col-lg-12">
                             <?php if (!empty($success_message)): ?>
                                <div class="alert alert-success"><?php echo $success_message; ?></div>
                            <?php endif; ?>
                            <?php if (!empty($errors['email'])): ?>
                                <div class="alert alert-danger"><?php echo $errors['email']; ?></div>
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
                        <div class="col-lg-12 m-b30">
                            <button name="submit" type="submit" value="Submit" class="btn button-md">Submit</button>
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