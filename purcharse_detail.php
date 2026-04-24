<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$msg = "";

// SAVE
if(isset($_POST['save'])){
    $sql = "INSERT INTO purcharse_detail
    (purcharce_order_no, item_barcode, item_no, description, size, Qty, Cost, price, discount_normal, discount_normal_rate, total, discount_special, disc_cash, discount_other, grand_cost, grand_profit)
    VALUES
    ('{$_POST['purcharce_order_no']}','{$_POST['item_barcode']}','{$_POST['item_no']}','{$_POST['description']}','{$_POST['size']}','{$_POST['Qty']}','{$_POST['Cost']}','{$_POST['price']}','{$_POST['discount_normal']}','{$_POST['discount_normal_rate']}','{$_POST['total']}','{$_POST['discount_special']}','{$_POST['disc_cash']}','{$_POST['discount_other']}','{$_POST['grand_cost']}','{$_POST['grand_profit']}')";

    if(mysqli_query($conn,$sql)){
        $msg = "Saved Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}

// UPDATE
if(isset($_POST['update'])){
    $sql = "UPDATE purcharse_detail SET
    purcharce_order_no='{$_POST['purcharce_order_no']}',
    item_barcode='{$_POST['item_barcode']}',
    item_no='{$_POST['item_no']}',
    description='{$_POST['description']}',
    size='{$_POST['size']}',
    Qty='{$_POST['Qty']}',
    Cost='{$_POST['Cost']}',
    price='{$_POST['price']}',
    discount_normal='{$_POST['discount_normal']}',
    discount_normal_rate='{$_POST['discount_normal_rate']}',
    total='{$_POST['total']}',
    discount_special='{$_POST['discount_special']}',
    disc_cash='{$_POST['disc_cash']}',
    discount_other='{$_POST['discount_other']}',
    grand_cost='{$_POST['grand_cost']}',
    grand_profit='{$_POST['grand_profit']}'
    WHERE id='{$_POST['id']}'";

    if(mysqli_query($conn,$sql)){
        $msg = "Updated Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}

// DELETE
if(isset($_GET['delete'])){
    if(mysqli_query($conn,"DELETE FROM purcharse_detail WHERE id=".$_GET['delete'])){
        $msg = "Deleted Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Purchase Detail</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background: linear-gradient(135deg,#e3f2fd,#f8f9fa);padding:20px;}
.card{border:none;border-radius:15px;box-shadow:0px 10px 25px rgba(0,0,0,0.1);}
.card-header{background:#0d6efd;color:white;text-align:center;font-weight:bold;font-size:22px;}
</style>
</head>
<body>

<div class="container">

<?php if($msg != ""){ ?>
<div class="alert alert-success text-center"><?php echo $msg; ?></div>
<?php } ?>

<!-- FORM -->
<div class="card mb-4">
<div class="card-header">Purchase Detail Form</div>
<div class="card-body">

<form method="POST" id="form">
<input type="hidden" name="id" id="id">

<div class="row g-2">

<div class="col-6"><label>Order No</label><input type="text" name="purcharce_order_no" id="purcharce_order_no" class="form-control"></div>
<div class="col-6"><label>Item Barcode</label><input type="text" name="item_barcode" id="item_barcode" class="form-control"></div>
<div class="col-6"><label>Item No</label><input type="text" name="item_no" id="item_no" class="form-control"></div>
<div class="col-6"><label>Description</label><input type="text" name="description" id="description" class="form-control"></div>
<div class="col-6"><label>Size</label><input type="text" name="size" id="size" class="form-control"></div>
<div class="col-6"><label>Qty</label><input type="number" step="1" name="Qty" id="Qty" class="form-control"></div>
<div class="col-6"><label>Cost</label><input type="number" step="0.01" name="Cost" id="Cost" class="form-control"></div>
<div class="col-6"><label>Price</label><input type="number" step="0.01" name="price" id="price" class="form-control"></div>
<div class="col-6"><label>Discount Normal</label><input type="number" step="0.01" name="discount_normal" id="discount_normal" class="form-control" readonly></div>
<div class="col-6"><label>Discount Rate %</label><input type="number" step="0.01" name="discount_normal_rate" id="discount_normal_rate" class="form-control"></div>
<div class="col-6"><label>Total</label><input type="number" step="0.01" name="total" id="total" class="form-control" readonly></div>
<div class="col-6"><label>Discount Special</label><input type="number" step="0.01" name="discount_special" id="discount_special" class="form-control"></div>
<div class="col-6"><label>Discount Cash</label><input type="number" step="0.01" name="disc_cash" id="disc_cash" class="form-control"></div>
<div class="col-6"><label>Discount Other</label><input type="number" step="0.01" name="discount_other" id="discount_other" class="form-control"></div>
<div class="col-6"><label>Grand Cost</label><input type="number" step="0.01" name="grand_cost" id="grand_cost" class="form-control" readonly></div>
<div class="col-6"><label>Grand Profit</label><input type="number" step="0.01" name="grand_profit" id="grand_profit" class="form-control" readonly></div>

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
<div class="card-header">Purchase Detail List</div>
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th><th>Order No</th><th>Item Barcode</th><th>Item No</th><th>Description</th><th>Size</th><th>Qty</th><th>Cost</th><th>Price</th><th>Total</th><th>Grand Cost</th><th>Grand Profit</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM purcharse_detail ORDER BY id DESC");
if($res){
    while($row = mysqli_fetch_assoc($res)){
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['purcharce_order_no']}</td>
        <td>{$row['item_barcode']}</td>
        <td>{$row['item_no']}</td>
        <td>{$row['description']}</td>
        <td>{$row['size']}</td>
        <td>{$row['Qty']}</td>
        <td>{$row['Cost']}</td>
        <td>{$row['price']}</td>
        <td>{$row['total']}</td>
        <td>{$row['grand_cost']}</td>
        <td>{$row['grand_profit']}</td>
        <td>
        <button class='btn btn-info btn-sm editBtn'>Edit</button>
        <a href='?delete={$row['id']}' class='btn btn-danger btn-sm' onclick='return confirmDelete()'>Delete</a>
        </td>
        </tr>";
    }
}
?>
</tbody>
</table>
</div>
</div>

</div>

<script>
// DELETE CONFIRM
function confirmDelete(){return confirm("Are you sure you want to delete this record?");}

// EDIT
document.querySelectorAll(".editBtn").forEach(btn=>{
btn.addEventListener("click",function(){
let row = this.closest("tr").children;
id.value=row[0].innerText;
purcharce_order_no.value=row[1].innerText;
item_barcode.value=row[2].innerText;
item_no.value=row[3].innerText;
description.value=row[4].innerText;
size.value=row[5].innerText;
Qty.value=row[6].innerText;
Cost.value=row[7].innerText;
price.value=row[8].innerText;
total.value=row[9].innerText;
grand_cost.value=row[10].innerText;
grand_profit.value=row[11].innerText;
saveBtn.style.display="none";
updateBtn.style.display="inline-block";
});
});

// AUTO CALCULATION
function calcFields(){
    let qty=parseFloat(Qty.value)||0;
    let cost=parseFloat(Cost.value)||0;
    let priceF=parseFloat(price.value)||0;
    let discRate=parseFloat(discount_normal_rate.value)||0;
    let discSpecial=parseFloat(discount_special.value)||0;
    let discCash=parseFloat(disc_cash.value)||0;
    let discOther=parseFloat(discount_other.value)||0;

    discount_normal.value=(priceF*discRate/100).toFixed(2);
    total.value=(qty*(priceF - discount_normal.value)).toFixed(2);
    grand_cost.value=(qty*cost + discSpecial + discCash + discOther).toFixed(2);
    grand_profit.value=(total.value - grand_cost.value).toFixed(2);
}

// Attach calculation on input change
[Qty, Cost, price, discount_normal_rate, discount_special, disc_cash, discount_other].forEach(el=>{
    el.addEventListener("input",calcFields);
});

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

// RESET ALL
function resetAll(){window.location.href=window.location.pathname;}
function newForm(){window.location.href=window.location.pathname;}
</script>

</body>
</html>