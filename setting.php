<?php 
session_start();
include 'connection.php'; 

// 1. Hubi in qofku soo galay (Login)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$msg = "";

// --- DHAYMANTIGA FARIIMAHA (ALERTS) ---
if (isset($_GET['success'])) {
    $msg = "<div class='alert alert-success border-0 shadow-sm animate__animated animate__fadeIn'>
                <i class='fas fa-check-circle me-2'></i> " . htmlspecialchars($_GET['success']) . "
            </div>";
}
if (isset($_GET['error'])) {
    $msg = "<div class='alert alert-danger border-0 shadow-sm animate__animated animate__shakeX'>
                <i class='fas fa-exclamation-circle me-2'></i> " . htmlspecialchars($_GET['error']) . "
            </div>";
}

// 2. SOO SAAR XOGTA USER-KA (FETCH DATA)
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 3. UPDATE LOGIC (SAVE CHANGES)
if (isset($_POST['update_settings'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    
    $image_name = $user['profile_image']; 
    if (!empty($_FILES['profile_image']['name'])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        
        $image_name = time() . "_" . $_FILES['profile_image']['name'];
        move_uploaded_file($_FILES['profile_image']['tmp_name'], $target_dir . $image_name);
    }

    $update = $pdo->prepare("UPDATE users SET username = ?, email = ?, profile_image = ? WHERE id = ?");
    if ($update->execute([$username, $email, $image_name, $user_id])) {
        $_SESSION['username'] = $username; 
        header("Location: setting.php?success=Profile-kaaga waa la cusboonaysiiyey!");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Account Settings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root { --sidebar-width: 260px; --primary-blue: #0033cc; }
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        .main-content { margin-left: var(--sidebar-width); padding: 40px; }
        .settings-card { background: white; border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .profile-img-container { width: 120px; height: 120px; position: relative; margin: 0 auto; }
        .profile-img-container img { width: 100%; height: 100%; object-fit: cover; border: 4px solid #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .nav-settings .nav-link { color: #555; padding: 12px 20px; border-radius: 12px; margin-bottom: 8px; transition: 0.3s; cursor: pointer; }
        .nav-settings .nav-link.active { background: var(--primary-blue); color: white; }
        .form-label { font-weight: 700; font-size: 0.8rem; color: #444; letter-spacing: 0.5px; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #eee; background: #fbfbfb; }
        @media (max-width: 992px) { .main-content { margin-left: 0; padding: 20px; } }
    </style>
</head>
<body>

<?php include_once "sidebar.php"; ?>

<div class="main-content">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-extrabold text-dark m-0">Account Settings</h3>
            <span class="badge bg-light text-dark border p-2 px-3 rounded-pill">User ID: #<?= $user['id'] ?></span>
        </div>
        
        <?= $msg ?>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="settings-card p-4 text-center">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="profile-img-container mb-3">
                            <?php 
                                $avatar = (!empty($user['profile_image'])) ? 'uploads/'.$user['profile_image'] : 'https://ui-avatars.com/api/?name='.$user['username'].'&background=0033cc&color=fff';
                            ?>
                            <img src="<?= $avatar ?>" class="rounded-circle" id="previewImg" alt="Profile">
                            <label for="imgUpload" class="btn btn-sm btn-primary position-absolute bottom-0 end-0 rounded-circle shadow">
                                <i class="fas fa-camera"></i>
                            </label>
                            <input type="file" id="imgUpload" name="profile_image" hidden onchange="previewFile(this)">
                        </div>
                        <h5 class="fw-bold mb-0"><?= htmlspecialchars($user['username']) ?></h5>
                        <p class="text-muted small"><?= htmlspecialchars($user['email']) ?></p>
                        
                        <hr class="my-4 opacity-50">
                        
                        <nav class="nav flex-column nav-settings text-start">
                            <a class="nav-link active" id="pill-general" data-bs-toggle="pill" data-bs-target="#general">
                                <i class="fas fa-user-edit me-3"></i>Personal Info
                            </a>
                            <a class="nav-link" id="pill-security" data-bs-toggle="pill" data-bs-target="#security">
                                <i class="fas fa-lock me-3"></i>Password & Security
                            </a>
                        </nav>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="general">
                        <div class="settings-card p-4">
                            <h6 class="fw-bold text-uppercase mb-4 text-primary" style="letter-spacing: 1px;">Personal Information</h6>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Full Name</label>
                                        <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email Address</label>
                                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label">Account Created</label>
                                        <input type="text" class="form-control bg-light" value="<?= $user['created_at'] ?>" readonly>
                                    </div>
                                    <div class="col-12 text-end">
                                        <button type="submit" name="update_settings" class="btn btn-primary px-5 rounded-pill fw-bold shadow">Save Changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="security">
                        <div class="settings-card p-4">
                            <h6 class="fw-bold text-uppercase mb-4 text-danger">Change Password</h6>
                            <form method="POST" action="update_password.php">
                                <div class="mb-3">
                                    <label class="form-label">New Password</label>
                                    <input type="password" name="new_pass" class="form-control" placeholder="At least 6 characters" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label">Confirm New Password</label>
                                    <input type="password" name="confirm_pass" class="form-control" placeholder="Repeat password." required>
                                </div>
                                <button type="submit" class="btn btn-dark w-100 rounded-pill shadow-sm">Update Password</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // Live Preview for Image
    function previewFile(input) {
        var file = input.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function() {
                $("#previewImg").attr("src", reader.result);
            }
            reader.readAsDataURL(file);
        }
    }
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>