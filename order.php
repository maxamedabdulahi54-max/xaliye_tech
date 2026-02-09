<?php
include('connection.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name']; $phone = $_POST['phone'];
    $device = $_POST['device']; $problem = $_POST['problem'];

    try {
        $pdo->beginTransaction();
        $stmt_c = $pdo->prepare("INSERT INTO customers (name, phone) VALUES (?, ?) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)");
        $stmt_c->execute([$name, $phone]);
        $customer_id = $pdo->lastInsertId();

        $stmt_r = $pdo->prepare("INSERT INTO repairs (customer_id, device_model, problem_description, status) VALUES (?, ?, ?, 'Pending')");
        $stmt_r->execute([$customer_id, $device, $problem]);
        $pdo->commit();
        $success = "Mahadsanid! Dalabkaaga waa la helay, dhakhso ayaan kugu soo jawaabaynaa.";
    } catch (Exception $e) { $pdo->rollBack(); $error = "Cilad ayaa dhacday!"; }
}
?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Dalab Cusub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --xaliye-blue: #0033cc; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .sidebar { height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; padding: 20px; width: 250px; }
        .nav-link { color: #555; padding: 12px; border-radius: 8px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background: var(--xaliye-blue); color: white !important; }
        .main-content { margin-left: 260px; padding: 40px; }
        .form-card { background: white; padding: 35px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        @media (max-width: 768px) { .sidebar { display: none; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><img src="loogo.jpeg" height="50"></a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="order.php">Dalab Cusub</a></li>
                    <li class="nav-item"><a class="nav-link" href="status.php">Hubi Status</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="sidebar d-none d-md-block">
        <nav class="nav flex-column text-center">
            <img src="logo.png" class="mb-4 mx-auto" width="120">
            <a class="nav-link active" href="order.php"><i class="fas fa-plus-circle me-2"></i> Dalab Cusub</a>
            <a class="nav-link" href="status.php"><i class="fas fa-search me-2"></i> Hubi Status</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="form-card mx-auto" style="max-width: 700px;">
            <h2 class="fw-bold mb-4" style="color: var(--xaliye-blue);">Dhiibo Dalab Cusub</h2>
            <?php if(isset($success)) echo "<div class='alert alert-success border-0 rounded-4 shadow-sm'>$success</div>"; ?>
            
            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Magacaaga</label>
                        <input type="text" name="name" class="form-control" placeholder="Magaca oo saddexan" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Talefanka</label>
                        <input type="text" name="phone" class="form-control" placeholder="061xxxxxxx" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Nooca Mobile-ka</label>
                    <input type="text" name="device" class="form-control" placeholder="Tusaale: Samsung S21 Ultra" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Ciladda jirta</label>
                    <textarea name="problem" class="form-control" rows="4" placeholder="Si kooban noogu sharax waxa ka xumaaday..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100 mt-3" style="background: var(--xaliye-blue);">Dir Dalabka</button>
            </form>
        </div>
    </div>

</body>
</html>