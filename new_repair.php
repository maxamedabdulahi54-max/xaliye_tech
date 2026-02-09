<?php
session_start();
include("connection.php");

// 1. Hubi in qofku login yahay
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['customer_name'])) {
    $c_name              = trim($_POST['customer_name']); 
    $customer_phone      = trim($_POST['customer_phone']); 
    $device_model        = trim($_POST['device_model']);
    $serial_number       = trim($_POST['serial_number']);
    $issue_description   = trim($_POST['issue']); 
    $cost                = (float)$_POST['cost'];
    $deposit             = (float)$_POST['deposit'];
    $job_type            = $_POST['job_type']; // 'spare' ama 'service'
    $balance_amount      = $cost - $deposit;
    $status              = 'Pending';
    
    $created_by          = $_SESSION['username']; 
    $created_by_id       = $_SESSION['user_id'];

    try {
        $pdo->beginTransaction();

        // A. Hubi ama ku dar macmiilka
        $checkCust = $pdo->prepare("SELECT id FROM customers WHERE phone = ? LIMIT 1");
        $checkCust->execute([$customer_phone]);
        $custRow = $checkCust->fetch();

        if ($custRow) {
            $customer_id = $custRow['id'];
        } else {
            $insCust = $pdo->prepare("INSERT INTO customers (name, phone) VALUES (?, ?)");
            $insCust->execute([$c_name, $customer_phone]);
            $customer_id = $pdo->lastInsertId();
        }

        // B. Logic-ga Kala Saarista (Spare vs Service)
        if ($job_type === 'spare') {
            // Kaliya haddii uu yahay Spare Part ayaa Inventory-ga la baadhayaa
            $checkInv = $pdo->prepare("SELECT id, quantity FROM inventory WHERE LOWER(TRIM(item_name)) = LOWER(TRIM(?)) LIMIT 1");
            $checkInv->execute([$issue_description]);
            $item = $checkInv->fetch();

            if ($item) {
                if ($item['quantity'] <= 0) { 
                    throw new Exception("Cilad: Stock-ga '$issue_description' waa eber (0)."); 
                }
                $updateInv = $pdo->prepare("UPDATE inventory SET quantity = quantity - 1 WHERE id = ?");
                $updateInv->execute([$item['id']]);
                $problem_type = "Spare: " . $issue_description;
            } else {
                throw new Exception("Cilad: Alaabtan laguma helin Inventory-ga. Fadlan dooro mid ka mid ah kuwa liiska ku jira.");
            }
        } else {
            // Haddii ay tahay Software ama Service, stock-ga lama taabanayo
            $problem_type = "Service: " . $issue_description;
        }

        // C. Ku rid Repairs
        $sqlRepair = "INSERT INTO repairs (
                        customer_id, device_model, problem_description, 
                        serial_number, cost, deposit, status, 
                        created_at, price, balance_amount, created_by, created_by_id
                      ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?, ?, ?, ?)";
        
        $stmtRepair = $pdo->prepare($sqlRepair);
        $stmtRepair->execute([
            $customer_id, $device_model, $problem_type, $serial_number, 
            $cost, $deposit, $status, $cost, $balance_amount, $created_by, $created_by_id
        ]);

        $pdo->commit();
        echo "Success";
        exit();

    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        echo "Error: " . $e->getMessage();
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Add New Repair | Xaliye</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .main-content { margin-left: 250px; padding: 30px; transition: all 0.3s; }
        .card-form { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .suggestions-box { position: absolute; z-index: 1000; width: 100%; box-shadow: 0 5px 15px rgba(0,0,0,0.1); max-height: 200px; overflow-y: auto; }
        #successOverlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); display: none; justify-content: center; align-items: center; z-index: 9999; color: white; }
        @media (max-width: 992px) { .main-content { margin-left: 0; } }
    </style>
</head>
<body>

<div id="successOverlay">
    <div class="text-center">
        <i class="fas fa-check-circle fa-5x text-success mb-3"></i>
        <h2 class="fw-bold">Shaqada waa la keydiyey!</h2>
        <p>Xogta waa la qaatay, alaabtiina hadday spare ahayd waa laga jaray stock-ga.</p>
    </div>
</div>

<?php include_once "sidebar.php"; ?>

<div class="main-content">
    <div class="container-fluid">
        <div class="card card-form">
            <div class="card-header bg-white py-3 border-0">
                <h4 class="fw-bold mb-0 text-primary"><i class="fas fa-plus-circle me-2"></i> New Repair Order</h4>
            </div>
            <div class="card-body p-4">
                <form id="repairForm" autocomplete="off">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Customer Name</label>
                            <input type="text" name="customer_name" class="form-control" placeholder="customer name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phone Number</label>
                            <input type="text" name="customer_phone" class="form-control" placeholder="mobile " required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Device Model</label>
                            <input type="text" name="device_model" class="form-control" placeholder="Tusaale: iPhone 13 Pro" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Serial / IMEI</label>
                            <input type="text" name="serial_number" class="form-control" placeholder="Optional">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">Job Type</label>
                            <select name="job_type" id="jobType" class="form-select border-primary" required>
                                <option value="service">Service / Software (No Stock)</option>
                                <option value="spare">Spare Part (From Inventory)</option>
                            </select>
                        </div>

                        <div class="col-md-12 position-relative">
                            <label class="form-label fw-bold" id="issueLabel">Service Description</label>
                            <input type="text" name="issue" id="issueInput" class="form-control form-control-lg" placeholder="Update Software, FRP Bypass, etc." required>
                            <div id="suggestions" class="list-group suggestions-box d-none"></div>
                      
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-success">Total Cost ($)</label>
                            <input type="number" step="0.01" name="cost" class="form-control form-control-lg" placeholder="0.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-warning">Deposit Paid ($)</label>
                            <input type="number" step="0.01" name="deposit" value="0" class="form-control form-control-lg">
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow">
                            <i class="fas fa-save me-3"></i> SAVE ORDER
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Logic-ga lagu kala saarayo muuqaalka Spare iyo Service
const jobType = document.getElementById('jobType');
const issueInput = document.getElementById('issueInput');
const issueLabel = document.getElementById('issueLabel');
const stockHelp = document.getElementById('stockHelp');
const suggestions = document.getElementById("suggestions");

jobType.addEventListener('change', function() {
    issueInput.value = ""; // Nadiifi input-ka marka la beddelo nooca
    if (this.value === 'spare') {
        issueLabel.innerText = "Select Spare Part (Must be in Inventory)";
        issueInput.placeholder = "Search Screen, Battery, Charging Port...";
        issueInput.classList.add('border-danger');
        stockHelp.classList.remove('d-none');
    } else {
        issueLabel.innerText = "Service Description";
        issueInput.placeholder = "Software update, Cleaning, Board Repair...";
        issueInput.classList.remove('border-danger');
        stockHelp.classList.add('d-none');
    }
});

// AJAX Search (Kaliya haddii uu yahay 'spare')
issueInput.addEventListener("keyup", function () {
    const value = this.value.trim();
    if (jobType.value !== 'spare' || value.length < 1) { 
        suggestions.classList.add("d-none"); 
        return; 
    }
    
    fetch("search_inventory.php?term=" + value)
        .then(res => res.json())
        .then(data => {
            suggestions.innerHTML = "";
            if (data.length === 0) { suggestions.classList.add("d-none"); return; }
            data.forEach(item => {
                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "list-group-item list-group-item-action d-flex justify-content-between align-items-center";
                btn.innerHTML = `<span>${item.name}</span> <span class="badge bg-primary rounded-pill">Stock: ${item.qty}</span>`;
                btn.onclick = () => { 
                    issueInput.value = item.name; 
                    suggestions.classList.add("d-none"); 
                };
                suggestions.appendChild(btn);
            });
            suggestions.classList.remove("d-none");
        });
});

// AJAX Submit Form
document.getElementById('repairForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const btn = this.querySelector('button[type="submit"]');
    btn.disabled = true;

    fetch('', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(res => res.text())
    .then(result => {
        if (result.trim() === "Success") {
            document.getElementById('successOverlay').style.display = 'flex';
            setTimeout(() => { window.location.href = 'new_repair.php'; }, 1500);
        } else {
            alert(result);
            btn.disabled = false;
        }
    });
});

// Close suggestions if clicked outside
document.addEventListener("click", (e) => { if (e.target !== issueInput) suggestions.classList.add("d-none"); });
</script>
</body>
</html>