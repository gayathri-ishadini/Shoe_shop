<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");
if(!$conn){ die("Connection Failed: " . mysqli_connect_error()); }

$msg = "";
$edit_id = 0;
$edit_data = [];

// LOAD data for edit
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn,"SELECT * FROM purcharse_master WHERE id=$edit_id");
    if($r=mysqli_fetch_assoc($res)){
        $edit_data = $r;
    }
}

// SAVE NEW
if(isset($_POST['save'])){
    $pOrder_no = $_POST['pOrder_no'];
    $pDate = $_POST['pDate'];
    $sup_id = intval($_POST['sup_id']);
    $subtotal = floatval($_POST['subtotal']);
    $disc_special = floatval($_POST['disc_special']);
    $disc_cash = floatval($_POST['disc_cash']);
    $disc_other = floatval($_POST['disc_other']);
    $disc_cash_rate = floatval($_POST['disc_cash_rate']);
    $disc_special_rate = floatval($_POST['disc_special_rate']);
    $noOfitem = intval($_POST['noOfitem']);
    $noOfQty = intval($_POST['noOfQty']);
    $recDate = $_POST['recDate'];
    $total_Sale_value = floatval($_POST['total_Sale_value']);
    $expected_profit = floatval($_POST['expected_profit']);
    $net_amount = floatval($_POST['net_amount']);
    $cash_pay = floatval($_POST['cash_pay']);
    $check_pay = floatval($_POST['check_pay']);
    $credit_pay = floatval($_POST['credit_pay']);
    $date_check = $_POST['date_check'];
    $date_credit = $_POST['date_credit'];
    $status = $_POST['status'];
    $check_no = $_POST['check_no'];

    $sql = "INSERT INTO purcharse_master
    (pOrder_no,pDate,sup_id,subtotal,disc_special,disc_cash,disc_other,disc_cash_rate,disc_special_rate,
    noOfitem,noOfQty,recDate,total_Sale_value,expected_profit,net_amount,cash_pay,check_pay,credit_pay,
    date_check,date_credit,status,check_no)
    VALUES
    ('$pOrder_no','$pDate',$sup_id,$subtotal,$disc_special,$disc_cash,$disc_other,$disc_cash_rate,$disc_special_rate,
    $noOfitem,$noOfQty,'$recDate',$total_Sale_value,$expected_profit,$net_amount,$cash_pay,$check_pay,$credit_pay,
    '$date_check','$date_credit','$status','$check_no')";

    mysqli_query($conn,$sql) ? $msg="Saved Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// UPDATE existing
if(isset($_POST['update'])){
    $update_id = intval($_POST['edit_id']);
    $pOrder_no = $_POST['pOrder_no'];
    $pDate = $_POST['pDate'];
    $sup_id = intval($_POST['sup_id']);
    $subtotal = floatval($_POST['subtotal']);
    $disc_special = floatval($_POST['disc_special']);
    $disc_cash = floatval($_POST['disc_cash']);
    $disc_other = floatval($_POST['disc_other']);
    $disc_cash_rate = floatval($_POST['disc_cash_rate']);
    $disc_special_rate = floatval($_POST['disc_special_rate']);
    $noOfitem = intval($_POST['noOfitem']);
    $noOfQty = intval($_POST['noOfQty']);
    $recDate = $_POST['recDate'];
    $total_Sale_value = floatval($_POST['total_Sale_value']);
    $expected_profit = floatval($_POST['expected_profit']);
    $net_amount = floatval($_POST['net_amount']);
    $cash_pay = floatval($_POST['cash_pay']);
    $check_pay = floatval($_POST['check_pay']);
    $credit_pay = floatval($_POST['credit_pay']);
    $date_check = $_POST['date_check'];
    $date_credit = $_POST['date_credit'];
    $status = $_POST['status'];
    $check_no = $_POST['check_no'];

    $sql = "UPDATE purcharse_master SET 
        pOrder_no='$pOrder_no', pDate='$pDate', sup_id=$sup_id,
        subtotal=$subtotal, disc_special=$disc_special, disc_cash=$disc_cash, disc_other=$disc_other,
        disc_cash_rate=$disc_cash_rate, disc_special_rate=$disc_special_rate, noOfitem=$noOfitem, noOfQty=$noOfQty,
        recDate='$recDate', total_Sale_value=$total_Sale_value, expected_profit=$expected_profit, net_amount=$net_amount,
        cash_pay=$cash_pay, check_pay=$check_pay, credit_pay=$credit_pay, date_check='$date_check', date_credit='$date_credit',
        status='$status', check_no='$check_no' WHERE id=$update_id";

    mysqli_query($conn,$sql) ? $msg="Updated Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM purcharse_master WHERE id=".intval($_GET['delete'])) ? $msg="Deleted Successfully!" : $msg="Error: ".mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Purchase Master</title>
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
<div class="card-header"><?= $edit_id ? "Edit Purchase Master" : "Purchase Master Form" ?></div>
<div class="card-body">
<form method="POST" id="form">
<div class="row g-2">
<!-- Basic Fields -->
<div class="col-3"><label>Order No</label><input type="text" name="pOrder_no" class="form-control" value="<?= $edit_data['pOrder_no'] ?? '' ?>"></div>
<div class="col-3"><label>Date</label><input type="date" name="pDate" class="form-control" value="<?= $edit_data['pDate'] ?? '' ?>"></div>
<div class="col-3"><label>Supplier ID</label><input type="number" name="sup_id" class="form-control" value="<?= $edit_data['sup_id'] ?? '' ?>"></div>
<div class="col-3"><label>Rec Date</label><input type="date" name="recDate" class="form-control" value="<?= $edit_data['recDate'] ?? '' ?>"></div>

<div class="col-3"><label>No of Items</label><input type="number" id="noOfitem" name="noOfitem" class="form-control" value="<?= $edit_data['noOfitem'] ?? 0 ?>"></div>
<div class="col-3"><label>No of Qty</label><input type="number" id="noOfQty" name="noOfQty" class="form-control" value="<?= $edit_data['noOfQty'] ?? 0 ?>"></div>
<div class="col-3"><label>Subtotal</label><input type="number" step="0.01" id="subtotal" name="subtotal" class="form-control" value="<?= $edit_data['subtotal'] ?? 0 ?>"></div>
<div class="col-3"><label>Total Sale Value</label><input type="number" step="0.01" id="total_Sale_value" name="total_Sale_value" class="form-control" value="<?= $edit_data['total_Sale_value'] ?? 0 ?>"></div>

<!-- Discounts -->
<div class="col-3"><label>Disc Special</label><input type="number" step="0.01" id="disc_special" name="disc_special" class="form-control" value="<?= $edit_data['disc_special'] ?? 0 ?>"></div>
<div class="col-3"><label>Disc Cash</label><input type="number" step="0.01" id="disc_cash" name="disc_cash" class="form-control" value="<?= $edit_data['disc_cash'] ?? 0 ?>"></div>
<div class="col-3"><label>Disc Other</label><input type="number" step="0.01" id="disc_other" name="disc_other" class="form-control" value="<?= $edit_data['disc_other'] ?? 0 ?>"></div>
<div class="col-3"><label>Disc Cash Rate %</label><input type="number" step="0.01" id="disc_cash_rate" name="disc_cash_rate" class="form-control" value="<?= $edit_data['disc_cash_rate'] ?? 0 ?>"></div>
<div class="col-3"><label>Disc Special Rate %</label><input type="number" step="0.01" id="disc_special_rate" name="disc_special_rate" class="form-control" value="<?= $edit_data['disc_special_rate'] ?? 0 ?>"></div>

<!-- Payment -->
<div class="col-3"><label>Cash Pay</label><input type="number" step="0.01" id="cash_pay" name="cash_pay" class="form-control" value="<?= $edit_data['cash_pay'] ?? 0 ?>"></div>
<div class="col-3"><label>Check Pay</label><input type="number" step="0.01" id="check_pay" name="check_pay" class="form-control" value="<?= $edit_data['check_pay'] ?? 0 ?>"></div>
<div class="col-3"><label>Credit Pay</label><input type="number" step="0.01" id="credit_pay" name="credit_pay" class="form-control" value="<?= $edit_data['credit_pay'] ?? 0 ?>"></div>
<div class="col-3"><label>Date Check</label><input type="date" id="date_check" name="date_check" class="form-control" value="<?= $edit_data['date_check'] ?? '' ?>"></div>
<div class="col-3"><label>Date Credit</label><input type="date" id="date_credit" name="date_credit" class="form-control" value="<?= $edit_data['date_credit'] ?? '' ?>"></div>
<div class="col-3"><label>Status</label><input type="text" id="status" name="status" class="form-control" value="<?= $edit_data['status'] ?? 'Pending' ?>"></div>
<div class="col-3"><label>Check No</label><input type="text" id="check_no" name="check_no" class="form-control" value="<?= $edit_data['check_no'] ?? '' ?>"></div>

<div class="col-3"><label>Net Amount</label><input type="number" step="0.01" id="net_amount" name="net_amount" class="form-control" readonly></div>
<div class="col-3"><label>Expected Profit</label><input type="number" step="0.01" id="expected_profit" name="expected_profit" class="form-control" readonly></div>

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
<div class="card-header">Purchase Master List</div>
<div class="card-body">
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th><th>Order No</th><th>Date</th><th>Supplier</th><th>Subtotal</th><th>Total Sale</th><th>Net Amount</th><th>Expected Profit</th><th>Status</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM purcharse_master ORDER BY id DESC");
while($r=mysqli_fetch_assoc($res)){
    echo "<tr>
    <td>{$r['id']}</td>
    <td>{$r['pOrder_no']}</td>
    <td>{$r['pDate']}</td>
    <td>{$r['sup_id']}</td>
    <td>{$r['subtotal']}</td>
    <td>{$r['total_Sale_value']}</td>
    <td>{$r['net_amount']}</td>
    <td>{$r['expected_profit']}</td>
    <td>{$r['status']}</td>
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
// Auto calculate Net Amount and Expected Profit
function calcTotals(){
    let subtotal = parseFloat(document.getElementById("subtotal").value) || 0;
    let disc_special = parseFloat(document.getElementById("disc_special").value) || 0;
    let disc_cash = parseFloat(document.getElementById("disc_cash").value) || 0;
    let disc_other = parseFloat(document.getElementById("disc_other").value) || 0;
    let net = subtotal - disc_special - disc_cash - disc_other;
    document.getElementById("net_amount").value = net.toFixed(2);

    // expected profit example: 20% of net
    document.getElementById("expected_profit").value = (net*0.2).toFixed(2);
}

document.querySelectorAll("#subtotal,#disc_special,#disc_cash,#disc_other").forEach(el=>el.addEventListener("input",calcTotals));
window.onload = calcTotals;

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