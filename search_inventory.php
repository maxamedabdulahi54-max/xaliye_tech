<?php
include("connection.php");

$term = $_GET['term'] ?? '';

if ($term !== '') {
    // Waxaan soo celinaynaa magaca iyo inta xabbo ee hadhay (Quantity)
    $stmt = $pdo->prepare("SELECT item_name, quantity FROM inventory WHERE item_name LIKE ? AND quantity > 0 LIMIT 10");
    $stmt->execute(["%$term%"]);
    $results = [];
    
    while ($row = $stmt->fetch()) {
        $results[] = [
            'name' => $row['item_name'],
            'qty'  => $row['quantity']
        ];
    }
    
    echo json_encode($results);
}
?>