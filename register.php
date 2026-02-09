<?php
session_start();
include 'connection.php'; // Hubi in faylkani jiro

$msg = "";
$show_verify = false; 

// --- 1. QAYBTA DIIWAANGELINTA (REGISTER) ---
if (isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $otp = rand(100000, 999999);

    if (!empty($username) && !empty($email) && !empty($password)) {
        
        // SHURUUDDA PASSWORD-KA: 8 xarfo iyo lambaro
        if (strlen($password) < 8 || !preg_match("#[0-9]+#", $password) || !preg_match("#[a-zA-Z]+#", $password)) {
            $msg = "<div class='alert alert-danger border-0 small animate__animated animate__shakeX'>
                    <i class='fas fa-exclamation-triangle me-2'></i>The password must be 8 letters and numbers!
                    </div>";
        } else {
            // Hubi haddii emailku hore u jiray
            $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
            $check->execute([$email]);

            if ($check->rowCount() > 0) {
                $msg = "<div class='alert alert-warning border-0 small'>Email-kan mar hore ayaa la isticmaalay!</div>";
            } else {
                $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
                
                // --- ISBEDDELKA: 'user' ayaa lagu daray halkan si uusan Admin u noqon ---
                $stmt = $pdo->prepare("INSERT INTO users (username, email, password, verification_code, is_verified, status, role) VALUES (?, ?, ?, ?, 0, 'pending', 'user')");
                
                if ($stmt->execute([$username, $email, $hashed_pass, $otp])) {
                    $_SESSION['temp_email'] = $email;
                    $show_verify = true; 
                }
            }
        }
    }
}

// --- 2. QAYBTA XAQIIJINTA CODE-KA (VERIFY) ---
if (isset($_POST['verify_now'])) {
    $input_code = trim($_POST['otp_code']);
    $email = $_SESSION['temp_email'] ?? '';

    if (!empty($email)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND verification_code = ?");
        $stmt->execute([$email, $input_code]);
        
        if ($stmt->fetch()) {
            $update = $pdo->prepare("UPDATE users SET is_verified = 1, verification_code = NULL WHERE email = ?");
            $update->execute([$email]);
            $msg = "success_final"; 
        } else {
            $msg = "<div class='alert alert-danger border-0 small animate__animated animate__shakeX'>Code-ka aad gelisay waa khalad!</div>";
            $show_verify = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Registration Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root { --primary-color: #0033cc; --accent-color: #00d4ff; }
        body { 
            background: radial-gradient(circle at top right, #001a66, #000a2e); 
            min-height: 100vh; display: flex; align-items: center; justify-content: center; 
            font-family: 'Inter', sans-serif; margin: 0; padding: 15px;
        }
        .card { 
            background: rgba(255, 255, 255, 0.98); padding: 15px 10px; border-radius: 30px; 
            width: 90%; max-width: 500px; text-align: center; box-shadow: 0 25px 50px rgba(0,0,0,0.5); 
            animation: zoomIn 0.5s;
        }
        .brand-logo { color: var(--primary-color); font-size: 2.8rem; font-weight: 800; margin-bottom: 5px; letter-spacing: -1px; }
        .brand-logo span { color: var(--accent-color); }
        .subtitle { color: #666; font-size: 1rem; margin-bottom: 35px; }
        .form-control { 
            border-radius: 12px; padding: 15px; background: #f0f2f5; border: 1.5px solid transparent; 
            font-size: 1rem; margin-bottom: 10px; transition: 0.3s;
        }
        .form-control:focus { background: white; border-color: var(--primary-color); box-shadow: none; outline: none; }
        .btn-custom { 
            background: linear-gradient(45deg, var(--primary-color), #0052cc); 
            border: none; padding: 16px; border-radius: 12px; font-weight: 600; color: white; 
            width: 100%; font-size: 1.1rem; transition: 0.3s; margin-top: 10px;
        }
        .btn-custom:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0, 51, 204, 0.3); color: white; }
        .otp-input { letter-spacing: 8px; font-size: 2rem; font-weight: 800; text-align: center; color: var(--primary-color); }
        .shuruud { font-size: 0.75rem; color: #888; text-align: left; margin-bottom: 15px; display: block; padding-left: 5px; }
    </style>
</head>
<body>

<div class="card">
    <div class="brand-logo">Xaliye<span>.</span></div>

    <?php if ($msg === "success_final"): ?>
        <div class="py-4 animate__animated animate__fadeIn">
            <i class="fas fa-check-circle fa-5x text-success mb-4"></i>
            <h3 class="fw-bold">Xaqiijintu waa guuleysatay!</h3>
            <p class="text-muted">Akoonkaaga waa la xaqiijiyey. Fadlan sug <b>24 saac</b> inta Admin-ku si buuxda u aqbalayo (Active).</p>
            <a href="login.php" class="btn btn-custom mt-3">Back to Login</a>
        </div>

    <?php elseif ($show_verify): ?>
        <p class="subtitle">We sent a code: <br><b><?= $_SESSION['temp_email'] ?></b></p>
        <?= $msg ?>
        <form method="POST">
            <label class="small fw-bold text-uppercase mb-2 d-block text-start">Enter the 6-digit code</label>
            <input type="text" name="otp_code" class="form-control otp-input" maxlength="6" placeholder="000000" required autofocus>
            <button type="submit" name="verify_now" class="btn btn-custom mt-3">Verify & Complete</button>
        </form>

    <?php else: ?>
        <p class="subtitle">Join our business community today</p>
        <?= $msg ?>
        <form method="POST">
            <div class="text-start mb-3">
                <label class="small fw-bold text-uppercase ms-1">Full Name</label>
                <input type="text" name="username" class="form-control" placeholder="Full name" required>
            </div>
            <div class="text-start mb-3">
                <label class="small fw-bold text-uppercase ms-1">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="text-start mb-2">
                <label class="small fw-bold text-uppercase ms-1">Create Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                <span class="shuruud"><i class="fas fa-info-circle me-1"></i>At least 8 letters and numbers (Example: Xaliye2026)</span>
            </div>
            
            <button type="submit" name="register" class="btn btn-custom">Create Account</button>
            
            <p class="small text-muted mt-4">Already have an account? <a href="login.php" class="fw-bold text-decoration-none text-primary">Sign In</a></p>
        </form>
    <?php endif; ?>
</div>

</body>
</html>