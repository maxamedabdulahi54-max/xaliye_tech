<?php 
// 1. Hubi in session-ku bilaaban yahay
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Security: Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include_once "connection.php";

// 3. User Data Preparation
$user_role = isset($_SESSION['role']) ? strtolower($_SESSION['role']) : 'user';
$username = $_SESSION['username'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --xaliye-blue: #0033cc; 
            --xaliye-dark: #001a66;
            --xaliye-green: #33ff33;
            --sidebar-width: 260px;
        }

        body { 
            background-color: #f4f7f6; 
            font-family: 'Inter', sans-serif; 
            margin: 0;
        }

        /* Sidebar Styling */
        .sidebar { 
            width: var(--sidebar-width); 
            background: var(--xaliye-blue); 
            color: white; 
            position: fixed; 
            height: 100vh; 
            z-index: 1200;
            left: 0; top: 0;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }

        /* Sidebar Header */
        .logo-section {
            padding: 25px;
            text-align: center;
            background: var(--xaliye-dark);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .logo-section h4 { 
            font-weight: 800; 
            letter-spacing: 2px;
            margin: 0;
            color: white;
        }

        /* User Profile in Sidebar */
        .user-profile-box {
            padding: 20px;
            background: rgba(255,255,255,0.05);
            display: flex;
            align-items: center;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .user-icon {
            width: 45px;
            height: 45px;
            background: white;
            color: var(--xaliye-blue);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
        }

        /* Navigation Links */
        .nav-menu {
            flex: 1;
            overflow-y: auto;
            padding: 15px 0;
        }

        .nav-link { 
            color: rgba(255,255,255,0.7); 
            padding: 12px 25px; 
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: 0.2s ease;
        }

        .nav-link i { margin-right: 15px; width: 20px; text-align: center; }

        .nav-link:hover { 
            background: rgba(255,255,255,0.1); 
            color: white; 
            padding-left: 30px;
        }

        .nav-link.active { 
            background: white; 
            color: var(--xaliye-blue); 
            font-weight: 700;
            border-radius: 50px 0 0 50px;
            margin-left: 15px;
        }

        .menu-label {
            font-size: 0.7rem;
            color: rgba(255,255,255,0.4);
            padding: 20px 25px 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .admin-tag {
            font-size: 0.65rem;
            background: var(--xaliye-green);
            color: #000;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 800;
        }

        /* Overlay (Marka meel banaan la taabto si uu u laabmo) */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1100;
        }

        /* Mobile Adjustments */
        .mobile-header {
            display: none;
            background: var(--xaliye-blue);
            color: white;
            padding: 15px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        @media (max-width: 992px) {
            .sidebar { left: -260px; }
            .sidebar.open { left: 0; }
            .sidebar.open + .sidebar-overlay { display: block; }
            .mobile-header { display: flex; justify-content: space-between; align-items: center; }
        }

        .logout-btn {
            padding: 20px 25px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

<div class="mobile-header">
    <button class="btn text-white p-0" onclick="toggleSidebar()">
        <i class="fas fa-bars fa-lg"></i>
    </button>
<h6>xaliye mobile repairing</h6>
</div>

<div class="sidebar" id="sidebar">
    <div class="logo-section">
        <h4>XALIYE<span>.</span></h4>
        <small style="color: var(--xaliye-green); font-weight: bold;">MANAGEMENT</small>
    </div>

    <div class="user-profile-box">
        <div class="user-icon">
            <i class="fas fa-user-tie fa-lg"></i>
        </div>
        <div>
            <div class="fw-bold small text-truncate" style="max-width: 140px;">
                <?= htmlspecialchars($username) ?>
            </div>
            <span class="<?= ($user_role == 'admin') ? 'admin-tag' : 'small text-white-50' ?>">
                <?= ($user_role == 'admin') ? 'Admin Access' : 'Staff Member' ?>
            </span>
        </div>
    </div>

    <div class="nav-menu">
        <div class="menu-label">Main Menu</div>
        <a class="nav-link" href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a class="nav-link" href="manage_repair.php"><i class="fas fa-screwdriver-wrench"></i> Repairs</a>
        <a class="nav-link" href="customers.php"><i class="fas fa-users"></i> Customers</a>
        <a class="nav-link" href="new_repair.php"><i class="fas fa-plus-circle"></i> New Order</a>

       
          
            <a class="nav-link" href="finance.php"><i class="fas fa-file-invoice-dollar"></i> Finance</a>
            <a class="nav-link" href="Add_invontery.php"><i class="fas fa-boxes-stacked"></i> Inventory</a>
             <?php if($user_role === 'admin'): ?>
                 
            <a class="nav-link" href="user_management.php"><i class="fas fa-user-shield"></i> Manage Users</a>
        <?php endif; ?>

     
        <a class="nav-link" href="setting.php"><i class="fas fa-gears"></i> Settings</a>
    </div>

    
    
    <div class="logout-btn">
        <a class="nav-link text-danger p-0" href="logout.php">
            <i class="fas fa-right-from-bracket"></i> <b>Logout</b>
        </a>
    </div>
</div>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<script>
    // 1. Sidebar Toggle Logic
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('open');
    }

    // 2. Auto-Highlight Active Menu Link
    document.querySelectorAll('.nav-link').forEach(link => {
        const currentFileName = window.location.pathname.split('/').pop();
        const linkHref = link.getAttribute('href');
        
        if (currentFileName === linkHref) {
            link.classList.add('active');
        }
    });

    // 3. Close Sidebar on Escape Key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            document.getElementById('sidebar').classList.remove('open');
        }
    });
</script>

</body>
</html>