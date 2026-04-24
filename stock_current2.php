<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$msg = "";

// SAVE
if(isset($_POST['save'])){

    $barcode = $_POST['item_barcode'] ?? '';
    $item_no = $_POST['item_no'] ?? '';
    $size = $_POST['item_size'] ?? '';
    $description = $_POST['description'] ?? '';

    $qty = floatval($_POST['qty'] ?? 0);
    $cost_price = floatval($_POST['cost_price'] ?? 0);
    $sale_price = floatval($_POST['sale_price'] ?? 0);

    $grand_cost = $qty * $cost_price;

    $sql = "INSERT INTO stock_current
    (item_barcode,item_no,item_size,description,qty,cost_price,sale_price,grand_cost)
    VALUES
    ('$barcode','$item_no','$size','$description','$qty','$cost_price','$sale_price','$grand_cost')";

    if(mysqli_query($conn,$sql)){
        $msg = "Saved Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}

// UPDATE
if(isset($_POST['update'])){

    $id = $_POST['id'];

    $barcode = $_POST['item_barcode'] ?? '';
    $item_no = $_POST['item_no'] ?? '';
    $size = $_POST['item_size'] ?? '';
    $description = $_POST['description'] ?? '';

    $qty = floatval($_POST['qty'] ?? 0);
    $cost_price = floatval($_POST['cost_price'] ?? 0);
    $sale_price = floatval($_POST['sale_price'] ?? 0);

    $grand_cost = $qty * $cost_price;

    $sql = "UPDATE stock_current SET
    item_barcode='$barcode',
    item_no='$item_no',
    item_size='$size',
    description='$description',
    qty='$qty',
    cost_price='$cost_price',
    sale_price='$sale_price',
    grand_cost='$grand_cost'
    WHERE id='$id'";

    if(mysqli_query($conn,$sql)){
        $msg = "Updated Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}

// DELETE
if(isset($_GET['delete'])){
    if(mysqli_query($conn,"DELETE FROM stock_current WHERE id=".$_GET['delete'])){
        $msg = "Deleted Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Stock Current</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#e3f2fd,#f8f9fa);
    padding:20px;
}
.card{
    border:none;
    border-radius:15px;
    box-shadow:0px 10px 25px rgba(0,0,0,0.1);
}
.card-header{
    background:#198754;
    color:white;
    text-align:center;
    font-weight:bold;
    font-size:22px;
}
</style>
</head>

<body>

<div class="container">

<?php if($msg != ""){ ?>
<div class="alert alert-info text-center">
    <?php echo $msg; ?>
</div>
<?php } ?>

<!-- FORM -->
<div class="card mb-4 mx-auto" style="max-width:750px;">
<div class="card-header">Stock Current Form</div>
<div class="card-body">

<form method="POST" id="form">
<input type="hidden" name="id" id="id">

<div class="row g-2">

<div class="col-6">
<label>Barcode</label>
<input type="text" name="item_barcode" id="item_barcode" class="form-control">
</div>

<div class="col-6">
<label>Item No</label>
<input type="text" name="item_no" id="item_no" class="form-control">
</div>

<div class="col-6">
<label>Item Size</label>
<select id="item_size_select" class="form-control">
<?php for($i=1;$i<=12;$i++){ echo "<option value='$i'>$i</option>"; } ?>
<option value="other">Other</option>
</select>
<input type="text" name="item_size" id="item_size_other" class="form-control mt-2" style="display:none;">
</div>

<div class="col-6">
<label>Description</label>
<input type="text" name="description" id="description" class="form-control">
</div>

<div class="col-4">
<label>Qty</label>
<input type="number" name="qty" id="qty" class="form-control">
</div>

<div class="col-4">
<label>Cost Price</label>
<input type="number" step="0.01" name="cost_price" id="cost_price" class="form-control">
</div>

<div class="col-4">
<label>Sale Price</label>
<input type="number" step="0.01" name="sale_price" id="sale_price" class="form-control">
</div>

<div class="col-6">
<label>Grand Cost</label>
<input type="text" id="grand_cost" class="form-control" readonly>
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
<div class="card-header">Stock Current List</div>
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Barcode</th>
<th>Item No</th>
<th>Size</th>
<th>Description</th>
<th>Qty</th>
<th>Cost</th>
<th>Sale</th>
<th>Grand Cost</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res = mysqli_query($conn,"SELECT * FROM stock_current ORDER BY id DESC");

while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['item_barcode']}</td>
<td>{$row['item_no']}</td>
<td>{$row['item_size']}</td>
<td>{$row['description']}</td>
<td>{$row['qty']}</td>
<td>{$row['cost_price']}</td>
<td>{$row['sale_price']}</td>
<td>{$row['grand_cost']}</td>
<td>
<button class='btn btn-info btn-sm editBtn'>Edit</button>
<a href='?delete={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirmDelete()'>Delete</a>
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
// DELETE CONFIRM
function confirmDelete(){
    return confirm("Are you sure?");
}

// EDIT
document.querySelectorAll(".editBtn").forEach(btn=>{
btn.addEventListener("click",function(){
let row = this.closest("tr").children;

id.value = row[0].innerText;
item_barcode.value = row[1].innerText;
item_no.value = row[2].innerText;
item_size_other.value = row[3].innerText;
description.value = row[4].innerText;
qty.value = row[5].innerText;
cost_price.value = row[6].innerText;
sale_price.value = row[7].innerText;

calc();

saveBtn.style.display="none";
updateBtn.style.display="inline-block";
});
});

// CALC
function calc(){
    let q = parseFloat(qty.value) || 0;
    let c = parseFloat(cost_price.value) || 0;
    grand_cost.value = (q*c).toFixed(2);
}

qty.oninput = calc;
cost_price.oninput = calc;

// SIZE
item_size_select.onchange = function(){
    if(this.value === "other"){
        item_size_other.style.display="block";
    } else {
        item_size_other.style.display="none";
        item_size_other.value = this.value;
    }
};

// RESET
function resetAll(){
    window.location.href = window.location.pathname;
}

// NEW
function newForm(){
    window.location.href = window.location.pathname;
}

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

</script>

</body>
</html>