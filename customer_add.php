<?php
include 'db.php';

$customer = [];

/* ================= DELETE ================= */
if(isset($_GET['delete_id'])){
    $delete_id = $_GET['delete_id'];

    mysqli_query($conn, "DELETE FROM customers WHERE cus_id='$delete_id'");

    header("Location: customer_add.php");
    exit();
}

/* ================= EDIT ================= */
if(isset($_GET['edit_id'])){
    $cus_id = $_GET['edit_id'];

    $result = mysqli_query($conn, "SELECT * FROM customers WHERE cus_id='$cus_id'");
    $customer = mysqli_fetch_assoc($result);
}

/* ================= SAVE / UPDATE ================= */
if(isset($_POST['save']) || isset($_POST['update'])){

    $cus_id = $_POST['cus_id'] ?? null;

    $name = $_POST['name'];
    $address = $_POST['address'];
    $land_line = $_POST['land_line'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $fax = $_POST['fax'];
    $acc_no = $_POST['acc_no'];
    $contact_no = $_POST['contact_no'];
    $route = $_POST['route'];

    if(isset($_POST['save'])){

        mysqli_query($conn, "INSERT INTO customers 
        (name,address,land_line,mobile,email,fax,acc_no,contact_no,route)
        VALUES 
        ('$name','$address','$land_line','$mobile','$email','$fax','$acc_no','$contact_no','$route')");

    } else {

        mysqli_query($conn, "UPDATE customers SET 
        name='$name',
        address='$address',
        land_line='$land_line',
        mobile='$mobile',
        email='$email',
        fax='$fax',
        acc_no='$acc_no',
        contact_no='$contact_no',
        route='$route'
        WHERE cus_id='$cus_id'");
    }

    header("Location: customer_add.php");
    exit();
}

/* ================= LIST ================= */
$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY cus_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Customer Management</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light p-4">
<div class="container">

<!-- FORM -->
<div class="card mb-4">
<div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
    <h4 class="mb-0">Customer Form</h4>
    <a href="dashboard.php" class="btn btn-light btn-sm text-primary fw-bold">&larr; Back</a>
</div>

<div class="card-body">
<form method="POST">

<input type="hidden" name="cus_id" value="<?= $customer['cus_id'] ?? '' ?>">

<div class="row mb-2">
    <div class="col">
        <input type="text" name="name" class="form-control" placeholder="Name" value="<?= $customer['name'] ?? '' ?>" required>
    </div>
    <div class="col">
        <input type="text" name="address" class="form-control" placeholder="Address" value="<?= $customer['address'] ?? '' ?>">
    </div>
</div>

<div class="row mb-2">
    <div class="col"><input type="text" name="land_line" class="form-control" placeholder="Land Line" value="<?= $customer['land_line'] ?? '' ?>"></div>
    <div class="col"><input type="text" name="mobile" class="form-control" placeholder="Mobile" value="<?= $customer['mobile'] ?? '' ?>"></div>
</div>

<div class="row mb-2">
    <div class="col"><input type="email" name="email" class="form-control" placeholder="Email" value="<?= $customer['email'] ?? '' ?>"></div>
    <div class="col"><input type="text" name="fax" class="form-control" placeholder="Fax" value="<?= $customer['fax'] ?? '' ?>"></div>
</div>

<div class="row mb-2">
    <div class="col"><input type="text" name="acc_no" class="form-control" placeholder="Account No" value="<?= $customer['acc_no'] ?? '' ?>"></div>
    <div class="col"><input type="text" name="contact_no" class="form-control" placeholder="Contact No" value="<?= $customer['contact_no'] ?? '' ?>"></div>
</div>

<div class="mb-2">
    <input type="text" name="route" class="form-control" placeholder="Route" value="<?= $customer['route'] ?? '' ?>">
</div>

<button type="submit" name="<?= isset($_GET['edit_id'])?'update':'save' ?>" class="btn btn-success">
    <?= isset($_GET['edit_id'])?'Update':'Save' ?>
</button>

</form>
</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header bg-dark text-white">
    <h5>Customer List</h5>
</div>

<div class="card-body table-responsive">
<table class="table table-bordered">
<thead>
<tr>
<th>ID</th><th>Name</th><th>Mobile</th><th>Action</th>
</tr>
</thead>

<tbody>
<?php while($row = mysqli_fetch_assoc($customers)) { ?>
<tr>
<td><?= $row['cus_id'] ?></td>
<td><?= $row['name'] ?></td>
<td><?= $row['mobile'] ?></td>
<td>
<a href="?edit_id=<?= $row['cus_id'] ?>" class="btn btn-primary btn-sm">Edit</a>

<a href="?delete_id=<?= $row['cus_id'] ?>" 
   onclick="return confirm('Are you sure to delete this customer?')" 
   class="btn btn-danger btn-sm">
   Delete
</a>

</td>
</tr>
<?php } ?>
</tbody>

</table>
</div>
</div>

</div>
</body>
</html>