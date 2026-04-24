<?php
include 'db_connection.php';
session_start(); // start session for messages

// Load items for dropdown
$item_stmt = $db->query("SELECT id, item_code, description FROM item ORDER BY item_code ASC");
$items = $item_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch supplier info to edit
if(isset($_GET['edit_id'])){
    $edit_id = $_GET['edit_id'];
    $stmt = $db->prepare("
        SELECT s.*, isup.item_id 
        FROM supplier s 
        LEFT JOIN item_supplier isup ON s.supplier_id = isup.supplier_id
        WHERE s.supplier_id = ?
    ");
    $stmt->execute([$edit_id]);
    $supplier = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Handle form submit
if(isset($_POST['update'])){
    $supplier_id   = $_POST['supplier_id'];
    $item_id       = $_POST['item_id'];
    $supplier_name = $_POST['supplier_name'];
    $contact       = $_POST['contact'];
    $email         = $_POST['email'];
    $address       = $_POST['address'];
    $account_no    = $_POST['account_no'];

    // Update supplier
    $stmt = $db->prepare("UPDATE supplier SET supplier_name=?, contact=?, email=?, address=?, account_no=? WHERE supplier_id=?");
    $stmt->execute([$supplier_name, $contact, $email, $address, $account_no, $supplier_id]);

    // Update item assignment
    $db->prepare("UPDATE item_supplier SET item_id=? WHERE supplier_id=?")->execute([$item_id, $supplier_id]);

    // Set success message in session
    $_SESSION['message'] = "Supplier updated successfully!";

    // Redirect back to main page
    header("Location: supplier_add.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Supplier</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-4">
<div class="container">
<div class="card shadow-sm">
<div class="card-header bg-primary text-white"><h4>Edit Supplier</h4></div>
<div class="card-body">

<?php
// Show success message if available
if(isset($_SESSION['message'])){
    echo '<div class="alert alert-success">'.htmlspecialchars($_SESSION['message']).'</div>';
    unset($_SESSION['message']);
}
?>

<form method="POST">
    <input type="hidden" name="supplier_id" value="<?= $supplier['supplier_id'] ?>">

    <div class="mb-3">
        <label>Supplier Name</label>
        <input type="text" name="supplier_name" class="form-control" required value="<?= htmlspecialchars($supplier['supplier_name']) ?>">
    </div>

    <div class="mb-3">
        <label>Contact</label>
        <input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($supplier['contact']) ?>">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($supplier['email']) ?>">
    </div>

    <div class="mb-3">
        <label>Address</label>
        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($supplier['address']) ?>">
    </div>

    <div class="mb-3">
        <label>Account Number</label>
        <input type="text" name="account_no" class="form-control" value="<?= htmlspecialchars($supplier['account_no']) ?>">
    </div>

    <button type="submit" name="update" class="btn btn-success">Update Supplier</button>
</form>

</div>
</div>
</div>
</body>
</html>