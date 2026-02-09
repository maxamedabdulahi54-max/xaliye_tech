<?php
session_start();
include 'connection.php';

if (!isset($_SESSION['temp_email'])) { header("Location: register.php"); }

$msg = "";
$email = $_SESSION['temp_email'];

if (isset($_POST['verify_btn'])) {
    $code = $_POST['otp_code'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND verification_code = ?");
    $stmt->execute([$email, $code]);
    $user = $stmt->fetch();

    if ($user) {
        // Code-ku waa sax, hadda u calaamadi inuu verified yahay
        $update = $pdo->prepare("UPDATE users SET is_verified = 1, verification_code = NULL WHERE email = ?");
        $update->execute([$email]);
        
        // Fariinta sugitaanka 24h
        $msg = "success_waiting";
    } else {
        $msg = "error_code";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verify Account - Xaliye</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
 <style>
body { 
    background: #000a2e; 
    min-height: 100vh; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    color: white; 
    margin: 0;
    padding: 50px; /* mobile space yar */
}

/* CARD – cabir la mid ah kii hore */
.card { 
    background: white; 
    color: #333; 
    padding: 50px;           /* 👉 isla padding-kii hore */
    border-radius: 20px; 
    width: 100%;
    max-width: 500px;        /* 👉 isla width-kii hore */
    text-align: center; 
}
</style>

</head>
<body>

<div class="card">
    <?php if ($msg == "success_waiting"): ?>
        <i class="fas fa-clock fa-3x text-warning mb-3"></i>
        <h3 class="fw-bold">Waa lagu guuleystay!</h3>
        <p class="text-muted">Code-kaagu waa sax. Fadlan sug <b>24 saac</b> inta Admin-ku aqbalayo (Accept) akoonkaaga.</p>
        <p class="small">Haddii la aqbali waayo, waxaad heli doontaa fariin ah <i>"Not accepted by owner"</i>.</p>
        <a href="login.php" class="btn btn-primary w-100">Back to Login</a>

    <?php else: ?>
        <h4 class="fw-bold">Xaqiiji Email-ka</h4>
        <p class="small text-muted">Waxaan Code u dirnay: <?= $email ?></p>
        
        <?php if($msg == "error_code") echo "<div class='alert alert-danger p-2 small'>Code-ka aad gelisay waa khalad!</div>"; ?>

        <form method="POST">
            <input type="text" name="otp_code" class="form-control text-center mb-3" placeholder="Gali 6-da rambar" required>
            <button type="submit" name="verify_btn" class="btn btn-primary w-100">Verify & Submit</button>
        </form>
    <?php endif; ?>
</div>

</body>
</html>