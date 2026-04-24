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
    $brand = $_POST['item_brand'];
    $cost = $_POST['cost_price'];
    $sale = $_POST['sale_price'];

    foreach($_POST['size'] as $i=>$size){
        $qty = $_POST['qty'][$i];

        if(!empty($size) && !empty($qty)){
            mysqli_query($conn,"INSERT INTO stock_generate
            (item_no,item_brand,cost_price,sale_price,size,qty)
            VALUES('$item_no','$brand','$cost','$sale','$size','$qty')");
        }
    }

    $_SESSION['msg'] = "<div class='alert alert-success text-center'>✅ Save Successfully</div>";
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $item_no = $_POST['item_no'];
    $brand = $_POST['item_brand'];
    $cost = $_POST['cost_price'];
    $sale = $_POST['sale_price'];
    $size = $_POST['size_single'];
    $qty = $_POST['qty_single'];

    mysqli_query($conn,"UPDATE stock_generate SET
    item_no='$item_no',
    item_brand='$brand',
    cost_price='$cost',
    sale_price='$sale',
    size='$size',
    qty='$qty'
    WHERE id='$id'");

    $_SESSION['msg'] = "<div class='alert alert-warning text-center'>✏️ Update Successfully</div>";
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM stock_generate WHERE id=".$_GET['delete']);
    $_SESSION['msg'] = "<div class='alert alert-danger text-center'>🗑️ Deleted Successfully</div>";
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock Generate</title>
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
<div class="card-header">Stock Generate</div>
<div class="card-body">

<form method="POST" id="form">
<input type="hidden" name="id" id="id">

<div class="row g-2">
<div class="col-md-3">
<label>Item No</label>
<input type="text" name="item_no" id="item_no" class="form-control">
</div>

<div class="col-md-3">
<label>Brand</label>
<input type="text" name="item_brand" id="item_brand" class="form-control">
</div>

<div class="col-md-3">
<label>Cost Price</label>
<input type="number" step="0.01" name="cost_price" id="cost_price" class="form-control">
</div>

<div class="col-md-3">
<label>Sale Price</label>
<input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control">
</div>
</div>

<hr>

<!-- MULTIPLE -->
<div id="multiBox">
<h6>Multiple Size Add</h6>

<div class="row g-2 mb-2">
<div class="col-md-5">
<select name="size[]" class="form-control">
<?php for($i=1;$i<=12;$i++){ echo "<option>$i</option>"; } ?>
<option value="other">Other</option>
</select>
</div>

<div class="col-md-5">
<input type="number" name="qty[]" class="form-control" placeholder="Qty">
</div>

<div class="col-md-2">
<button type="button" class="btn btn-success addRow">+</button>
</div>
</div>
</div>

<!-- SINGLE EDIT -->
<div id="singleBox" style="display:none;">
<h6>Edit Mode</h6>

<div class="row g-2">
<div class="col-md-6">
<label>Size</label>
<input type="text" name="size_single" id="size_single" class="form-control">
</div>

<div class="col-md-6">
<label>Qty</label>
<input type="number" name="qty_single" id="qty_single" class="form-control">
</div>
</div>
</div>

<div class="text-center mt-3">
<button name="save" id="saveBtn" class="btn btn-primary">Save</button>
<button name="update" id="updateBtn" class="btn btn-warning" style="display:none;">Update</button>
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
<th>ID</th>
<th>Item</th>
<th>Brand</th>
<th>Size</th>
<th>Qty</th>
<th>Cost</th>
<th>Sale</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res = mysqli_query($conn,"SELECT * FROM stock_generate ORDER BY id DESC");
while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['item_no']}</td>
<td>{$row['item_brand']}</td>
<td>{$row['size']}</td>
<td>{$row['qty']}</td>
<td>{$row['cost_price']}</td>
<td>{$row['sale_price']}</td>
<td>
<button class='btn btn-info btn-sm editBtn'>Edit</button>
<a href='?delete={$row['id']}' class='btn btn-danger btn-sm'>Delete</a>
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

// REFRESH
document.getElementById("refreshBtn").onclick = function(){
    window.location.href = window.location.pathname;
}

// EDIT
document.querySelectorAll(".editBtn").forEach(btn=>{
btn.addEventListener("click",function(){
let row = this.closest("tr").children;

document.getElementById("id").value = row[0].innerText;
document.getElementById("item_no").value = row[1].innerText;
document.getElementById("item_brand").value = row[2].innerText;
document.getElementById("size_single").value = row[3].innerText;
document.getElementById("qty_single").value = row[4].innerText;
document.getElementById("cost_price").value = row[5].innerText;
document.getElementById("sale_price").value = row[6].innerText;

document.getElementById("multiBox").style.display="none";
document.getElementById("singleBox").style.display="block";

document.getElementById("saveBtn").style.display="none";
document.getElementById("updateBtn").style.display="inline-block";
});
});

// NEW
document.getElementById("newBtn").onclick = function(){
document.getElementById("form").reset();
document.getElementById("multiBox").style.display="block";
document.getElementById("singleBox").style.display="none";
document.getElementById("saveBtn").style.display="inline-block";
document.getElementById("updateBtn").style.display="none";
}


//Enter Navigation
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

</script>

</body>
</html>