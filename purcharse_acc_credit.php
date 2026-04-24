<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

$msg = "";

// SAVE
if(isset($_POST['save'])){
    $sql = "INSERT INTO purcharse_acc_credit
    (cus_id,invoice_no,net_amount,check_pay,credit_pay,date_credit,status)
    VALUES
    ('{$_POST['cus_id']}','{$_POST['invoice_no']}','{$_POST['net_amount']}',
     '{$_POST['check_pay']}','{$_POST['credit_pay']}','{$_POST['date_credit']}','{$_POST['status']}')";

    if(mysqli_query($conn,$sql)){
        $msg = "Saved Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}

// UPDATE
if(isset($_POST['update'])){
    $sql = "UPDATE purcharse_acc_credit SET
    cus_id='{$_POST['cus_id']}',
    invoice_no='{$_POST['invoice_no']}',
    net_amount='{$_POST['net_amount']}',
    check_pay='{$_POST['check_pay']}',
    credit_pay='{$_POST['credit_pay']}',
    date_credit='{$_POST['date_credit']}',
    status='{$_POST['status']}'
    WHERE id='{$_POST['id']}'";

    if(mysqli_query($conn,$sql)){
        $msg = "Updated Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}

// DELETE
if(isset($_GET['delete'])){
    if(mysqli_query($conn,"DELETE FROM purcharse_acc_credit WHERE id=".$_GET['delete'])){
        $msg = "Deleted Successfully!";
    }else{
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Purchase Account Credit</title>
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
<div class="card-header">Purchase Account Credit Form</div>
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
<label>Credit Pay</label>
<input type="number" step="0.01" name="credit_pay" id="credit_pay" class="form-control">
</div>

<div class="col-6">
<label>Date Credit</label>
<input type="date" name="date_credit" id="date_credit" class="form-control">
</div>

<div class="col-12">
<label>Status</label>
<select name="status" id="status" class="form-control">
<option value="Pending">Pending</option>
<option value="Paid">Paid</option>
<option value="Partial">Partial</option>
</select>
</div>

</div>

<div class="text-center mt-3">
<button name="save" id="saveBtn" class="btn btn-success">Save</button>
<button name="update" id="updateBtn" class="btn btn-warning" style="display:none;">Update</button>

<!-- 🔥 RESET FIX -->
<button type="button" onclick="resetAll()" class="btn btn-secondary">Reset</button>

<button type="button" onclick="newForm()" class="btn btn-primary">New</button>
</div>

</form>

</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header">Purchase Account Credit List</div>
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Customer</th>
<th>Invoice</th>
<th>Net</th>
<th>Check Pay</th>
<th>Credit Pay</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php
$res = mysqli_query($conn,"SELECT * FROM purcharse_acc_credit ORDER BY id DESC");

if($res){
    while($row = mysqli_fetch_assoc($res)){
        echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['cus_id']}</td>
        <td>{$row['invoice_no']}</td>
        <td>{$row['net_amount']}</td>
        <td>{$row['check_pay']}</td>
        <td>{$row['credit_pay']}</td>
        <td>{$row['date_credit']}</td>
        <td>{$row['status']}</td>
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
function confirmDelete(){
    return confirm("Are you sure you want to delete this record?");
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
credit_pay.value = row[5].innerText;
date_credit.value = row[6].innerText;
status.value = row[7].innerText;

saveBtn.style.display="none";
updateBtn.style.display="inline-block";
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

// 🔥 RESET ALL (FORM + MESSAGE CLEAR)
function resetAll(){
    window.location.href = window.location.pathname;
}

// NEW
function newForm(){
    window.location.href = window.location.pathname;
}
</script>

</body>
</html>