<?php
include 'db_connection.php';
session_start(); // start session to store messages

if(isset($_GET['delete_id'])){
    $delete_id = $_GET['delete_id'];

    // Delete from item_supplier first
    $db->prepare("DELETE FROM item_supplier WHERE supplier_id = ?")->execute([$delete_id]);

    // Delete from supplier
    $db->prepare("DELETE FROM supplier WHERE supplier_id = ?")->execute([$delete_id]);

    // Set success message
    $_SESSION['message'] = "Supplier deleted successfully!";

    // Redirect back to main page
    header("Location: supplier_add.php"); // replace with your main page
    exit();
}
?>