<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

// AUTO REF
function generateRef(){
    return "REF".time();
}

// SAVE
if(isset($_POST['save'])){
    $item_no = $_POST['item_no'];
    $description = $_POST['description'];
    $qty = $_POST['qty'];
    $cost_price = $_POST['cost_price'];
    $sale_price = $_POST['sale_price'];
    $date = $_POST['date'];
    $previous_qty = $_POST['previous_qty'];
    $size = $_POST['size'];
    $status = $_POST['status'];

    $grand_cost = $qty * $cost_price;
    $grand_value = $qty * $sale_price;
    $reference_no = generateRef();

    mysqli_query($conn,"INSERT INTO stock_adjust 
    (item_no,description,qty,cost_price,sale_price,date,previous_qty,grand_cost,grand_value,size,reference_no,status)
    VALUES 
    ('$item_no','$description','$qty','$cost_price','$sale_price','$date','$previous_qty','$grand_cost','$grand_value','$size','$reference_no','$status')");
}

// UPDATE
if(isset($_POST['update'])){
    $id = $_POST['id'];

    $grand_cost = $_POST['qty'] * $_POST['cost_price'];
    $grand_value = $_POST['qty'] * $_POST['sale_price'];

    mysqli_query($conn,"UPDATE stock_adjust SET 
    item_no='{$_POST['item_no']}',
    description='{$_POST['description']}',
    qty='{$_POST['qty']}',
    cost_price='{$_POST['cost_price']}',
    sale_price='{$_POST['sale_price']}',
    date='{$_POST['date']}',
    previous_qty='{$_POST['previous_qty']}',
    grand_cost='$grand_cost',
    grand_value='$grand_value',
    size='{$_POST['size']}',
    status='{$_POST['status']}'
    WHERE id='$id'");
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM stock_adjust WHERE id=".$_GET['delete']);
}

// SEARCH
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $query = "SELECT * FROM stock_adjust WHERE item_no LIKE '%$search%' ORDER BY id DESC";
}else{
    $query = "SELECT * FROM stock_adjust ORDER BY id DESC";
}

// DASHBOARD
$total = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(grand_value) as total FROM stock_adjust"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock Adjust</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#eef2f7;padding:20px;}
.card{border-radius:15px;box-shadow:0px 10px 20px rgba(0,0,0,0.1);}
.card-header{background:#0d6efd;color:white;text-align:center;font-size:20px;}
</style>
</head>
<body>

<div class="container">

<!-- DASHBOARD -->
<div class="card mb-3">
<div class="card-header">📊 Total Stock Value: Rs. <?php echo number_format($total,2); ?></div>
</div>

<!-- FORM -->
<div class="card mb-4">
<div class="card-header">Stock Form</div>
<div class="card-body">

<form method="POST" id="form">

<input type="hidden" name="id" id="id">

<div class="row g-2">

<div class="col-md-3">
<label>Item</label>
<input list="items" name="item_no" id="item_no" class="form-control">
<datalist id="items">
<?php
$resItems = mysqli_query($conn,"SELECT DISTINCT item_no FROM stock_adjust");
while($i=mysqli_fetch_assoc($resItems)){
echo "<option value='{$i['item_no']}'>";
}
?>
</datalist>
</div>

<div class="col-md-3">
<label>Description</label>
<input type="text" name="description" id="description" class="form-control">
</div>

<div class="col-md-2">
<label>Qty</label>
<input type="number" name="qty" id="qty" class="form-control">
</div>

<div class="col-md-2">
<label>Cost</label>
<input type="number" step="0.01" name="cost_price" id="cost_price" class="form-control">
</div>

<div class="col-md-2">
<label>Sale</label>
<input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control">
</div>

<div class="col-md-3">
<label>Date</label>
<input type="date" name="date" id="date" class="form-control">
</div>

<div class="col-md-3">
<label>Prev Qty</label>
<input type="number" name="previous_qty" id="previous_qty" class="form-control">
</div>

<div class="col-md-3">
<label>Size</label>
<input type="text" name="size" id="size" class="form-control">
</div>

<div class="col-md-3">
<label>Status</label>
<select name="status" id="status" class="form-control">
<option>Active</option>
<option>Inactive</option>
</select>
</div>

<div class="col-md-3">
<label>Grand Cost</label>
<input type="text" id="grand_cost" class="form-control" readonly>
</div>

<div class="col-md-3">
<label>Grand Value</label>
<input type="text" id="grand_value" class="form-control" readonly>
</div>

</div>

<div class="text-center mt-3">
<button name="save" id="saveBtn" class="btn btn-success">Save</button>
<button name="update" id="updateBtn" class="btn btn-warning">Update</button>
<button type="button" onclick="window.print()" class="btn btn-dark">Print</button>
</div>

</form>

</div>
</div>

<!-- SEARCH -->
<form method="GET" class="mb-2">
<input type="text" name="search" placeholder="Search Item..." class="form-control">
</form>

<!-- TABLE -->
<div class="card">
<div class="card-header">Stock List</div>
<div class="card-body">

<table class="table table-bordered table-sm">
<thead class="table-dark">
<tr>
<th>ID</th><th>Item</th><th>Qty</th><th>Value</th><th>Ref</th><th>Action</th>
</tr>
</thead>
<tbody>

<?php
$res = mysqli_query($conn,$query);
while($r=mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['item_no']}</td>
<td>{$r['qty']}</td>
<td>{$r['grand_value']}</td>
<td>{$r['reference_no']}</td>
<td>
<button class='btn btn-info btn-sm editBtn'>Edit</button>
<a href='?delete={$r['id']}' class='btn btn-danger btn-sm'>Delete</a>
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
let q = qty.value||0;
let c = cost_price.value||0;
let s = sale_price.value||0;

grand_cost.value = q*c;
grand_value.value = q*s;
}

qty.oninput=calc;
cost_price.oninput=calc;
sale_price.oninput=calc;

// EDIT
document.querySelectorAll(".editBtn").forEach(btn=>{
btn.onclick=function(){
let r=this.closest("tr").children;
id.value=r[0].innerText;
item_no.value=r[1].innerText;
qty.value=r[2].innerText;
grand_value.value=r[3].innerText;
}
});
</script>

</body>
</html>