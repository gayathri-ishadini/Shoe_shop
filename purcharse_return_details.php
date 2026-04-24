<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");
if(!$conn){ die("Connection Failed: " . mysqli_connect_error()); }

$msg = "";
$edit_id = 0;
$edit_data = [];

// LOAD data for edit
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn,"SELECT * FROM purcharse_return_details WHERE id=$edit_id");
    if($r=mysqli_fetch_assoc($res)){
        $edit_data = $r;
    }
}

// SAVE NEW
if(isset($_POST['save'])){
    $purcharce_order_no = $_POST['purcharce_order_no'];
    $item_no = $_POST['item_no'];
    $description = $_POST['description'];
    $size = $_POST['size'];
    $Qty = intval($_POST['Qty']);
    $cost = floatval($_POST['cost']);
    $price = floatval($_POST['price']);
    $return_sale = floatval($_POST['return_sale']);
    $total = $Qty * $price - $return_sale;
    $grand_cost = $Qty * $cost;
    $grand_profit = $total - $grand_cost;

    $sql = "INSERT INTO purcharse_return_details
    (purcharce_order_no,item_no,description,size,Qty,cost,price,return_sale,total,grand_cost,grand_profit)
    VALUES
    ('$purcharce_order_no','$item_no','$description','$size',$Qty,$cost,$price,$return_sale,$total,$grand_cost,$grand_profit)";

    mysqli_query($conn,$sql) ? $msg="Saved Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// UPDATE existing
if(isset($_POST['update'])){
    $update_id = intval($_POST['edit_id']);
    $purcharce_order_no = $_POST['purcharce_order_no'];
    $item_no = $_POST['item_no'];
    $description = $_POST['description'];
    $size = $_POST['size'];
    $Qty = intval($_POST['Qty']);
    $cost = floatval($_POST['cost']);
    $price = floatval($_POST['price']);
    $return_sale = floatval($_POST['return_sale']);
    $total = $Qty * $price - $return_sale;
    $grand_cost = $Qty * $cost;
    $grand_profit = $total - $grand_cost;

    $sql = "UPDATE purcharse_return_details SET 
        purcharce_order_no='$purcharce_order_no',
        item_no='$item_no',
        description='$description',
        size='$size',
        Qty=$Qty,
        cost=$cost,
        price=$price,
        return_sale=$return_sale,
        total=$total,
        grand_cost=$grand_cost,
        grand_profit=$grand_profit
        WHERE id=$update_id";

    mysqli_query($conn,$sql) ? $msg="Updated Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM purcharse_return_details WHERE id=".intval($_GET['delete'])) ? $msg="Deleted Successfully!" : $msg="Error: ".mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Purchase Return Details</title>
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
<div class="card-header"><?= $edit_id ? "Edit Purchase Return" : "Purchase Return Form" ?></div>
<div class="card-body">
<form method="POST" id="form">
<div class="row g-2">

<div class="col-3"><label>Purchase Order No</label><input type="text" name="purcharce_order_no" class="form-control" value="<?= $edit_data['purcharce_order_no'] ?? '' ?>"></div>
<div class="col-3"><label>Item No</label><input type="text" name="item_no" class="form-control" value="<?= $edit_data['item_no'] ?? '' ?>"></div>
<div class="col-3"><label>Description</label><input type="text" name="description" class="form-control" value="<?= $edit_data['description'] ?? '' ?>"></div>
<div class="col-3"><label>Size</label><input type="text" name="size" class="form-control" value="<?= $edit_data['size'] ?? '' ?>"></div>

<div class="col-3"><label>Qty</label><input type="number" step="1" min="0" id="Qty" name="Qty" class="form-control" value="<?= $edit_data['Qty'] ?? 0 ?>"></div>
<div class="col-3"><label>Cost</label><input type="number" step="0.01" min="0" id="cost" name="cost" class="form-control" value="<?= $edit_data['cost'] ?? 0 ?>"></div>
<div class="col-3"><label>Price</label><input type="number" step="0.01" min="0" id="price" name="price" class="form-control" value="<?= $edit_data['price'] ?? 0 ?>"></div>
<div class="col-3"><label>Return Sale</label><input type="number" step="0.01" min="0" id="return_sale" name="return_sale" class="form-control" value="<?= $edit_data['return_sale'] ?? 0 ?>"></div>

<div class="col-3"><label>Total</label><input type="number" step="0.01" id="total" name="total" class="form-control" readonly></div>
<div class="col-3"><label>Grand Cost</label><input type="number" step="0.01" id="grand_cost" name="grand_cost" class="form-control" readonly></div>
<div class="col-3"><label>Grand Profit</label><input type="number" step="0.01" id="grand_profit" name="grand_profit" class="form-control" readonly></div>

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
<div class="card-header">Purchase Return List</div>
<div class="card-body">
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th><th>Order No</th><th>Item No</th><th>Description</th><th>Size</th><th>Qty</th><th>Cost</th><th>Price</th><th>Return Sale</th><th>Total</th><th>Grand Cost</th><th>Grand Profit</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM purcharse_return_details ORDER BY id DESC");
while($r=mysqli_fetch_assoc($res)){
    echo "<tr>
    <td>{$r['id']}</td>
    <td>{$r['purcharce_order_no']}</td>
    <td>{$r['item_no']}</td>
    <td>{$r['description']}</td>
    <td>{$r['size']}</td>
    <td>{$r['Qty']}</td>
    <td>{$r['cost']}</td>
    <td>{$r['price']}</td>
    <td>{$r['return_sale']}</td>
    <td>{$r['total']}</td>
    <td>{$r['grand_cost']}</td>
    <td>{$r['grand_profit']}</td>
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
// Auto calculate Total, Grand Cost, Grand Profit
function calc(){
    let Qty = parseFloat(document.getElementById("Qty").value) || 0;
    let cost = parseFloat(document.getElementById("cost").value) || 0;
    let price = parseFloat(document.getElementById("price").value) || 0;
    let return_sale = parseFloat(document.getElementById("return_sale").value) || 0;

    let total = Qty*price - return_sale;
    let grand_cost = Qty*cost;
    let grand_profit = total - grand_cost;

    document.getElementById("total").value = total.toFixed(2);
    document.getElementById("grand_cost").value = grand_cost.toFixed(2);
    document.getElementById("grand_profit").value = grand_profit.toFixed(2);
}

document.querySelectorAll("#Qty,#cost,#price,#return_sale").forEach(el=>el.addEventListener("input",calc));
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