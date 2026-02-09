<?php 
session_start(); 
include("connection.php"); 

// Hubi Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_role = strtolower($_SESSION['role'] ?? 'staff');
$username  = trim($_SESSION['username']); 
$msg_title = "";
$msg_body = "";
$show_modal = false;

// 1. UPDATE STATUS LOGIC + AUTOMATIC WHATSAPP
if (isset($_POST['update_status'])) {
    $repair_id = $_POST['repair_id'];
    $new_status = $_POST['status'];
    
    try {
        // Hubi in qofka iska leh shaqadan uu isagu yahay (Security Check for non-admins)
        $check_owner = "SELECT r.id FROM repairs r WHERE r.id = ?";
        if ($user_role !== 'admin') {
            $check_owner .= " AND LOWER(TRIM(r.created_by)) = LOWER(?)";
            $stmt_check = $pdo->prepare($check_owner);
            $stmt_check->execute([$repair_id, $username]);
        } else {
            $stmt_check = $pdo->prepare($check_owner);
            $stmt_check->execute([$repair_id]);
        }

        if ($stmt_check->fetch()) {
            // Update-garee Status-ka
            $stmt = $pdo->prepare("UPDATE repairs SET status = :status WHERE id = :id");
            $stmt->execute(['status' => $new_status, 'id' => $repair_id]);

            // Soo xir xogta WhatsApp-ka
            $stmt_info = $pdo->prepare("SELECT r.device_model, c.name, c.phone FROM repairs r JOIN customers c ON r.customer_id = c.id WHERE r.id = ?");
            $stmt_info->execute([$repair_id]);
            $info = $stmt_info->fetch();

            if ($info) {
                $customer_phone = preg_replace('/[^0-9]/', '', $info['phone']); 
                $name = $info['name'];
                $device = $info['device_model'];

                if (substr($customer_phone, 0, 1) == '0') {
                    $customer_phone = '252' . substr($customer_phone, 1);
                } elseif (strlen($customer_phone) == 9) {
                    $customer_phone = '252' . $customer_phone;
                }

                $text = "";
                if ($new_status == 'In Progress') {
                    $text = "Macmiil $name, shaqadii qalabkaaga ($device) hadda ayaa laguu bilaabay. Mahadsanid.";
                } elseif ($new_status == 'Ready') {
                    $text = "Macmiil $name, qalabkaaga ($device) waa diyaar, fadlan imow xarunta si aad u qaadato.";
                } elseif ($new_status == 'Delivered') {
                    $text = "Macmiil $name, waad ku mahadsantahay doorashadaada Xaliye Mobile Repairing.";
                }

                if ($text != "") {
                    // Ultramsg API Settings
                    $token = "NAGA_SOO_QABO_TOKEN_KAAGA"; 
                    $instance_id = "INSTANCE_ID_GAAGA"; 
                    $data = http_build_query(["token" => $token, "to" => "+" . $customer_phone, "body" => $text]);

                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, "https://api.ultramsg.com/$instance_id/messages/chat");
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_exec($ch);
                    curl_close($ch);
                }

                $msg_title = "Guul!";
                $msg_body = "Status-ka waa la beddelay.";
                $show_modal = true;
            }
        }
    } catch (PDOException $e) {
        $msg_title = "Error!";
        $msg_body = $e->getMessage();
        $show_modal = true;
    }
}

$search = $_GET['search'] ?? '';
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Repair Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 250px; }
        body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
        .main-content { margin-left: var(--sidebar-width); padding: 25px; transition: 0.3s; }
        #statusNotification {
            position: fixed; top: -150px; left: 50%; transform: translateX(-50%);
            z-index: 9999; width: 90%; max-width: 400px; background: white;
            border-radius: 15px; padding: 20px; box-shadow: 0 15px 40px rgba(0,0,0,0.2);
            border-left: 6px solid #25D366; transition: top 0.5s;
        }
        #statusNotification.active { top: 25px; }
        .table-container { background: white; padding: 20px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        @media (max-width: 992px) { .main-content { margin-left: 0; padding: 10px; } }
    </style>
</head>
<body>

<div id="statusNotification">
    <div class="d-flex align-items-center gap-3">
        <div class="text-success"><i class="fab fa-whatsapp fa-2x"></i></div>
        <div>
            <h6 class="fw-bold mb-1"><?= $msg_title ?></h6>
            <p class="small mb-0 text-muted"><?= $msg_body ?></p>
        </div>
        <button class="btn-close ms-auto" onclick="closeNotif()"></button>
    </div>
</div>

<?php include_once "sidebar.php"; ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h3 class="fw-bold mb-0">
                <?= ($user_role == 'admin') ? 'All Repairs (Admin)' : 'My Active Jobs' ?>
            </h3>
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control rounded-pill" placeholder="Search customer..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-primary rounded-pill px-3"><i class="fas fa-search"></i></button>
            </form>
        </div>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Device</th>
                            <th>Status</th>
                            <th>Handled By</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // --- FILTER LOGIC ---
                        $query = "SELECT r.*, c.name, c.phone 
                                  FROM repairs r 
                                  JOIN customers c ON r.customer_id = c.id";
                        
                        $conditions = [];
                        $params = [];

                        // 1. Search condition
                        if (!empty($search)) {
                            $conditions[] = "(c.name LIKE :q OR c.phone LIKE :q)";
                            $params['q'] = "%$search%";
                        }

                        // 2. Role condition (MUHIIM)
                        if ($user_role !== 'admin') {
                            $conditions[] = "LOWER(TRIM(r.created_by)) = LOWER(:uname)";
                            $params['uname'] = $username;
                        }

                        if (count($conditions) > 0) {
                            $query .= " WHERE " . implode(" AND ", $conditions);
                        }

                        $query .= " ORDER BY r.id DESC";
                        
                        $stmt = $pdo->prepare($query);
                        $stmt->execute($params);
                        
                        while ($row = $stmt->fetch()):
                            $badge = ($row['status'] == 'Ready') ? 'bg-success' : (($row['status'] == 'In Progress') ? 'bg-info' : 'bg-warning text-dark');
                        ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row['name']) ?></strong><br>
                                <small class="text-muted"><?= htmlspecialchars($row['phone']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['device_model']) ?></td>
                            <td><span class="badge rounded-pill <?= $badge ?>"><?= $row['status'] ?></span></td>
                            <td><small class="badge bg-light text-dark border"><?= $row['created_by'] ?></small></td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <form method="POST" class="d-flex gap-1">
                                        <input type="hidden" name="repair_id" value="<?= $row['id'] ?>">
                                        <select name="status" class="form-select form-select-sm" style="width: 130px;">
                                            <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
                                            <option value="In Progress" <?= $row['status']=='In Progress'?'selected':'' ?>>In Progress</option>
                                            <option value="Ready" <?= $row['status']=='Ready'?'selected':'' ?>>Ready</option>
                                            <option value="Delivered" <?= $row['status']=='Delivered'?'selected':'' ?>>Delivered</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-sm btn-success shadow-sm">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php if ($stmt->rowCount() == 0): ?>
                    <div class="text-center p-5 text-muted">Shaqooyin adiga kugu magacaaban lama helin.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    function closeNotif() { document.getElementById('statusNotification').classList.remove('active'); }
    <?php if ($show_modal): ?>
        document.getElementById('statusNotification').classList.add('active');
        setTimeout(() => { closeNotif(); }, 5000);
    <?php endif; ?>
</script>
</body>
</html>