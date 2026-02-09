<?php
session_start();
include 'connection.php'; 

$msg = "";
$step = 1; 

// --- STEP 1: SEND CODE ---
if (isset($_POST['send_code'])) {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        $code = rand(100000, 999999);
        $expire = date("Y-m-d H:i:s", strtotime("+15 minutes"));
        
        $update = $pdo->prepare("UPDATE users SET reset_code = ?, reset_expire = ? WHERE email = ?");
        $update->execute([$code, $expire, $email]);
        
        $_SESSION['reset_email'] = $email;

        $to = $email;
        $subject = "Password Recovery Code - Xaliye";
        $message = "
        <html>
        <body style='font-family: Arial, sans-serif; padding: 20px;'>
            <div style='max-width: 500px; margin: auto; background: white; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                <h2 style='color: #0033cc; text-align: center;'>Xaliye System</h2>
                <p>Hello, your password recovery code is:</p>
                <div style='background: #f0f0f0; padding: 15px; text-align: center; font-size: 24px; font-weight: bold; color: #0033cc;'>$code</div>
                <p style='text-align: center; color: #888;'>This code will expire in 15 minutes.</p>
            </div>
        </body>
        </html>";

        $headers = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\nFrom: Xaliye Support <support@xaliye.center>\r\n";

        if(mail($to, $subject, $message, $headers)) {
            $step = 2;
            $msg = "<div class='alert alert-info border-0 small'>Code sent to your email. Please check!</div>";
        } else {
            $step = 2;
            $msg = "<div class='alert alert-warning border-0 small'>Server email error. (Test Code: <b>$code</b>)</div>";
        }
    } else {
        $msg = "<div class='alert alert-danger border-0 small'>Email not found in our records!</div>";
    }
}

// --- STEP 2: VERIFY CODE ---
if (isset($_POST['verify_code'])) {
    $user_code = trim($_POST['code']);
    if(isset($_SESSION['reset_email'])) {
        $email = $_SESSION['reset_email'];
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND reset_code = ? AND reset_expire > NOW()");
        $stmt->execute([$email, $user_code]);

        if ($stmt->rowCount() > 0) {
            $step = 3;
        } else {
            $step = 2;
            $msg = "<div class='alert alert-danger border-0 small animate__animated animate__shakeX'>Invalid or expired code!</div>";
        }
    }
}

// --- STEP 3: UPDATE PASSWORD (WITH VALIDATION) ---
if (isset($_POST['update_password'])) {
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];
    $email = $_SESSION['reset_email'];

    // Password validation: At least 8 chars, must contain letters and numbers
    if (strlen($new_pass) < 8 || !preg_match("#[0-9]+#", $new_pass) || !preg_match("#[a-zA-Z]+#", $new_pass)) {
        $step = 3;
        $msg = "<div class='alert alert-danger border-0 small'>Password must be at least 8 characters long and include both letters and numbers!</div>";
    } elseif ($new_pass === $confirm_pass) {
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
        $update = $pdo->prepare("UPDATE users SET password = ?, reset_code = NULL, reset_expire = NULL WHERE email = ?");
        $update->execute([$hashed, $email]);
        
        $msg = "<div class='alert alert-success border-0 small animate__animated animate__bounceIn'>Password updated! <a href='login.php' class='fw-bold text-decoration-none'>Login now</a></div>";
        unset($_SESSION['reset_email']);
        $step = 1; 
    } else {
        $step = 3;
        $msg = "<div class='alert alert-danger border-0 small'>Passwords do not match!</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Password Recovery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root { --primary-color: #0033cc; --accent-color: #33ff33; }
        body { background: radial-gradient(circle at top right, #001a66, #000a2e); height: 100vh; display: flex; align-items: center; justify-content: center; font-family: sans-serif; margin: 0; }
        .reset-card { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); width: 90%; max-width: 400px; }
        .form-control { border-radius: 10px; padding: 12px; background: #f8f9fa; border: 1px solid #ddd; }
        .btn-reset { background: var(--primary-color); border: none; padding: 12px; border-radius: 10px; color: white; width: 100%; font-weight: bold; }
        .btn-reset:hover { background: #002299; }
    </style>
</head>
<body>

<div class="reset-card animate__animated animate__fadeIn">
    <h3 class="text-center fw-bold" style="color:var(--primary-color)">Recovery</h3>
    <p class="text-muted text-center small mb-4">Reset your account password</p>

    <?= $msg ?>

    <?php if ($step == 1): ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-uppercase">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <button type="submit" name="send_code" class="btn btn-reset">Send Recovery Code</button>
        </form>

    <?php elseif ($step == 2): ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold text-uppercase">Enter 6-Digit Code</label>
                <input type="text" name="code" class="form-control text-center fs-4" placeholder="000000" maxlength="6" required>
            </div>
            <button type="submit" name="verify_code" class="btn btn-reset">Verify Code</button>
        </form>

    <?php elseif ($step == 3): ?>
        <form method="POST">
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-uppercase">New Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Minimum 8 chars (letters & numbers)" required>
            </div>
            <div class="mb-3 text-start">
                <label class="form-label small fw-bold text-uppercase">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
            </div>
            <button type="submit" name="update_password" class="btn btn-reset">Update Password</button>
        </form>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="login.php" class="text-decoration-none small fw-bold">Back to Login</a>
    </div>
</div>

</body>
</html>