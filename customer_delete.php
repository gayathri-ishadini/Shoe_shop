<?php
include 'db_connection.php';

if(isset($_GET['delete_id'])){
    $cus_id = $_GET['delete_id'];
    $stmt = $db->prepare("DELETE FROM customers WHERE cus_id=?");
    $stmt->execute([$cus_id]);
}

header("Location: customer_add.php");
exit();