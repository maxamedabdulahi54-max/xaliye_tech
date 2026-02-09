<?php
include("connection.php");
// Waxaa fiican inaad marwalba bilowdo session haddii aad u baahato mustaqbalka
session_start(); 

/* =========================
   ADD USER
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {

    $full_name = trim($_POST['full_name']);
    $username  = trim($_POST['username']);
    $role      = $_POST['role'];
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Hubi username duplication
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute([$username]);

    if ($check->rowCount() > 0) {
        $error = "Username-kan horay ayaa loo isticmaalay!";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO users (full_name, username, password, role, created_at)
             VALUES (?, ?, ?, ?, NOW())"
        );
        $stmt->execute([$full_name, $username, $password, $role]);
        // Halkan hubi in magaca faylkaaga uu yahay user_management.php
        header("Location: user_management.php?msg=" . urlencode("User si guul ah ayaa loo daray"));
        exit;
    }
}

/* =========================
   DELETE USER
========================= */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: user_management.php?msg=" . urlencode("User waa la tirtiray"));
    exit;
}

/* =========================
   FETCH USERS
========================= */
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

/* =========================
   FETCH USERS
========================= */
$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">
            <i class="fas fa-users-cog me-2"></i> User Management
        </h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fas fa-user-plus me-1"></i> User Cusub
        </button>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['msg']); ?></div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?= $error; ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Magaca</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Taariikh</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['full_name']); ?></td>
                        <td>@<?= htmlspecialchars($user['username']); ?></td>
                        <td>
                            <span class="badge <?= $user['role'] === 'Admin' ? 'bg-danger' : 'bg-info'; ?>">
                                <?= $user['role']; ?>
                            </span>
                        </td>
                        <td><?= date("d M Y", strtotime($user['created_at'])); ?></td>
                        <td class="text-end">
                            <a href="?delete=<?= $user['id']; ?>"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Ma hubtaa in aad tirtirayso?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($users) === 0): ?>
                    <tr>
                        <td colspan="5" class="text-center py-4">User ma jiro</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- =========================
     ADD USER MODAL
========================= -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User Cusub</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Magaca Buuxa</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="Admin">Admin</option>
                        <option value="Staff">Staff</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Xir</button>
                <button type="submit" name="add_user" class="btn btn-primary">Keydi</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
