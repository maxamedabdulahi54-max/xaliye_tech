<?php 
session_start();
include 'connection.php'; 

// 1. Hubi in qofku soo galay (Login)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// 2. Soo saar xogta user-ka iyo Role-kiisa
$stmt_user = $pdo->prepare("SELECT username, profile_image, role FROM users WHERE id = ?");
$stmt_user->execute([$user_id]);
$current_user = $stmt_user->fetch();

$is_admin = (isset($current_user['role']) && (strtolower($current_user['role']) == 'admin'));

// ==========================================
// STATISTICAL DATA (OPERATIONS)
// ==========================================

// 1. Wadarta guud ee hadda gacanta lagu hayo (Active)
$stmt_total = $pdo->query("SELECT COUNT(*) FROM repairs WHERE status != 'Delivered'");
$total_repairs = $stmt_total->fetchColumn() ?: 0;

// 2. Wixii Pending ah (Wali aan la bilaabin)
$stmt_p = $pdo->query("SELECT COUNT(*) FROM repairs WHERE status = 'Pending'");
$pending_count = $stmt_p->fetchColumn() ?: 0;

// 3. Wixii In Progress ah (Hadda gacanta lagu hayo)
$stmt_pro = $pdo->query("SELECT COUNT(*) FROM repairs WHERE status = 'In Progress'");
$process_count = $stmt_pro->fetchColumn() ?: 0;

// 4. Wixii Ready ah (La dhameeyey laakiin aan la dhiibin)
$stmt_rdy = $pdo->query("SELECT COUNT(*) FROM repairs WHERE status = 'Ready'");
$ready_count = $stmt_rdy->fetchColumn() ?: 0;

// ==========================================
// INCOME ANALYTICS (ONLY FOR ADMIN)
// ==========================================
$daily_income = 0; $monthly_income = 0; $yearly_income = 0;

if ($is_admin) {
    // Dakhliga Maanta
    $today = date('Y-m-d');
    $stmt_daily = $pdo->prepare("SELECT SUM(deposit + COALESCE(balance_amount, 0)) FROM repairs WHERE DATE(created_at) = :today");
    $stmt_daily->execute(['today' => $today]);
    $daily_income = $stmt_daily->fetchColumn() ?: 0;

    // Dakhliga Bishan
    $month = date('Y-m');
    $stmt_month = $pdo->prepare("SELECT SUM(deposit + COALESCE(balance_amount, 0)) FROM repairs WHERE DATE_FORMAT(created_at, '%Y-%m') = :month");
    $stmt_month->execute(['month' => $month]);
    $monthly_income = $stmt_month->fetchColumn() ?: 0;

    // Dakhliga Sanadkan
    $year = date('Y');
    $stmt_year = $pdo->prepare("SELECT SUM(deposit + COALESCE(balance_amount, 0)) FROM repairs WHERE YEAR(created_at) = :year");
    $stmt_year->execute(['year' => $year]);
    $yearly_income = $stmt_year->fetchColumn() ?: 0;
}
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-gradient: linear-gradient(135deg, #0033cc, #0055ff);
            --success-gradient: linear-gradient(135deg, #28a745, #34ce57);
            --warning-gradient: linear-gradient(135deg, #f39c12, #f1c40f);
            --info-gradient: linear-gradient(135deg, #17a2b8, #1fc8e3);
            --dark-gradient: linear-gradient(135deg, #2c3e50, #414345);
        }

        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; overflow-x: hidden; }
        .main-content { margin-left: var(--sidebar-width); padding: 30px; transition: 0.3s; }

        .card-stat { 
            border: none; border-radius: 20px; color: white; padding: 25px;
            position: relative; overflow: hidden; box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease; height: 100%;
        }
        .card-stat:hover { transform: translateY(-7px); }
        .card-stat i.box-icon {
            position: absolute; right: -10px; bottom: -10px;
            font-size: 4rem; opacity: 0.2;
        }
        .stat-label { font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; }
        .stat-value { font-size: 1.8rem; font-weight: 800; margin: 8px 0; }
        
        .profile-nav-img {
            width: 45px; height: 45px; object-fit: cover; border-radius: 50%;
            border: 2px solid #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .recent-table-card { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 5px 25px rgba(0,0,0,0.03); border: none; }
        .table thead th { background-color: #f8f9fa; border-top: none; font-weight: 600; color: #555; }

        @media (max-width: 992px) { .main-content { margin-left: 0; padding: 15px; } }
    </style>
</head>
<body>

<?php include_once "sidebar.php"; ?>

<div class="main-content">
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold mb-1 text-dark">Business Overview</h3>
                <p class="text-muted small mb-0"><i class="far fa-calendar-alt me-1"></i> <?php echo date('l, d F Y'); ?></p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <h6 class="mb-0 fw-bold"><?= htmlspecialchars($current_user['username']) ?></h6>
                    <span class="badge bg-primary-subtle text-primary rounded-pill small"><?= $is_admin ? 'Administrator' : 'Staff' ?></span>
                </div>
                <a href="setting.php">
                    <?php $avatar = (!empty($current_user['profile_image'])) ? 'uploads/'.$current_user['profile_image'] : 'https://ui-avatars.com/api/?name='.$current_user['username'].'&background=0033cc&color=fff'; ?>
                    <img src="<?= $avatar ?>" class="profile-nav-img" alt="Profile">
                </a>
            </div>
        </div>

        <?php if ($is_admin): ?>
        <h6 class="fw-bold mb-3 text-muted small text-uppercase"><i class="fas fa-coins me-2 text-primary"></i> Income Analytics</h6>
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card card-stat" style="background: var(--success-gradient);">
                    <div class="stat-label">Daily Income</div>
                    <div class="stat-value">$<?= number_format($daily_income, 2); ?></div>
                    <p class="mb-0 small opacity-75">Today's total earnings</p>
                    <i class="fas fa-money-bill-wave box-icon"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat" style="background: var(--primary-gradient);">
                    <div class="stat-label">Monthly Income</div>
                    <div class="stat-value">$<?= number_format($monthly_income, 2); ?></div>
                    <p class="mb-0 small opacity-75">Earnings in <?= date('F') ?></p>
                    <i class="fas fa-chart-pie box-icon"></i>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-stat" style="background: var(--dark-gradient);">
                    <div class="stat-label">Yearly Income</div>
                    <div class="stat-value">$<?= number_format($yearly_income, 2); ?></div>
                    <p class="mb-0 small opacity-75">Revenue for <?= date('Y') ?></p>
                    <i class="fas fa-vault box-icon"></i>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <h6 class="fw-bold mb-3 text-muted small text-uppercase"><i class="fas fa-toolbox me-2 text-primary"></i> Service Status</h6>
        <div class="row g-4 mb-5">
            <div class="col-6 col-md-3">
                <div class="card card-stat bg-white text-dark border">
                    <div class="stat-label text-muted">Active Cases</div>
                    <div class="stat-value text-primary"><?= $total_repairs ?></div>
                    <p class="mb-0 small text-muted">Total in system</p>
                    <i class="fas fa-mobile-screen box-icon text-primary" style="opacity: 0.1;"></i>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stat" style="background: var(--warning-gradient);">
                    <div class="stat-label">Pending</div>
                    <div class="stat-value"><?= $pending_count ?></div>
                    <p class="mb-0 small opacity-75">Waiting to start</p>
                    <i class="fas fa-hourglass-half box-icon"></i>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stat" style="background: var(--info-gradient);">
                    <div class="stat-label">Processing</div>
                    <div class="stat-value"><?= $process_count ?></div>
                    <p class="mb-0 small opacity-75">Under repair</p>
                    <i class="fas fa-sync fa-spin box-icon"></i>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card card-stat" style="background: var(--success-gradient);">
                    <div class="stat-label">Ready</div>
                    <div class="stat-value"><?= $ready_count ?></div>
                    <p class="mb-0 small opacity-75">Completed</p>
                    <i class="fas fa-check-circle box-icon"></i>
                </div>
            </div>
        </div>

        <div class="card recent-table-card border-0">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0 text-dark">Recent Activity</h5>
                <a href="manage_repair.php" class="btn btn-sm btn-outline-primary rounded-pill px-4">View All Repairs</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Device Model</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $stmt = $pdo->query("SELECT r.id, r.device_model, r.status, c.name 
                                            FROM repairs r 
                                            JOIN customers c ON r.customer_id = c.id 
                                            ORDER BY r.id DESC LIMIT 5");
                        while ($row = $stmt->fetch()):
                            // Habaynta midabka badjiga
                            $status = $row['status'];
                            $badge_class = 'bg-warning text-dark';
                            if($status == 'Ready') $badge_class = 'bg-success';
                            if($status == 'In Progress') $badge_class = 'bg-info';
                            if($status == 'Delivered') $badge_class = 'bg-primary';
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-3" style="width: 35px; height: 35px;">
                                        <i class="fas fa-user text-muted small"></i>
                                    </div>
                                    <span class="fw-bold"><?= htmlspecialchars($row['name']) ?></span>
                                </div>
                            </td>
                            <td><span class="text-muted small"><?= htmlspecialchars($row['device_model']) ?></span></td>
                            <td><span class="badge rounded-pill <?= $badge_class ?>"><?= $status ?></span></td>
                            <td class="text-end">
                                <a href="manage_repair.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light border rounded-pill">
                                    <i class="fas fa-eye text-primary me-1"></i> View
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>