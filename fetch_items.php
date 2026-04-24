<?php
include "db.php";

header('Content-Type: application/json');

$query = $_GET['query'] ?? '';
$query = mysqli_real_escape_string($conn, $query);

$sql = "SELECT item_code 
        FROM item 
        WHERE item_code != '' 
        AND item_code LIKE '%$query%' 
        LIMIT 20";

$result = mysqli_query($conn, $sql);

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = [
        "id" => $row['item_code'],
        "text" => $row['item_code']
    ];
}

echo json_encode($data);
?>