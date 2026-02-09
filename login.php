<?php
session_start();
include 'connection.php';

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                
                // 1. HUBI HADDIU UU EMAIL-KA XAQIIJIYEY (OTP CHECK)
                if (isset($user['is_verified']) && $user['is_verified'] == 0) {
                    $_SESSION['temp_email'] = $user['email'];
                    $error = "Please confirm your email first.(Enter OTP).";
                    // Haddii aad rabto inaad u dirto bogga xaqiijinta:
                    // header("Location: register.php"); exit();
                } 
                // 2. HUBI HADDUU ADMIN-KU AQBALAY (STATUS CHECK)
                elseif (isset($user['status']) && $user['status'] == 'pending') {
                    $error = "Your account is still pending. (Pending).Please wait until the Admin accepts you.";
                } 
                elseif (isset($user['status']) && $user['status'] == 'rejected') {
                    $error = "Your request has been denied. You cannot access the system..";
                } 
                else {
                    // GUUL: Hadda ayaa loo ogol yahay inuu galo
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'] ?? 'user'; 

                    header("Location: dashboard.php");
                    exit();
                }
                
            } else {
                $error = "Invalid password. Please try again.";
            }
        } else {
            $error = "No account found with that email.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Professional Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root {
            --primary-color: #0033cc;
            --accent-color: #00d4ff;
        }

        body {
            background: radial-gradient(circle at top right, #001a66, #000a2e);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
            margin: 0;
            overflow: hidden;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 15px;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .brand-logo {
            color: var(--primary-color);
            font-size: 2.5rem;
            font-weight: 800;
            text-align: center;
            letter-spacing: -1px;
            margin-bottom: 8px;
        }

        .brand-logo span {
            color: var(--accent-color);
        }

        .subtitle {
            text-align: center;
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 35px;
        }

        .form-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #444;
            margin-bottom: 8px;
        }

        .input-group-text {
            background-color: #f0f2f5;
            border: none;
            color: #999;
            border-radius: 12px 0 0 12px;
        }

        .form-control {
            border-radius: 0 12px 12px 0;
            padding: 14px;
            background: #f0f2f5;
            border: none;
            font-size: 0.95rem;
        }

        .form-control:focus {
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(27, 56, 146, 0.15);
            border: none;
        }

        .btn-login {
            background: linear-gradient(45deg, var(--primary-color), #0052cc);
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            margin-top: 10px;
            color: white;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 51, 204, 0.3);
            color: white;
        }

        .forgot-link {
            color: var(--primary-color);
            font-weight: 600;
            transition: 0.2s;
        }

        .forgot-link:hover {
            color: var(--accent-color);
        }

        @media (max-width: 480px) {
            .login-card {
                margin: 20px;
                padding: 30px;
            }
        }
    </style>
</head>
<body>

<div class="login-card animate__animated animate__zoomIn">
    <div class="brand-logo">Xaliye<span>.</span></div>
    <p class="subtitle">Secure Business Management Portal</p>

    <?php if($error): ?>
        <div class="alert alert-danger border-0 small text-center animate__animated animate__shakeX">
            <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-4">
            <label class="form-label fw-bold">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
        </div>
        
        <div class="mb-4">
            <div class="d-flex justify-content-between">
                <label class="form-label fw-bold">Password</label>
                <a href="forgett.php" class="text-decoration-none small forgot-link">Forgot?</a>
            </div>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" name="login" class="btn btn-login w-100 mb-4 shadow-sm">
            Sign In <i class="fas fa-arrow-right ms-2"></i>
        </button>
        
        <div class="text-center">
            <p class="small text-muted">Don't have an account? <a href="register.php" class="text-decoration-none fw-bold text-primary">Create Account</a></p>
        </div>
    </form>
</div>

</body>
</html>