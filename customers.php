<?php
include("connection.php");
session_start();

// Hubi Login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_role = strtolower($_SESSION['role'] ?? 'staff');
$username  = trim($_SESSION['username']);

/* =========================
   UPDATE LOGIC (Inventory Sync)
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_customer'])) {
    $id      = $_POST['id'];
    $name    = trim($_POST['name']);
    $phone   = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $device  = trim($_POST['device_model']);
    $problem = trim($_POST['problem_description']); 
    $price   = trim($_POST['price']);

    try {
        $pdo->beginTransaction();

        // 1. Hubi Inventory
        $checkInv = $pdo->prepare("SELECT id, quantity FROM inventory WHERE LOWER(item_name) = LOWER(?) LIMIT 1");
        $checkInv->execute([$problem]);
        $item = $checkInv->fetch();

        if ($item) {
            if ($item['quantity'] > 0) {
                $updateInv = $pdo->prepare("UPDATE inventory SET quantity = quantity - 1 WHERE id = ?");
                $updateInv->execute([$item['id']]);
            } else {
                throw new Exception("Cilad: Kuuma yaallo shaygan store-ka (Stock-gu waa 0).");
            }
        }

        // 2. Update Tables
        $stmt1 = $pdo->prepare("UPDATE customers SET name = ?, phone = ?, address = ? WHERE id = ?");
        $stmt1->execute([$name, $phone, $address, $id]);

        $stmt2 = $pdo->prepare(
            "UPDATE repairs 
             SET device_model = ?, problem_description = ?, price = ?
             WHERE id = (SELECT id FROM (SELECT id FROM repairs WHERE customer_id = ? ORDER BY id DESC LIMIT 1) as t)"
        );
        $stmt2->execute([$device, $problem, $price, $id]);

        $pdo->commit();
        header("Location: customers.php?msg=updated");
        exit;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo "<script>alert('".$e->getMessage()."'); window.location.href='customers.php';</script>";
        exit;
    }
}

/* =========================
   DELETE LOGIC (Admin Only)
========================= */
if (isset($_GET['delete']) && $user_role === 'admin') {
    $id = $_GET['delete'];
    try {
        $pdo->prepare("DELETE FROM repairs WHERE customer_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM customers WHERE id = ?")->execute([$id]);
        header("Location: customers.php?msg=deleted");
        exit;
    } catch (PDOException $e) { echo "Error: " . $e->getMessage(); }
}

$search = $_GET['search'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customers - Xaliye Repair</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        :root { --blue:#0033cc; }
        body { background:#f0f2f5; font-family:'Segoe UI', sans-serif; }
        .main-content { padding:20px; }
        @media(min-width:768px){ .main-content{margin-left:250px;} }
        .table-card { background:#fff; border-radius:15px; border-top:5px solid var(--blue); box-shadow:0 5px 15px rgba(0,0,0,.05); }
        .price-badge{ background:#e8f5e9; color:#2e7d32; padding:4px 8px; border-radius:5px; font-weight:bold; }
        .suggestions-box { position: absolute; z-index: 1055; width: 100%; max-height: 200px; overflow-y: auto; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="no-print"><?php include "sidebar.php"; ?></div>

<div class="main-content no-print">
    <div class="container-fluid">
        <div class="d-flex justify-content-between mb-4">
            <h4><i class="fa fa-users text-primary"></i> 
                <?= ($user_role == 'admin') ? ' Macmiisha' : 'Macmiishayda' ?>
            </h4>
            <form method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Searching..." value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-primary">Search</button>
            </form>
        </div>

        <div class="table-card p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr class="bg-light">
                            <th>ID</th><th>Customer</th><th>Device</th><th>Problem</th><th>Price</th><th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // --- FILTER LOGIC ---
                        // Admin wuxuu arkayaa dhamaan, User-ku wuxuu arkayaa waxuu isagu galiyey kaliya
                        $query = "SELECT c.*, r.device_model, r.problem_description, r.price, r.created_by 
                                  FROM customers c
                                  LEFT JOIN repairs r ON r.id = (SELECT id FROM repairs WHERE customer_id = c.id ORDER BY id DESC LIMIT 1)";
                        
                        $conditions = [];
                        $params = [];

                        // Search Filter
                        if (!empty($search)) {
                            $conditions[] = "(c.name LIKE :search OR c.phone LIKE :search)";
                            $params['search'] = "%$search%";
                        }

                        // User Role Filter
                        if ($user_role !== 'admin') {
                            $conditions[] = "LOWER(TRIM(r.created_by)) = LOWER(:uname)";
                            $params['uname'] = $username;
                        }

                        if (count($conditions) > 0) {
                            $query .= " WHERE " . implode(" AND ", $conditions);
                        }

                        $query .= " ORDER BY c.id DESC";
                        
                        $stmt = $pdo->prepare($query);
                        $stmt->execute($params);
                        $rows = $stmt->fetchAll();

                        foreach ($rows as $row):
                        ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td><strong><?= htmlspecialchars($row['name']) ?></strong><br><small><?= htmlspecialchars($row['phone']) ?></small></td>
                            <td><?= htmlspecialchars($row['device_model']) ?></td>
                            <td><?= htmlspecialchars($row['problem_description']) ?></td>
                            <td><span class="price-badge">$<?= number_format($row['price'],2) ?></span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#edit<?= $row['id'] ?>"><i class="fa fa-edit"></i></button>
                                <?php if ($user_role ==='admin'): ?>
                                    <button onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-sm btn-outline-danger"><i class="fa fa-trash"></i></button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if (count($rows) == 0): ?>
                            <tr><td colspan="6" class="text-center p-4">Ma jirto xog aad adigu gelisay oo la helay.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php foreach ($rows as $row): ?>
<div class="modal fade" id="edit<?= $row['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Order #<?= $row['id'] ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                <div class="mb-2"><label>Customer Name</label><input type="text" name="name" class="form-control" value="<?= htmlspecialchars($row['name']) ?>" required></div>
                <div class="mb-2"><label>Phone</label><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($row['phone']) ?>" required></div>
                <div class="mb-2"><label>Address</label><input type="text" name="address" class="form-control" value="<?= htmlspecialchars($row['address']) ?>" required></div>
                <div class="mb-2"><label>Device Model</label><input type="text" name="device_model" class="form-control" value="<?= htmlspecialchars($row['device_model']) ?>" required></div>
                
                <div class="mb-2 position-relative">
                    <label class="fw-bold text-primary">Problem Description</label>
                    <input type="text" name="problem_description" class="form-control" value="<?= htmlspecialchars($row['problem_description']) ?>" required>
                </div>

                <div class="mb-2"><label class="fw-bold text-success">Price ($)</label><input type="number" step="0.01" name="price" class="form-control" value="<?= $row['price'] ?>" required></div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="update_customer" class="btn btn-primary w-100">Save & Update</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmDelete(id){
    if(confirm('Ma hubtaa inaad tirtirto macmiilkan?')){
        window.location.href='customers.php?delete='+id;
    }
}
</script>
</body>
</html>