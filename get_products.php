<?php
include 'db.php';
header('Content-Type: application/json');
$result = $conn->query("SELECT * FROM products");
$data = [];
while($row = $result->fetch_assoc()) {
    $row['price'] = (int)$row['price'];
    $data[] = $row;
}
echo json_encode($data);
?>