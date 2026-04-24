<?php
session_start();

$conn = mysqli_connect("localhost","root","","shoe_shop");

// SHOW MESSAGE
$msg = "";
if(isset($_SESSION['msg'])){
    $msg = $_SESSION['msg'];
    unset($_SESSION['msg']);
}

// SAVE
if(isset($_POST['save'])){
    $item_no = $_POST['item_no'];
    $size = $_POST['size'];
    $description = $_POST['description'];
    $qty = $_POST['qty'];
    $cost_price = $_POST['cost_price'];
    $sale_price = $_POST['sale_price'];

    mysqli_query($conn,"INSERT INTO stock_temp 
    (item_no, size, description, qty, cost_price, sale_price)
    VALUES ('$item_no','$size','$description','$qty','$cost_price','$sale_price')");

    $_SESSION['msg'] = "<div class='alert alert-success text-center'>✅ Item Added Successfully</div>";
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $item_no = $_POST['item_no'];
    $size = $_POST['size'];
    $description = $_POST['description'];
    $qty = $_POST['qty'];
    $cost_price = $_POST['cost_price'];
    $sale_price = $_POST['sale_price'];

    mysqli_query($conn,"UPDATE stock_temp SET 
    item_no='$item_no',
    size='$size',
    description='$description',
    qty='$qty',
    cost_price='$cost_price',
    sale_price='$sale_price'
    WHERE id='$id'");

    $_SESSION['msg'] = "<div class='alert alert-warning text-center'>✏️ Item Updated Successfully</div>";
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM stock_temp WHERE id=".$_GET['delete']);
    $_SESSION['msg'] = "<div class='alert alert-danger text-center'>🗑️ Item Deleted Successfully</div>";
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock Temp Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#eef2f7;padding:20px;}
.card{border-radius:15px;box-shadow:0px 10px 20px rgba(0,0,0,0.1);}
.card-header{background:#6610f2;color:white;text-align:center;font-size:22px;}
</style>
</head>
<body>

<div class="container">

<!-- MESSAGE -->
<?php echo $msg; ?>

<!-- FORM -->
<div class="card mb-4">
<div class="card-header">Add / Update Stock</div>
<div class="card-body">

<form method="POST" id="stockForm">
<input type="hidden" name="id" id="id">

<div class="row g-2">
<div class="col-md-3">
<label>Item No</label>
<input type="text" name="item_no" id="item_no" class="form-control">
</div>
<div class="col-md-3">
<label>Size</label>
<input type="text" name="size" id="size" class="form-control">
</div>
<div class="col-md-3">
<label>Description</label>
<input type="text" name="description" id="description" class="form-control">
</div>
<div class="col-md-3">
<label>Qty</label>
<input type="number" name="qty" id="qty" class="form-control">
</div>
<div class="col-md-3 mt-2">
<label>Cost Price</label>
<input type="number" step="0.01" name="cost_price" id="cost_price" class="form-control">
</div>
<div class="col-md-3 mt-2">
<label>Sale Price</label>
<input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control">
</div>
</div>

<div class="text-center mt-3">
<button type="submit" name="save" id="saveBtn" class="btn btn-primary">Save</button>
<button type="submit" name="update" id="updateBtn" class="btn btn-warning">Update</button>
<button type="button" id="newBtn" class="btn btn-success">New</button>
<button type="button" id="refreshBtn" class="btn btn-secondary">Refresh</button>
</div>

</form>
</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header">Stock List</div>
<div class="card-body">

<table class="table table-bordered table-sm">
<thead class="table-dark">
<tr>
<th>ID</th><th>Item No</th><th>Size</th><th>Description</th><th>Qty</th><th>Cost</th><th>Sale</th><th>Action</th>
</tr>
</thead>

<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM stock_temp ORDER BY id DESC");
while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['item_no']}</td>
<td>{$row['size']}</td>
<td>{$row['description']}</td>
<td>{$row['qty']}</td>
<td>{$row['cost_price']}</td>
<td>{$row['sale_price']}</td>
<td>
<button class='btn btn-info btn-sm editBtn'>Edit</button>
<a href='?delete={$row['id']}' onclick=\"return confirm('Are you sure?')\" class='btn btn-danger btn-sm'>Delete</a>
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

// AUTO HIDE MESSAGE
setTimeout(()=>{
let alert = document.querySelector(".alert");
if(alert){ alert.style.display="none"; }
},3000);

// REFRESH BUTTON ✅
document.getElementById("refreshBtn").onclick = function(){
    window.location.href = window.location.href.split('?')[0];
}

// NEW
document.getElementById("newBtn").onclick = function(){
document.getElementById("stockForm").reset();
}

// EDIT
document.querySelectorAll(".editBtn").forEach(btn=>{
btn.addEventListener("click",function(){
let row = this.closest("tr").children;

document.getElementById("id").value = row[0].innerText;
document.getElementById("item_no").value = row[1].innerText;
document.getElementById("size").value = row[2].innerText;
document.getElementById("description").value = row[3].innerText;
document.getElementById("qty").value = row[4].innerText;
document.getElementById("cost_price").value = row[5].innerText;
document.getElementById("sale_price").value = row[6].innerText;

});
});

</script>

</body>
</html>