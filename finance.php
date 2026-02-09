<?php 
// 1. Connection & Session
include("connection.php"); 
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_role = strtolower($_SESSION['role'] ?? 'staff'); 
$username  = trim($_SESSION['username']); 

$revenue = 0;
$total_loss = 0; 
$net_income = 0; 
$repairs = [];
$start_date = $_GET['start_date'] ?? '';
$end_date   = $_GET['end_date'] ?? '';

try {
    // SQL: Waxaan ku daray logic-ga lagu kala saarayo problem_description si loogu xiro inventory-ga
    // Waxaan isticmaalay 'REPLACE' si looga saaro "Spare: " horgalaha haddii aad ku darto marka aad keydinayso
    $sql = "SELECT r.*, c.name AS customer_name, inv.buying_price 
            FROM repairs r 
            JOIN customers c ON r.customer_id = c.id
            LEFT JOIN inventory inv ON 
                LOWER(TRIM(REPLACE(r.problem_description, 'Spare: ', ''))) = LOWER(TRIM(inv.item_name))";
    
    $params = [];

    if ($user_role !== 'admin') {
        $sql .= " WHERE LOWER(TRIM(r.created_by)) = LOWER(:uname)";
        $params['uname'] = $username;
    } else {
        $sql .= " WHERE 1=1";
    }

    if (!empty($start_date) && !empty($end_date)) {
        $sql .= " AND r.created_at BETWEEN :start AND :end";
        $params['start'] = $start_date . " 00:00:00";
        $params['end'] = $end_date . " 23:59:59";
    }

    $sql .= " ORDER BY r.id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $repairs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // XISAABINTA LACAGTA (LOGIC)
    foreach ($repairs as $key => $r) {
        // 1. Lacagta macaamilka laga qaaday (Revenue)
        $gross_price = (!empty($r['price']) && $r['price'] > 0) 
                      ? (float)$r['price'] 
                      : (float)($r['deposit'] + ($r['balance_amount'] ?? 0));
        
        // 2. Qiimaha spare-ka (Loss/Cost)
        $spare_cost = (float)($r['buying_price'] ?? 0);

        // 3. Net per Item (Faa'iidada hal item ka soo baxday)
        // Haddii uu spare yahay, halkan ayaa laga gooynayaa
        $net_per_item = $gross_price - $spare_cost;

        $repairs[$key]['final_earned'] = $gross_price;
        $repairs[$key]['spare_cost'] = $spare_cost;
        $repairs[$key]['profit_per_item'] = $net_per_item;

        $revenue += $gross_price;
        $total_loss += $spare_cost;
        $net_income += $net_per_item;
    }

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finance - Comprehensive Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f4f7f9; font-family: 'Inter', sans-serif; }
        .main-content { margin-left: 260px; padding: 40px; transition: all 0.3s; }
        .card-custom { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .bg-revenue { background: linear-gradient(135deg, #1e58ff 0%, #133aab 100%); color: white; }
        .bg-loss { background: linear-gradient(135deg, #ff4b2b 0%, #ff416c 100%); color: white; }
        .bg-net { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
        @media (max-width: 992px) { .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main-content">
    <div class="container-fluid">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Financial Report</h2>
            <button onclick="window.print()" class="btn btn-dark shadow-sm"><i class="fas fa-print me-2"></i> Print Report</button>
        </div>

        <div class="row g-3 mb-4 text-center">
            <div class="col-md-4">
                <div class="card card-custom bg-revenue p-4 shadow">
                    <small class="text-uppercase fw-bold opacity-75">Gross Revenue (Macaamilka)</small>
                    <h2 class="fw-bold mt-2">$<?= number_format($revenue, 2) ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom bg-loss p-4 shadow">
                    <small class="text-uppercase fw-bold opacity-75">Spare Costs (Khasaaraha)</small>
                    <h2 class="fw-bold mt-2">$<?= number_format($total_loss, 2) ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom bg-net p-4 shadow">
                    <small class="text-uppercase fw-bold opacity-75">Net Income (Faa'iido Saafi)</small>
                    <h2 class="fw-bold mt-2">$<?= number_format($net_income, 2) ?></h2>
                </div>
            </div>
        </div>

        <div class="card card-custom shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-dark">Transaction Breakdowns</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Description</th>
                            <th>Total Charged</th>
                            <th>Spare Cost</th>
                            <th>Net Profit</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($repairs as $r): ?>
                        <tr>
                            <td><small><?= date('d M Y', strtotime($r['created_at'])) ?></small></td>
                            <td class="fw-bold"><?= htmlspecialchars($r['customer_name']) ?></td>
                            <td class="small"><?= htmlspecialchars($r['problem_description']) ?></td>
                            <td class="text-primary fw-bold">$<?= number_format($r['final_earned'], 2) ?></td>
                            <td class="text-danger">$<?= number_format($r['spare_cost'], 2) ?></td>
                            <td class="text-success fw-bold">$<?= number_format($r['profit_per_item'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($repairs)): ?>
                            <tr><td colspan="6" class="p-5 text-muted">No records found for the selected criteria.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>
</body>
</html>