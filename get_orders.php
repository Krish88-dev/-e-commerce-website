<?php
include 'db.php';
header('Content-Type: application/json');
$sql = "SELECT * FROM orders ORDER BY order_date DESC";
$result = $conn->query($sql);

$orders = [];

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $orders[] = [
            'id' => $row['id'],
            'order_date' => date("d M Y", strtotime($row['order_date'])),
            'total_amount' => $row['total_amount'],
            'status' => $row['status'] // <--- This fetches the updated status (Shipped, etc.)
        ];
    }
}

echo json_encode($orders);
?>

