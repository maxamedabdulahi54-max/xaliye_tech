<?php 
include 'connection.php'; 

// 1. SETTINGS & FILTERS
$from_date = isset($_POST['from_date']) ? $_POST['from_date'] : date('Y-m-01');
$to_date = isset($_POST['to_date']) ? $_POST['to_date'] : date('Y-m-d');
$active_tab = isset($_POST['report_type']) ? $_POST['report_type'] : 'finance';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Business Intelligence Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
   <style>
    :root { --sidebar-width: 250px; --primary-blue: #0033cc; --glass: rgba(255, 255, 255, 0.9); }
    body { background-color: #f0f2f5; font-family: 'Inter', sans-serif; }
    .main-content { margin-left: var(--sidebar-width); padding: 30px; transition: 0.3s; }
    .report-card { background: white; border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); }
    
    /* Nav Links Hover Effect */
    .nav-pills .nav-link { color: #555; font-weight: 600; border-radius: 12px; margin-right: 10px; padding: 12px 24px; transition: 0.3s; }
    .nav-pills .nav-link:hover { background-color: #e6eeff; color: var(--primary-blue); } /* Mouse-ka marka la dul dhigo */
    .nav-pills .nav-link.active { background: var(--primary-blue); color: white; box-shadow: 0 4px 15px rgba(0,51,204,0.3); }

    .filter-box { background: #ffffff; padding: 25px; border-radius: 20px; margin-bottom: 30px; border: 1px solid #eef0f2; }
    .table thead { background-color: #f8f9fa; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; }

    /* --- TAAS OO AAD DALBATAY: Table Row Hover --- */
    .table tbody tr { transition: 0.2s; cursor: pointer; }
    .table tbody tr:hover { 
        background-color: #f1f4ff !important; /* Midab khafiif ah oo buluug ah */
        color: var(--primary-blue); /* Qoraalka oo buluug noonaya */
        font-weight: 500; /* Qoraalka oo xoogaa dhumuc yeesha */
    }

    /* Print Configuration */
    @media print { 
        .sidebar, .filter-box, .nav-pills, .btn-print, .no-print { display: none !important; }
        .main-content { margin-left: 0; padding: 0; }
        .report-card { box-shadow: none; border: 1px solid #eee; }
        body { background: white; }
    }
    @media (max-width: 992px) { .main-content { margin-left: 0; padding: 15px; } }
</style>
<body>

<?php include_once "sidebar.php"; ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h2 class="fw-bold text-dark mb-1">Analytics Dashboard</h2>
                <p class="text-muted small">Comprehensive business performance reports</p>
            </div>
            <button onclick="window.print()" class="btn btn-dark rounded-pill px-4 shadow-sm btn-print">
                <i class="fas fa-print me-2"></i> Export / Print
            </button>
        </div>

        <div class="filter-box shadow-sm">
            <form method="POST" class="row g-3 align-items-end" id="reportForm">
                <input type="hidden" name="report_type" id="report_type_input" value="<?= $active_tab ?>">
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">Start Date</label>
                    <input type="date" name="from_date" class="form-control border-0 bg-light" value="<?= $from_date ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase">End Date</label>
                    <input type="date" name="to_date" class="form-control border-0 bg-light" value="<?= $to_date ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-2">
                        <i class="fas fa-sync-alt me-2"></i> Generate
                    </button>
                </div>
            </form>
        </div>

        <ul class="nav nav-pills mb-4" id="reportTabList">
            <li class="nav-item">
                <button class="nav-link <?= ($active_tab == 'finance') ? 'active' : '' ?>" onclick="changeTab('finance')">
                    <i class="fas fa-hand-holding-usd me-2"></i> Financial Report
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link <?= ($active_tab == 'customers') ? 'active' : '' ?>" onclick="changeTab('customers')">
                    <i class="fas fa-user-friends me-2"></i> Customer Log
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link <?= ($active_tab == 'inventory') ? 'active' : '' ?>" onclick="changeTab('inventory')">
                    <i class="fas fa-tools me-2"></i> Spare Parts Stock
                </button>
            </li>
        </ul>

        <div class="report-card p-4">
            
            <?php if ($active_tab == 'finance'): ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold m-0">Revenue Summary</h5>
                    <span class="text-muted small">Period: <?= date('M d', strtotime($from_date)) ?> - <?= date('M d, Y', strtotime($to_date)) ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client Name</th>
                                <th>Device Model</th>
                                <th>Deposit Amount</th>
                                <th>Current Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $sql = "SELECT r.*, c.name FROM repairs r JOIN customers c ON r.customer_id = c.id ORDER BY r.id DESC";
                            $stmt = $pdo->query($sql);
                            $total_revenue = 0;
                            while($row = $stmt->fetch()){
                                $total_revenue += $row['deposit'];
                                echo "<tr>
                                    <td class='text-muted'>#{$row['id']}</td>
                                    <td><strong>{$row['name']}</strong></td>
                                    <td>{$row['device_model']}</td>
                                    <td class='text-primary fw-bold'>$".number_format($row['deposit'], 2)."</td>
                                    <td><span class='badge rounded-pill bg-light text-dark border'>{$row['status']}</span></td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="3" class="text-end fw-bold text-uppercase p-3">Total Accumulated Revenue:</td>
                                <td colspan="2" class="fw-bold text-success p-3" style="font-size: 1.25rem;">$<?= number_format($total_revenue, 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            <?php elseif ($active_tab == 'customers'): ?>
                <h5 class="fw-bold mb-4">Customer Engagement Report</h5>
                <div class="table-responsive">
                    <table class="table table-hover border">
                        <thead class="table-dark">
                            <tr>
                                <th>Name</th>
                                <th>Contact Number</th>
                                <th>Device Information</th>
                                <th>Reported Fault</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $stmt = $pdo->query("SELECT r.*, c.name, c.phone FROM repairs r JOIN customers c ON r.customer_id = c.id");
                            while($row = $stmt->fetch()){
                                echo "<tr>
                                    <td><strong>{$row['name']}</strong></td>
                                    <td>{$row['phone']}</td>
                                    <td>{$row['device_model']}</td>
                                    <td class='small text-muted'>{$row['issue_description']}</td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            <?php elseif ($active_tab == 'inventory'): ?>
                <h5 class="fw-bold mb-4">Inventory & Spare Parts Valuation</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Item Description</th>
                                <th class="text-center">Qty in Stock</th>
                                <th>Unit Price</th>
                                <th>Total Valuation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $stmt = $pdo->query("SELECT * FROM inventory");
                            $total_valuation = 0;
                            while($row = $stmt->fetch()){
                                $price = $row['price'] ?? $row['cost'] ?? 0;
                                $qty = $row['quantity'] ?? $row['qty'] ?? 0;
                                $subtotal = $price * $qty;
                                $total_valuation += $subtotal;
                                echo "<tr>
                                    <td><i class='fas fa-box me-2 text-secondary'></i> <strong>{$row['item_name']}</strong></td>
                                    <td class='text-center'><span class='badge bg-primary px-3'>{$qty}</span></td>
                                    <td>$".number_format($price, 2)."</td>
                                    <td class='fw-bold'>$".number_format($subtotal, 2)."</td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                        <tfoot class="table-info">
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Total Stock Value:</td>
                                <td class="fw-bold text-dark">$<?= number_format($total_valuation, 2) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
    function changeTab(tab) {
        document.getElementById('report_type_input').value = tab;
        document.getElementById('reportForm').submit();
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>