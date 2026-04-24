<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$msg = "";

// REF GENERATE
function generateRef(){
    return "REF".time();
}

// SAVE
if(isset($_POST['save'])){

    $item_no = $_POST['item_no'] ?? '';
    $description = $_POST['description'] ?? '';

    $qty = floatval($_POST['qty'] ?? 0);
    $cost_price = floatval($_POST['cost_price'] ?? 0);
    $sale_price = floatval($_POST['sale_price'] ?? 0);
    $previous_qty = floatval($_POST['previous_qty'] ?? 0);

    $date = $_POST['date'] ?? '';
    $size = $_POST['item_size'] ?? '';
    $status = $_POST['status'] ?? '';

    $grand_cost = $qty * $cost_price;
    $grand_value = $qty * $sale_price;
    $reference_no = generateRef();

    $sql = "INSERT INTO stock_adjust
    (item_no,description,qty,cost_price,sale_price,date,previous_qty,grand_cost,grand_value,size,reference_no,status)
    VALUES
    ('$item_no','$description','$qty','$cost_price','$sale_price','$date','$previous_qty','$grand_cost','$grand_value','$size','$reference_no','$status')";

    if(mysqli_query($conn,$sql)){
        $msg = "Saved Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}

// UPDATE
if(isset($_POST['update'])){

    $id = $_POST['id'];

    $item_no = $_POST['item_no'] ?? '';
    $description = $_POST['description'] ?? '';

    $qty = floatval($_POST['qty'] ?? 0);
    $cost_price = floatval($_POST['cost_price'] ?? 0);
    $sale_price = floatval($_POST['sale_price'] ?? 0);
    $previous_qty = floatval($_POST['previous_qty'] ?? 0);

    $date = $_POST['date'] ?? '';
    $size = $_POST['item_size'] ?? '';
    $status = $_POST['status'] ?? '';

    $grand_cost = $qty * $cost_price;
    $grand_value = $qty * $sale_price;

    $sql = "UPDATE stock_adjust SET
    item_no='$item_no',
    description='$description',
    qty='$qty',
    cost_price='$cost_price',
    sale_price='$sale_price',
    date='$date',
    previous_qty='$previous_qty',
    grand_cost='$grand_cost',
    grand_value='$grand_value',
    size='$size',
    status='$status'
    WHERE id='$id'";

    if(mysqli_query($conn,$sql)){
        $msg = "Updated Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}

// DELETE
if(isset($_GET['delete'])){
    $id = $_GET['delete'];

    if(mysqli_query($conn,"DELETE FROM stock_adjust WHERE id='$id'")){
        $msg = "Deleted Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock Adjust</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#eef2f7;
    padding:20px;
}
.card{
    border-radius:15px;
    box-shadow:0px 10px 20px rgba(0,0,0,0.1);
}
.card-header{
    background:#0d6efd;
    color:white;
    text-align:center;
    font-size:22px;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="container">

<?php if($msg != ""){ ?>
<div class="alert alert-success text-center">
    <?php echo $msg; ?>
</div>
<?php } ?>

<!-- FORM -->
<div class="card mb-4">
<div class="card-header">Stock Adjust Form</div>
<div class="card-body">

<form method="POST" id="form">
<input type="hidden" name="id" id="id">
<input type="hidden" name="item_size" id="item_size_hidden">

<div class="row g-2">

<div class="col-md-3">
<label>Item No</label>
<input type="text" name="item_no" id="item_no" class="form-control">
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
<label>Cost Price</label>
<input type="number" step="0.01" name="cost_price" id="cost_price" class="form-control">
</div>

<div class="col-md-2">
<label>Sale Price</label>
<input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control">
</div>

<div class="col-md-3">
<label>Date</label>
<input type="date" name="date" id="date" class="form-control">
</div>

<div class="col-md-3">
<label>Previous Qty</label>
<input type="number" name="previous_qty" id="previous_qty" class="form-control">
</div>

<div class="col-md-3">
<label>Item Size</label>
<select id="item_size_select" class="form-control">
<?php for($i=1;$i<=12;$i++){ echo "<option value='$i'>$i</option>"; } ?>
<option value="other">Other</option>
</select>
<input type="text" id="item_size_other" class="form-control mt-2" style="display:none;">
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
<button name="update" id="updateBtn" class="btn btn-warning" style="display:none;">Update</button>

<button type="button" onclick="resetAll()" class="btn btn-secondary">Reset</button>
<button type="button" onclick="newForm()" class="btn btn-primary">New</button>
</div>

</form>

</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header">Stock List</div>
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Item No</th>
<th>Description</th>
<th>Qty</th>
<th>Cost</th>
<th>Sale</th>
<th>Date</th>
<th>Prev Qty</th>
<th>Grand Cost</th>
<th>Grand Value</th>
<th>Size</th>
<th>Ref</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res = mysqli_query($conn,"SELECT * FROM stock_adjust ORDER BY id DESC");

while($r = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['item_no']}</td>
<td>{$r['description']}</td>
<td>{$r['qty']}</td>
<td>{$r['cost_price']}</td>
<td>{$r['sale_price']}</td>
<td>{$r['date']}</td>
<td>{$r['previous_qty']}</td>
<td>{$r['grand_cost']}</td>
<td>{$r['grand_value']}</td>
<td>{$r['size']}</td>
<td>{$r['reference_no']}</td>
<td>{$r['status']}</td>
<td>
<button class='btn btn-info btn-sm editBtn'>Edit</button>
<a href='?delete={$r['id']}' class='btn btn-danger btn-sm' onclick='return confirmDelete()'>Delete</a>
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
// DELETE
function confirmDelete(){
    return confirm("Are you sure?");
}

// EDIT
document.querySelectorAll(".editBtn").forEach(btn=>{
btn.onclick = function(){

let r = this.closest("tr").children;

id.value = r[0].innerText;
item_no.value = r[1].innerText;
description.value = r[2].innerText;
qty.value = r[3].innerText;
cost_price.value = r[4].innerText;
sale_price.value = r[5].innerText;
date.value = r[6].innerText;
previous_qty.value = r[7].innerText;
grand_cost.value = r[8].innerText;
grand_value.value = r[9].innerText;
item_size_other.value = r[10].innerText;
status.value = r[12].innerText;

saveBtn.style.display="none";
updateBtn.style.display="inline-block";
};
});

// CALC
function calc(){
let q = parseFloat(qty.value)||0;
let c = parseFloat(cost_price.value)||0;
let s = parseFloat(sale_price.value)||0;

grand_cost.value = (q*c).toFixed(2);
grand_value.value = (q*s).toFixed(2);
}

qty.oninput = calc;
cost_price.oninput = calc;
sale_price.oninput = calc;

// SIZE
item_size_select.onchange = function(){
if(this.value==="other"){
item_size_other.style.display="block";
}else{
item_size_other.style.display="none";
item_size_other.value = this.value;
}
};

// RESET
function resetAll(){
location.reload();
}

// NEW
function newForm(){
location.reload();
}

// ENTER NAV
document.getElementById("form").addEventListener("keydown",function(e){
if(e.key==="Enter"){
e.preventDefault();
let f=this.querySelectorAll("input,select");
let i=[...f].indexOf(e.target);
if(i>-1 && i<f.length-1){
f[i+1].focus();
}
}
});
</script>

</body>
</html>