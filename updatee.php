<?php
include 'db.php';
session_start();

/*
========================
LOAD ITEMS (dropdown)
========================
*/
$item_stmt = mysqli_query($conn, "SELECT id, item_code, description FROM item ORDER BY item_code ASC");

$items = [];
while($row = mysqli_fetch_assoc($item_stmt)){
    $items[] = $row;
}

/*
========================
FETCH SUPPLIER TO EDIT
========================
*/
$supplier = [];

if(isset($_GET['edit_id'])){

    $edit_id = $_GET['edit_id'];

    $res = mysqli_query($conn, "SELECT * FROM supplier WHERE supplier_id=$edit_id");

    $supplier = mysqli_fetch_assoc($res);
}

/*
========================
UPDATE SUPPLIER
========================
*/
if(isset($_POST['update'])){

    $supplier_id   = $_POST['supplier_id'];
    $supplier_name = $_POST['supplier_name'];
    $contact       = $_POST['contact'];
    $email         = $_POST['email'];
    $address       = $_POST['address'];
    $account_no    = $_POST['account_no'];

    // update supplier
    mysqli_query($conn, "
        UPDATE supplier SET 
            supplier_name='$supplier_name',
            contact='$contact',
            email='$email',
            address='$address',
            account_no='$account_no'
        WHERE supplier_id=$supplier_id
    ");

    $_SESSION['message'] = "Supplier updated successfully!";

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
<div class="card-header bg-primary text-white">
    <h4>Edit Supplier</h4>
</div>

<div class="card-body">

<?php if(isset($_SESSION['message'])){ ?>
    <div class="alert alert-success">
        <?= $_SESSION['message']; unset($_SESSION['message']); ?>
    </div>
<?php } ?>

<form method="POST">

    <input type="hidden" name="supplier_id" value="<?= $supplier['supplier_id'] ?? '' ?>">

    <div class="mb-3">
        <label>Supplier Name</label>
        <input type="text" name="supplier_name" class="form-control"
        value="<?= $supplier['supplier_name'] ?? '' ?>" required>
    </div>

    <div class="mb-3">
        <label>Contact</label>
        <input type="text" name="contact" class="form-control"
        value="<?= $supplier['contact'] ?? '' ?>">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
        value="<?= $supplier['email'] ?? '' ?>">
    </div>

    <div class="mb-3">
        <label>Address</label>
        <input type="text" name="address" class="form-control"
        value="<?= $supplier['address'] ?? '' ?>">
    </div>

    <div class="mb-3">
        <label>Account Number</label>
        <input type="text" name="account_no" class="form-control"
        value="<?= $supplier['account_no'] ?? '' ?>">
    </div>

    <button type="submit" name="update" class="btn btn-success">
        Update Supplier
    </button>

</form>

</div>
</div>

</div>

</body>
</html>