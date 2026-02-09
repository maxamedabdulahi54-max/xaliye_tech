<?php include('connection.php'); ?>
<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xaliye - Hubi Status-ka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --xaliye-blue: #0033cc; --xaliye-green: #00ff00; }
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        
        /* Navbar Style */
        .navbar { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar-brand img { height: 50px; }
        
        /* Sidebar Style */
        .sidebar { height: 100vh; background: white; border-right: 1px solid #eee; position: fixed; padding: 20px; width: 250px; }
        .nav-link { color: #555; font-weight: 500; padding: 12px; border-radius: 8px; margin-bottom: 5px; }
        .nav-link:hover, .nav-link.active { background: var(--xaliye-blue); color: white !important; }
        
        .main-content { margin-left: 260px; padding: 40px; }
        .status-box { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 600px; }
        
        @media (max-width: 768px) { .sidebar { display: none; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <img src="loogo.jpeg" alt="Xaliye Loogo"> </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="order.php">Dalab Cusub</a></li>
                    <li class="nav-item"><a class="nav-link active" href="status.php">Hubi Status</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="sidebar d-none d-md-block">
        <div class="text-center mb-4">
            <img src="logo.png" width="120" alt="Logo">
        </div>
        <nav class="nav flex-column text-center">
            <a class="nav-link" href="order.php"><i class="fas fa-plus-circle me-2"></i> Dalab Cusub</a>
            <a class="nav-link active" href="status.php"><i class="fas fa-search me-2"></i> Hubi Status</a>
            <hr>
            <a class="nav-link" href="#"><i class="fas fa-info-circle me-2"></i> Faahfaahin</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="container">
            <div class="status-box mx-auto text-center">
                <h3 class="fw-bold mb-4" style="color: var(--xaliye-blue);">Hubi Mobile-kaaga</h3>
                <p class="text-muted">Gali lambarkaaga talefanka si aad u aragto halka uu marayo shaqadaadu.</p>
                
                <form method="POST" class="mt-4">
                    <div class="input-group input-group-lg mb-3">
                        <span class="input-group-text bg-white"><i class="fas fa-phone text-muted"></i></span>
                        <input type="text" name="phone" class="form-control" placeholder="61XXXXXXX" required>
                    </div>
                    <button type="submit" name="check" class="btn btn-primary btn-lg w-100 shadow-sm" style="background: var(--xaliye-blue);">
                        Raadi Hadda
                    </button>
                </form>

                <?php
                if (isset($_POST['check'])) {
                    $phone = $_POST['phone'];
                    $stmt = $pdo->prepare("SELECT r.*, c.name FROM repairs r JOIN customers c ON r.customer_id = c.id WHERE c.phone = ? ORDER BY r.id DESC LIMIT 1");
                    $stmt->execute([$phone]);
                    $row = $stmt->fetch();

                    if ($row) {
                        $status = $row['status'];
                        $color = ($status == 'Ready') ? 'success' : (($status == 'In Progress') ? 'info' : 'warning');
                        echo "<div class='mt-5 p-4 border rounded-4 bg-light shadow-sm animate__animated animate__fadeIn'>";
                        echo "<h5 class='mb-1'><b>" . htmlspecialchars($row['name']) . "</b></h5>";
                        echo "<p class='mb-3 text-muted'>" . htmlspecialchars($row['device_model']) . "</p>";
                        echo "<span class='badge rounded-pill bg-$color p-2 px-4' style='font-size: 1rem;'>$status</span>";
                        echo "</div>";
                    } else {
                        echo "<div class='alert alert-danger mt-4 rounded-4'>Waan ka xunnahay, lambarkan wax xog ah kuma lifaaqna!</div>";
                    }
                }
                ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>