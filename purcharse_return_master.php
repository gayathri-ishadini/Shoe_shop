<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");
if(!$conn){ die("Connection Failed: " . mysqli_connect_error()); }

$msg = "";
$edit_id = 0;
$edit_data = [];

// LOAD data for edit
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn,"SELECT * FROM purcharse_return_master WHERE id=$edit_id");
    if($r=mysqli_fetch_assoc($res)){
        $edit_data = $r;
    }
}

// SAVE NEW
if(isset($_POST['save'])){
    $return_no = $_POST['return_no'];
    $return_date = $_POST['return_date'];
    $sup_id = $_POST['sup_id'];
    $total_cost_value = floatval($_POST['total_cost_value']);
    $subtotal = floatval($_POST['subtotal']);
    $loss_profit = floatval($_POST['loss_profit']);

    $sql = "INSERT INTO purcharse_return_master 
    (return_no, return_date, sup_id, total_cost_value, subtotal, loss_profit)
    VALUES
    ('$return_no', '$return_date', '$sup_id', $total_cost_value, $subtotal, $loss_profit)";

    mysqli_query($conn,$sql) ? $msg="Saved Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// UPDATE existing
if(isset($_POST['update'])){
    $update_id = intval($_POST['edit_id']);
    $return_no = $_POST['return_no'];
    $return_date = $_POST['return_date'];
    $sup_id = $_POST['sup_id'];
    $total_cost_value = floatval($_POST['total_cost_value']);
    $subtotal = floatval($_POST['subtotal']);
    $loss_profit = floatval($_POST['loss_profit']);

    $sql = "UPDATE purcharse_return_master SET
        return_no='$return_no',
        return_date='$return_date',
        sup_id='$sup_id',
        total_cost_value=$total_cost_value,
        subtotal=$subtotal,
        loss_profit=$loss_profit
        WHERE id=$update_id";

    mysqli_query($conn,$sql) ? $msg="Updated Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM purcharse_return_master WHERE id=".intval($_GET['delete'])) ? $msg="Deleted Successfully!" : $msg="Error: ".mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Purchase Return Master</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{padding:20px;background:#f0f4f8;}
.card{border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
.card-header{background:#0d6efd;color:white;text-align:center;font-weight:bold;}
</style>
</head>
<body>
<div class="container">
<?php if($msg!=""){ echo "<div id='msg' class='alert alert-success text-center'>{$msg}</div>"; } ?>

<div class="card mb-3">
<div class="card-header"><?= $edit_id ? "Edit Purchase Return Master" : "Purchase Return Master Form" ?></div>
<div class="card-body">
<form method="POST" id="form">
<div class="row g-2">

<div class="col-3">
    <label>Return No</label>
    <input type="text" name="return_no" class="form-control" value="<?= $edit_data['return_no'] ?? '' ?>" required>
</div>

<div class="col-3">
    <label>Return Date</label>
    <input type="date" name="return_date" class="form-control" value="<?= $edit_data['return_date'] ?? date('Y-m-d') ?>" required>
</div>

<div class="col-3">
    <label>Supplier ID</label>
    <input type="text" name="sup_id" class="form-control" value="<?= $edit_data['sup_id'] ?? '' ?>" required>
</div>

<div class="col-3">
    <label>Total Cost Value</label>
    <input type="number" step="0.01" min="0" id="total_cost_value" name="total_cost_value" class="form-control" value="<?= $edit_data['total_cost_value'] ?? 0 ?>">
</div>

<div class="col-3">
    <label>Subtotal</label>
    <input type="number" step="0.01" min="0" id="subtotal" name="subtotal" class="form-control" value="<?= $edit_data['subtotal'] ?? 0 ?>">
</div>

<div class="col-3">
    <label>Loss / Profit</label>
    <input type="number" step="0.01" min="0" id="loss_profit" name="loss_profit" class="form-control" value="<?= $edit_data['loss_profit'] ?? 0 ?>" readonly>
</div>

</div>

<div class="text-center mt-3">
<?php if($edit_id): ?>
<input type="hidden" name="edit_id" value="<?= $edit_id ?>">
<button type="submit" name="update" class="btn btn-primary">Update</button>
<button type="button" onclick="window.location.href='<?= $_SERVER['PHP_SELF'] ?>'" class="btn btn-success">New</button>
<button type="button" onclick="resetForm()" class="btn btn-secondary">Reset</button>
<?php else: ?>
<button type="submit" name="save" class="btn btn-success">Save</button>
<button type="button" onclick="resetForm()" class="btn btn-secondary">Reset</button>
<?php endif; ?>
</div>
</form>
</div>
</div>

<!-- Table View -->
<div class="card">
<div class="card-header">Purchase Return Master List</div>
<div class="card-body">
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th><th>Return No</th><th>Return Date</th><th>Supplier ID</th><th>Total Cost</th><th>Subtotal</th><th>Loss/Profit</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM purcharse_return_master ORDER BY id DESC");
while($r=mysqli_fetch_assoc($res)){
    echo "<tr>
    <td>{$r['id']}</td>
    <td>{$r['return_no']}</td>
    <td>{$r['return_date']}</td>
    <td>{$r['sup_id']}</td>
    <td>{$r['total_cost_value']}</td>
    <td>{$r['subtotal']}</td>
    <td>{$r['loss_profit']}</td>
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
// Auto calculate Loss / Profit
function calc(){
    let total_cost_value = parseFloat(document.getElementById("total_cost_value").value) || 0;
    let subtotal = parseFloat(document.getElementById("subtotal").value) || 0;
    let loss_profit = subtotal - total_cost_value;
    document.getElementById("loss_profit").value = loss_profit.toFixed(2);
}

document.querySelectorAll("#total_cost_value,#subtotal").forEach(el=>el.addEventListener("input",calc));
window.onload = calc;

// ENTER NAVIGATION
document.getElementById("form").addEventListener("keydown", function(e){
if(e.key === "Enter"){
e.preventDefault();

let focusable = this.querySelectorAll("input, select");
let index = Array.prototype.indexOf.call(focusable, e.target);

if(index > -1 && index < focusable.length - 1){
focusable[index + 1].focus();
}
}
});

function resetForm(){
    window.location.href = '<?= $_SERVER['PHP_SELF'] ?>';
}
</script>
</body>
</html>