<?php
// 1. Bilow Session-ka si aan u helno xogta hadda jirta
session_start();

// 2. Faaruqi dhamaan xogta ku jirta Session-ka
$_SESSION = array();

// 3. Haddii aad isticmaashid buskutka (Cookies) Session-ka, tirtir isna
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Gebi ahaanba burburi Session-ka (Destroy)
session_destroy();

// 5. Dib ugu celi qofka bogga Login-ka
header("Location: login.php");
exit();
?>