<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");
if(!$conn){ die("Connection Failed: " . mysqli_connect_error()); }

$msg = "";
$edit_id = 0;
$edit_data = [];

// EDIT LOAD
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn,"SELECT * FROM employee_sale WHERE id=$edit_id");
    if($r=mysqli_fetch_assoc($res)){
        $edit_data = $r;
    }
}

// SAVE
if(isset($_POST['save'])){
    $invoice_date = $_POST['invoice_date'];
    $salesman_code = $_POST['salesman_code'];
    $salesman_name = $_POST['salesman_name'];
    $pairs = intval($_POST['pairs']);
    $day_sale = floatval($_POST['day_sale']);
    $ext_sale = floatval($_POST['ext_sale']);
    $ext_pairs = intval($_POST['ext_pairs']);
    $tpairs = intval($_POST['tpairs']);
    $tsale = floatval($_POST['tsale']);

    $sql = "INSERT INTO employee_sale
    (invoice_date,salesman_code,salesman_name,pairs,day_sale,ext_sale,ext_pairs,tpairs,tsale)
    VALUES
    ('$invoice_date','$salesman_code','$salesman_name',$pairs,$day_sale,$ext_sale,$ext_pairs,$tpairs,$tsale)";

    mysqli_query($conn,$sql) ? $msg="Saved Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// UPDATE
if(isset($_POST['update'])){
    $id = intval($_POST['edit_id']);
    $invoice_date = $_POST['invoice_date'];
    $salesman_code = $_POST['salesman_code'];
    $salesman_name = $_POST['salesman_name'];
    $pairs = intval($_POST['pairs']);
    $day_sale = floatval($_POST['day_sale']);
    $ext_sale = floatval($_POST['ext_sale']);
    $ext_pairs = intval($_POST['ext_pairs']);
    $tpairs = intval($_POST['tpairs']);
    $tsale = floatval($_POST['tsale']);

    $sql = "UPDATE employee_sale SET
    invoice_date='$invoice_date',
    salesman_code='$salesman_code',
    salesman_name='$salesman_name',
    pairs=$pairs,
    day_sale=$day_sale,
    ext_sale=$ext_sale,
    ext_pairs=$ext_pairs,
    tpairs=$tpairs,
    tsale=$tsale
    WHERE id=$id";

    mysqli_query($conn,$sql) ? $msg="Updated Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM employee_sale WHERE id=".intval($_GET['delete']));
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Sale</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#eef2f7;padding:20px;}
.card{border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
.card-header{background:#198754;color:white;text-align:center;font-weight:bold;}
</style>
</head>
<body>

<div class="container">

<?php if($msg!=""){ echo "<div class='alert alert-success text-center'>$msg</div>"; } ?>

<!-- FORM -->
<div class="card mb-3">
<div class="card-header"><?= $edit_id ? "Edit Employee Sale" : "Employee Sale Form" ?></div>
<div class="card-body">

<form method="POST" id="form">
<div class="row g-2">

<div class="col-3">
<label>Date</label>
<input type="date" name="invoice_date" class="form-control" value="<?= $edit_data['invoice_date'] ?? '' ?>">
</div>

<div class="col-3">
<label>Salesman Code</label>
<input type="text" name="salesman_code" class="form-control" value="<?= $edit_data['salesman_code'] ?? '' ?>">
</div>

<div class="col-3">
<label>Salesman Name</label>
<input type="text" name="salesman_name" class="form-control" value="<?= $edit_data['salesman_name'] ?? '' ?>">
</div>

<div class="col-3">
<label>Pairs</label>
<input type="number" id="pairs" name="pairs" class="form-control" value="<?= $edit_data['pairs'] ?? 0 ?>">
</div>

<div class="col-3">
<label>Day Sale</label>
<input type="number" step="0.01" id="day_sale" name="day_sale" class="form-control" value="<?= $edit_data['day_sale'] ?? 0 ?>">
</div>

<div class="col-3">
<label>Extra Sale</label>
<input type="number" step="0.01" id="ext_sale" name="ext_sale" class="form-control" value="<?= $edit_data['ext_sale'] ?? 0 ?>">
</div>

<div class="col-3">
<label>Extra Pairs</label>
<input type="number" id="ext_pairs" name="ext_pairs" class="form-control" value="<?= $edit_data['ext_pairs'] ?? 0 ?>">
</div>

<div class="col-3">
<label>Total Pairs</label>
<input type="number" id="tpairs" name="tpairs" class="form-control" readonly>
</div>

<div class="col-3">
<label>Total Sale</label>
<input type="number" step="0.01" id="tsale" name="tsale" class="form-control" readonly>
</div>

</div>

<div class="text-center mt-3">
<?php if($edit_id): ?>
<input type="hidden" name="edit_id" value="<?= $edit_id ?>">
<button type="submit" name="update" class="btn btn-primary">Update</button>
<button type="button" onclick="newForm()" class="btn btn-success">New</button>
<?php else: ?>
<button type="submit" name="save" class="btn btn-success">Save</button>
<?php endif; ?>

<button type="button" onclick="resetForm()" class="btn btn-secondary">Reset</button>
</div>

</form>
</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header">Employee Sale List</div>
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Date</th>
<th>Code</th>
<th>Name</th>
<th>Pairs</th>
<th>Day Sale</th>
<th>Ext Sale</th>
<th>Total Pairs</th>
<th>Total Sale</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM employee_sale ORDER BY id DESC");
while($r=mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['invoice_date']}</td>
<td>{$r['salesman_code']}</td>
<td>{$r['salesman_name']}</td>
<td>{$r['pairs']}</td>
<td>{$r['day_sale']}</td>
<td>{$r['ext_sale']}</td>
<td>{$r['tpairs']}</td>
<td>{$r['tsale']}</td>
<td>
<a href='?edit={$r['id']}' class='btn btn-primary btn-sm'>Edit</a>
<a href='?delete={$r['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete?\")'>Delete</a>
</td>
</tr>";
}
?>
</tbody>
</table>

</div>
</div>

</div>

<script>
function calc(){
    let pairs = parseFloat(document.getElementById("pairs").value) || 0;
    let ext_pairs = parseFloat(document.getElementById("ext_pairs").value) || 0;
    let day_sale = parseFloat(document.getElementById("day_sale").value) || 0;
    let ext_sale = parseFloat(document.getElementById("ext_sale").value) || 0;

    document.getElementById("tpairs").value = pairs + ext_pairs;
    document.getElementById("tsale").value = (day_sale + ext_sale).toFixed(2);
}

document.querySelectorAll("#pairs,#ext_pairs,#day_sale,#ext_sale")
.forEach(el=>el.addEventListener("input",calc));

window.onload = calc;

// ✅ FIXED RESET
function resetForm(){
    window.location.href = window.location.pathname;
}

// NEW BUTTON
function newForm(){
    window.location.href = window.location.pathname;
}
</script>

</body>
</html>