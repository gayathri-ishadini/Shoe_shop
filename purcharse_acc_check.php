<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

$msg = "";

// SAVE
if(isset($_POST['save'])){
    mysqli_query($conn,"INSERT INTO purcharse_acc_check
    (cus_id,invoice_no,net_amount,check_pay,date_check,status,check_no)
    VALUES
    ('{$_POST['cus_id']}','{$_POST['invoice_no']}','{$_POST['net_amount']}',
     '{$_POST['check_pay']}','{$_POST['date_check']}','{$_POST['status']}','{$_POST['check_no']}')");

    $msg = "Saved Successfully!";
}

// UPDATE
if(isset($_POST['update'])){
    mysqli_query($conn,"UPDATE purcharse_acc_check SET
    cus_id='{$_POST['cus_id']}',
    invoice_no='{$_POST['invoice_no']}',
    net_amount='{$_POST['net_amount']}',
    check_pay='{$_POST['check_pay']}',
    date_check='{$_POST['date_check']}',
    status='{$_POST['status']}',
    check_no='{$_POST['check_no']}'
    WHERE id='{$_POST['id']}'");

    $msg = "Updated Successfully!";
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM purcharse_acc_check WHERE id=".$_GET['delete']);
    $msg = "Deleted Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Purchase Account Check</title>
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
    background:#0d6efd;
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
<div id="msgBox" class="alert alert-success text-center">
    <?php echo $msg; ?>
</div>
<?php } ?>

<div class="card mb-4 mx-auto" style="max-width:750px;">
<div class="card-header">Purchase Account Check Form</div>
<div class="card-body">

<form method="POST" id="form">
<input type="hidden" name="id" id="id">

<div class="row g-2">

<div class="col-6">
<label>Customer ID</label>
<input type="text" name="cus_id" id="cus_id" class="form-control">
</div>

<div class="col-6">
<label>Invoice No</label>
<input type="text" name="invoice_no" id="invoice_no" class="form-control">
</div>

<div class="col-6">
<label>Net Amount</label>
<input type="number" step="0.01" name="net_amount" id="net_amount" class="form-control">
</div>

<div class="col-6">
<label>Check Pay</label>
<input type="number" step="0.01" name="check_pay" id="check_pay" class="form-control">
</div>

<div class="col-6">
<label>Date Check</label>
<input type="date" name="date_check" id="date_check" class="form-control">
</div>

<div class="col-6">
<label>Status</label>
<select name="status" id="status" class="form-control">
<option value="Pending">Pending</option>
<option value="Cleared">Cleared</option>
<option value="Bounced">Bounced</option>
</select>
</div>

<div class="col-12">
<label>Check No</label>
<input type="text" name="check_no" id="check_no" class="form-control">
</div>

</div>

<div class="text-center mt-3">
<button type="submit" name="save" id="saveBtn" class="btn btn-success">Save</button>
<button type="submit" name="update" id="updateBtn" class="btn btn-warning" style="display:none;">Update</button>
<button type="button" onclick="newForm()" class="btn btn-primary">New</button>
<button type="button" id="resetBtn" class="btn btn-secondary">Reset</button>
</div>

</form>

</div>
</div>

<div class="card">
<div class="card-header">Purchase Account Check List</div>
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Invoice</th>
<th>Net</th>
<th>Check Pay</th>
<th>Date</th>
<th>Status</th>
<th>Check No</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res = mysqli_query($conn,"SELECT * FROM purcharse_acc_check ORDER BY id DESC");
while($row = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$row['id']}</td>
<td>{$row['cus_id']}</td>
<td>{$row['invoice_no']}</td>
<td>{$row['net_amount']}</td>
<td>{$row['check_pay']}</td>
<td>{$row['date_check']}</td>
<td>{$row['status']}</td>
<td>{$row['check_no']}</td>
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
cus_id.value = row[1].innerText;
invoice_no.value = row[2].innerText;
net_amount.value = row[3].innerText;
check_pay.value = row[4].innerText;
date_check.value = row[5].innerText;
status.value = row[6].innerText;
check_no.value = row[7].innerText;

document.getElementById("saveBtn").style.display="none";
document.getElementById("updateBtn").style.display="inline-block";
});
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

// RESET (FULL CLEAR + HIDE MESSAGE)
document.getElementById("resetBtn").addEventListener("click", function(){

// clear form
document.getElementById("form").reset();

// clear hidden id
document.getElementById("id").value = "";

// reset buttons
document.getElementById("saveBtn").style.display="inline-block";
document.getElementById("updateBtn").style.display="none";

// hide message
let msg = document.getElementById("msgBox");
if(msg){
    msg.style.display = "none";
}

// focus first field
document.getElementById("cus_id").focus();
});

// NEW (reload)
function newForm(){
window.location.href = window.location.pathname;
}
</script>

</body>
</html>