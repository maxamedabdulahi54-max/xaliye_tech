<?php
session_start();
include 'connection.php';

// Hubi in qofka soo galaya uu yahay Admin (Tani waa muhiim!)
// if ($_SESSION['role'] !== 'admin') { header("Location: login.php"); exit(); }

// 1. Marka Admin-ku riixo 'Approve'
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_panel.php?msg=User Approved");
    exit();
}

// 2. Marka Admin-ku riixo 'Reject'
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    $stmt = $pdo->prepare("UPDATE users SET status = 'rejected' WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_panel.php?msg=User Rejected");
    exit();
}

// 3. Soo saar dadka Pending-ka ah (Kuwa sugaya)
$stmt = $pdo->query("SELECT * FROM users WHERE status = 'pending' ORDER BY id DESC");
$pending_users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Xaliye Approval</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f4f7f6; font-family: 'Inter', sans-serif; }
        .sidebar { background: #000a2e; min-height: 100vh; color: white; padding: 20px; }
        .main-content { padding: 40px; }
        .card-custom { border-radius: 15px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .table thead { background: #0033cc; color: white; }
        .badge-pending { background: #fff3cd; color: #856404; padding: 5px 10px; border-radius: 5px; }
        .btn-approve { background: #28a745; color: white; border: none; padding: 5px 15px; border-radius: 8px; }
        .btn-reject { background: #dc3545; color: white; border: none; padding: 5px 15px; border-radius: 8px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar d-none d-md-block">
            <h4 class="fw-bold text-center mb-5">Xaliye<span> Admin</span></h4>
            <a href="#" class="text-white d-block mb-3 text-decoration-none"><i class="fas fa-users me-2"></i> Users Pending</a>
            <a href="login.php" class="text-white d-block mb-3 text-decoration-none"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </div>

        <div class="col-md-10 main-content">
            <h3 class="fw-bold mb-4 text-dark">User Approval Requests</h3>

            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-success border-0 shadow-sm"><?= $_GET['msg'] ?></div>
            <?php endif; ?>

            <div class="card card-custom p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Verification</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($pending_users) > 0): ?>
                                <?php foreach ($pending_users as $user): ?>
                                    <tr>
                                        <td><strong><?= $user['username'] ?></strong></td>
                                        <td><?= $user['email'] ?></td>
                                        <td>
                                            <?php if($user['is_verified']): ?>
                                                <span class="text-success small"><i class="fas fa-check-circle"></i> Verified</span>
                                            <?php else: ?>
                                                <span class="text-muted small"><i class="fas fa-clock"></i> Not Verified</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge-pending">Pending Approval</span></td>
                                        <td>
                                            <a href="admin_panel.php?approve=<?= $user['id'] ?>" class="btn-approve text-decoration-none me-2">
                                                <i class="fas fa-check"></i> Approve
                                            </a>
                                            <a href="admin_panel.php?reject=<?= $user['id'] ?>" onclick="return confirm('Are you sure?')" class="btn-reject text-decoration-none">
                                                <i class="fas fa-times"></i> Reject
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">No pending requests found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>