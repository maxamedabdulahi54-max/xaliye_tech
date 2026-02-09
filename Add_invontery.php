<?php 
include("connection.php"); 
session_start();

// 1. LOGIC: ADD / UPDATE / EDIT
$showSuccess = false;
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // A. EDIT LOGIC
    if (isset($_POST['edit_item'])) {
        $id = $_POST['item_id'];
        $name = trim($_POST['item_name']);
        $buying_price = (float)$_POST['buying_price']; // Khaanadda cusub
        $qty = (int)$_POST['quantity'];
        $price = (float)$_POST['price_per_unit'];

        $stmt = $pdo->prepare("UPDATE inventory SET item_name = ?, buying_price = ?, quantity = ?, price_per_unit = ? WHERE id = ?");
        $stmt->execute([$name, $buying_price, $qty, $price, $id]);
        $msg = "Item updated successfully!";
        $showSuccess = true;
    }

    // B. ADD LOGIC
    if (isset($_POST['add_item'])) {
        $name = trim($_POST['item_name']);
        $buying_price = (float)$_POST['buying_price']; // Khaanadda cusub
        $qty = (int)$_POST['quantity'];
        $price = (float)$_POST['price_per_unit'];

        $check = $pdo->prepare("SELECT id, quantity FROM inventory WHERE item_name = ?");
        $check->execute([$name]);
        $existingItem = $check->fetch();

        if ($existingItem) {
            $newQty = $existingItem['quantity'] + $qty;
            $pdo->prepare("UPDATE inventory SET quantity = ?, buying_price = ?, price_per_unit = ? WHERE id = ?")
                ->execute([$newQty, $buying_price, $price, $existingItem['id']]);
            $msg = "Quantity for '$name' has been increased!";
        } else {
            $pdo->prepare("INSERT INTO inventory (item_name, buying_price, quantity, price_per_unit) VALUES (?, ?, ?, ?)")
                ->execute([$name, $buying_price, $qty, $price]);
            $msg = "New item registered successfully!";
        }
        $showSuccess = true;
    }
}

// 2. DELETE LOGIC 
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $pdo->prepare("DELETE FROM inventory WHERE id = ?")->execute([$id]);
    echo "<script>window.location.href='Add_invontery.php?deleted=1';</script>";
    exit();
}

// 3. STATS
$total_units = $pdo->query("SELECT SUM(quantity) FROM inventory")->fetchColumn() ?: 0;
$inventory_value = $pdo->query("SELECT SUM(quantity * buying_price) FROM inventory")->fetchColumn() ?: 0; // Halkan waxaan u beddelay buying_price
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .main-wrapper { margin-left: 250px; padding: 30px; transition: 0.3s; }
        .stat-card { background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table-container { background: white; border-radius: 15px; padding: 20px; }


/* 📱 MOBILE FIXES ONLY */
@media (max-width: 768px) {

    .main-wrapper {
        margin-left: 0;          /* sidebar-ka ha saameyn mobile */
        padding: 15px;
    }

    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 10px;
        align-items: flex-start !important;
    }

    .table-container {
        padding: 10px;
        overflow-x: auto;        /* table scroll ha yeesho */
    }

    table {
        min-width: 700px;        /* si columns u kala bixin */
    }

    .stat-card {
        padding: 15px;
    }

    .modal-dialog {
        margin: 10px;
    }

    .modal-content {
        border-radius: 12px;
    }
}



    </style>
</head>
<body>

<?php include_once "sidebar.php"; ?>

<div class="main-wrapper">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Inventory Control</h4>
            <button class="btn btn-primary rounded-pill shadow" data-bs-toggle="modal" data-bs-target="#addItemModal">
                <i class="fas fa-plus-circle"></i> Add New Item
            </button>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="stat-card p-3 border-start border-primary border-5">
                    <small class="text-muted fw-bold">TOTAL STOCK UNITS</small>
                    <h4 class="fw-bold mb-0"><?= number_format($total_units) ?></h4>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card p-3 border-start border-success border-5">
                    <small class="text-muted fw-bold">TOTAL CAPITAL (Investment)</small>
                    <h4 class="fw-bold mb-0 text-success">$<?= number_format($inventory_value, 2) ?></h4>
                </div>
            </div>
        </div>

        <div class="table-container shadow-sm">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="small text-muted">
                        <th>PRODUCT NAME</th>
                        <th>BUYING PRICE (Cost)</th>
                        <th>SELLING PRICE</th>
                        <th>STOCK</th>
                        <th class="text-center">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM inventory ORDER BY id DESC");
                    while($row = $stmt->fetch()):
                    ?>
                    <tr>
                        <td class="fw-bold"><?= htmlspecialchars($row['item_name']) ?></td>
                        <td class="text-danger fw-bold">$<?= number_format($row['buying_price'], 2) ?></td>
                        <td class="text-success fw-bold">$<?= number_format($row['price_per_unit'], 2) ?></td>
                        <td><span class="badge bg-secondary"><?= $row['quantity'] ?> Units</span></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-light" onclick='openEditModal(<?= json_encode($row) ?>)'>
                                <i class="fas fa-edit text-primary"></i>
                            </button>
                            <button onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-sm btn-light">
                                <i class="fas fa-trash-alt text-danger"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0" style="border-radius: 15px;">
            <div class="modal-header">
                <h5 class="fw-bold">Add New Spare Part</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="small fw-bold">Product Name</label>
                        <input type="text" name="item_name" class="form-control" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="small fw-bold text-danger">Buying Price (Cost $)</label>
                            <input type="number" step="0.01" name="buying_price" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold text-success">Selling Price ($)</label>
                            <input type="number" step="0.01" name="price_per_unit" class="form-control" required>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="small fw-bold">Quantity</label>
                            <input type="number" name="quantity" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="add_item" class="btn btn-primary w-100 py-2 fw-bold">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0" style="border-radius: 15px;">
            <div class="modal-header">
                <h5 class="fw-bold">Update Spare Part</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="item_id" id="edit_id">
                    <div class="mb-3">
                        <label class="small fw-bold">Product Name</label>
                        <input type="text" name="item_name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="small fw-bold text-danger">Buying Price (Cost $)</label>
                            <input type="number" step="0.01" name="buying_price" id="edit_buying_price" class="form-control" required>
                        </div>
                        <div class="col-6">
                            <label class="small fw-bold text-success">Selling Price ($)</label>
                            <input type="number" step="0.01" name="price_per_unit" id="edit_price" class="form-control" required>
                        </div>
                        <div class="col-12 mt-2">
                            <label class="small fw-bold">Quantity</label>
                            <input type="number" name="quantity" id="edit_qty" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="edit_item" class="btn btn-success w-100 py-2 fw-bold">Update Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditModal(item) {
    document.getElementById('edit_id').value = item.id;
    document.getElementById('edit_name').value = item.item_name;
    document.getElementById('edit_buying_price').value = item.buying_price;
    document.getElementById('edit_qty').value = item.quantity;
    document.getElementById('edit_price').value = item.price_per_unit;
    new bootstrap.Modal(document.getElementById('editItemModal')).show();
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Ma hubtaa?',
        text: "Alaabtan si joogto ah ayaa loo tirtiri doonaa!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Haa, tirtir!'
    }).then((result) => {
        if (result.isConfirmed) { window.location.href = 'Add_invontery.php?delete=' + id; }
    })
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>