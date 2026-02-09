<?php
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Soo qabo xogta
    $customer_name  = $_POST['customer_name'];
    $customer_phone = $_POST['customer_phone'];
    $device_model   = $_POST['device_model'];
    $serial_number  = $_POST['serial_number'];
    $issue          = $_POST['issue'];
    $cost           = $_POST['cost'];
    $deposit        = $_POST['deposit'];

    try {
        // 2. Geli macmiilka (Waxaan isticmaalaynaa Prepared Statements si uu amnigu u fiicnaado)
        $sql_customer = "INSERT INTO customers (name, phone) VALUES (:name, :phone)";
        $stmt_cust = $pdo->prepare($sql_customer);
        $stmt_cust->execute(['name' => $customer_name, 'phone' => $customer_phone]);
        
        // Soo qabo ID-ga macmiilka hadda la geliyay
        $last_customer_id = $pdo->lastInsertId(); 

        // 3. Geli xogta repair-ka
        $sql_repair = "INSERT INTO repairs (customer_id, device_model, serial_number, issue_description, cost, deposit, status) 
                       VALUES (:cust_id, :model, :serial, :issue, :cost, :deposit, 'Pending')";
        
        $stmt_repair = $pdo->prepare($sql_repair);
        $stmt_repair->execute([
            'cust_id' => $last_customer_id,
            'model'   => $device_model,
            'serial'  => $serial_number,
            'issue'   => $issue,
            'cost'    => $cost,
            'deposit' => $deposit
        ]);

        $last_repair_id = $pdo->lastInsertId();
        
        header("Location: new_repair.php?id=" . $last_repair_id);
        exit();

    } catch (PDOException $e) {
        // Halkan wuxuu ku tusayaa haddii Table-ku maqan yahay ama qalad kale jiro
        echo "Khalad ayaa dhacay: " . $e->getMessage();
    }
}

// PDO ma lahan $conn->close(), kaliya variable-ka ayaad null ka dhigi kartaa
$pdo = null;
?>