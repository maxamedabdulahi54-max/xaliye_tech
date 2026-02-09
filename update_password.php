<?php
session_start();
include 'connection.php';

// 1. Hubi in qofku Login yahay
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $new_pass = $_POST['new_pass'];
    $confirm_pass = $_POST['confirm_pass'];

    // 2. Hubi in khaanadaha la soo buuxiyey
    if (empty($new_pass) || empty($confirm_pass)) {
        header("Location: setting.php?error=Fadlan buuxi dhamaan khaanadaha");
        exit();
    }

    // 3. Hubi in labada password ay is leeyihiin
    if ($new_pass !== $confirm_pass) {
        header("Location: setting.php?error=Labada Password ma is laha!");
        exit();
    }

    // 4. Hubi dhererka Password-ka (Tusaale: ugu yaraan 6 xaraf)
    if (strlen($new_pass) < 6) {
        header("Location: setting.php?error=Password-ku waa inuu ka badnaadaa 6 xaraf");
        exit();
    }

    // 5. Qari Password-ka (Hashing)
    $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);

    try {
        // 6. Ku cusboonaysii Database-ka
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        if ($stmt->execute([$hashed_password, $user_id])) {
            header("Location: setting.php?success=Password-ka waa la beddelay!");
            exit();
        }
    } catch (PDOException $e) {
        header("Location: setting.php?error=Khalad ayaa dhacay: " . $e->getMessage());
        exit();
    }
} else {
    header("Location: setting.php");
    exit();
}