<?php
include "db.php";

header('Content-Type: application/json');

$code = $_GET['code'] ?? '';

$sql = "SELECT * FROM item WHERE item_code = '$code' LIMIT 1";
$result = mysqli_query($conn, $sql);

$data = mysqli_fetch_assoc($result);

echo json_encode($data);
?>