<?php
include 'db.php';   // 👉 $conn තියෙන්නේ මෙතන
session_start();

// --------------------
// HANDLE FORM SUBMIT
// --------------------
if (isset($_POST['assign'])) {

    $supplier_name = $_POST['supplier_name'];
    $contact       = $_POST['contact'];
    $email         = $_POST['email'];
    $address       = $_POST['address'];
    $account_no    = $_POST['account_no'];

    // UPDATE
    if (!empty($_POST['supplier_id'])) {

        $supplier_id = $_POST['supplier_id'];

        $sql = "UPDATE supplier SET 
                supplier_name='$supplier_name',
                contact='$contact',
                email='$email',
                address='$address',
                account_no='$account_no'
                WHERE supplier_id='$supplier_id'";

        mysqli_query($conn, $sql);

        $_SESSION['message'] = "Supplier updated successfully!";
    }

    // INSERT
    else {

        $sql = "INSERT INTO supplier 
                (supplier_name, contact, email, address, account_no)
                VALUES 
                ('$supplier_name', '$contact', '$email', '$address', '$account_no')";

        mysqli_query($conn, $sql);

        $_SESSION['message'] = "Supplier assigned successfully!";
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}


// --------------------
// DELETE
// --------------------
if (isset($_GET['delete_id'])) {

    $delete_id = $_GET['delete_id'];

    mysqli_query($conn, "DELETE FROM supplier WHERE supplier_id='$delete_id'");

    $_SESSION['message'] = "Supplier deleted successfully!";

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}


// --------------------
// LOAD SUPPLIER LIST
// --------------------
$result = mysqli_query($conn, "SELECT * FROM supplier ORDER BY supplier_id DESC");

$suppliers = [];

while ($row = mysqli_fetch_assoc($result)) {
    $suppliers[] = $row;
}

$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Assign Supplier with Details</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-4">
<div class="container">

<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Assign Supplier with Details</h4>
        <a href="dashboard.php" class="btn btn-light btn-sm text-primary fw-bold">&larr; Back</a>
    </div>
    <div class="card-body">
        <!-- Supplier form content -->
    </div>
</div>

<?php if(!empty($message)): ?>
<div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST">

    <input type="hidden" name="supplier_id" value="">

    <hr>
    <h5>Supplier Details</h5>

    <div class="mb-3">
        <label>Supplier Name</label>
        <input type="text" name="supplier_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Contact</label>
        <input type="text" name="contact" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Address</label>
        <input type="text" name="address" class="form-control">
    </div>

    <div class="mb-3">
        <label>Account Number</label>
        <input type="text" name="account_no" class="form-control">
    </div>

    <button type="submit" name="assign" class="btn btn-success">Assign Supplier</button>
</form>

<!-- ================= TABLE ================= -->
<div class="card mt-4">
<div class="card-header bg-dark text-white"><h5>Supplier List</h5></div>
<div class="card-body table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-secondary">
<tr>
    <th>Supplier Name</th>
    <th>Contact</th>
    <th>Email</th>
    <th>Address</th>
    <th>Account No</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($suppliers as $s): ?>
<tr>
    <td><?= htmlspecialchars($s['supplier_name']) ?></td>
    <td><?= htmlspecialchars($s['contact']) ?></td>
    <td><?= htmlspecialchars($s['email']) ?></td>
    <td><?= htmlspecialchars($s['address']) ?></td>
    <td><?= htmlspecialchars($s['account_no']) ?></td>
    <td>
        <a href="updatee.php?edit_id=<?= $s['supplier_id'] ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="?delete_id=<?= $s['supplier_id'] ?>" onclick="return confirm('Are you sure to delete?');" class="btn btn-sm btn-danger">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>

</div>
</body>
</html>