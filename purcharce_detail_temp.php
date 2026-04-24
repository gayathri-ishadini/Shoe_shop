<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");
if(!$conn){ die("Connection Failed: " . mysqli_connect_error()); }

$msg = "";
$edit_id = 0;
$edit_data = [];

// LOAD data for edit
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn,"SELECT * FROM purcharse_detail_temp WHERE id=$edit_id");
    if($r=mysqli_fetch_assoc($res)){
        $edit_data = $r;
    }
}

// SAVE NEW
if(isset($_POST['save'])){
    $tqty = 0; $tcost = 0; $tdisc = 0; $ttotal = 0;
    $size_qtys = [];
    for($i=1;$i<=12;$i++){
        $q = intval($_POST["size".$i."_qty"]);
        $size_qtys[$i] = $q;
        $tqty += $q;
    }
    $cost = floatval($_POST['cost']);
    $price = floatval($_POST['price']);
    $disc_rate = floatval($_POST['disc_normal']);
    $tcost = $tqty * $cost;
    $tdisc = 0;
    foreach($size_qtys as $qty){
        $tdisc += $qty * ($price * $disc_rate/100);
    }
    $ttotal = $tqty * $price - $tdisc;

    $sql = "INSERT INTO purcharse_detail_temp
    (porder_no, item_no, description, cost, price, " . implode(",", array_map(fn($i)=>"size$i", range(1,12))) . ", tqty, tcost_price, disc_normal, tdisc_normal, ttotal)
    VALUES
    ('{$_POST['porder_no']}','{$_POST['item_no']}','{$_POST['description']}','{$cost}','{$price}'," .
    implode(",", array_map(fn($i)=>"'".$size_qtys[$i]."'", range(1,12))) . ", '{$tqty}', '{$tcost}', '{$disc_rate}', '{$tdisc}', '{$ttotal}')";
    
    mysqli_query($conn,$sql) ? $msg="Saved Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// UPDATE existing
if(isset($_POST['update'])){
    $update_id = intval($_POST['edit_id']);
    $tqty = 0; $tcost = 0; $tdisc = 0; $ttotal = 0;
    $size_qtys = [];
    for($i=1;$i<=12;$i++){
        $q = intval($_POST["size".$i."_qty"]);
        $size_qtys[$i] = $q;
        $tqty += $q;
    }
    $cost = floatval($_POST['cost']);
    $price = floatval($_POST['price']);
    $disc_rate = floatval($_POST['disc_normal']);
    $tcost = $tqty * $cost;
    $tdisc = 0;
    foreach($size_qtys as $qty){
        $tdisc += $qty * ($price * $disc_rate/100);
    }
    $ttotal = $tqty * $price - $tdisc;

    $update_sql = "UPDATE purcharse_detail_temp SET
    porder_no='{$_POST['porder_no']}', item_no='{$_POST['item_no']}', description='{$_POST['description']}',
    cost='{$cost}', price='{$price}', " . implode(",", array_map(fn($i)=>"size$i='".$size_qtys[$i]."'", range(1,12))) . ",
    tqty='{$tqty}', tcost_price='{$tcost}', disc_normal='{$disc_rate}', tdisc_normal='{$tdisc}', ttotal='{$ttotal}'
    WHERE id={$update_id}";

    mysqli_query($conn,$update_sql) ? $msg="Updated Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM purcharse_detail_temp WHERE id=".intval($_GET['delete'])) ? $msg="Deleted Successfully!" : $msg="Error: ".mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Purchase Detail Temp</title>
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
<div class="card-header"><?= $edit_id ? "Edit Purchase Detail" : "Purchase Detail Form" ?></div>
<div class="card-body">
<form method="POST" id="form">
<div class="row g-2">
<div class="col-4"><label>Order No</label><input type="text" name="porder_no" class="form-control" value="<?= $edit_data['porder_no'] ?? '' ?>"></div>
<div class="col-4"><label>Item No</label><input type="text" name="item_no" class="form-control" value="<?= $edit_data['item_no'] ?? '' ?>"></div>
<div class="col-4"><label>Description</label><input type="text" name="description" class="form-control" value="<?= $edit_data['description'] ?? '' ?>"></div>
<div class="col-4"><label>Cost</label><input type="number" step="0.01" name="cost" id="cost" class="form-control" value="<?= $edit_data['cost'] ?? '' ?>"></div>
<div class="col-4"><label>Price</label><input type="number" step="0.01" name="price" id="price" class="form-control" value="<?= $edit_data['price'] ?? '' ?>"></div>
<div class="col-4"><label>Discount %</label><input type="number" step="0.01" name="disc_normal" id="disc_normal" class="form-control" value="<?= $edit_data['disc_normal'] ?? '' ?>"></div>

<?php for($i=1;$i<=12;$i++): 
$val = $edit_data['size'.$i] ?? 0;
?>
<div class="col-2"><label>Size <?=$i?></label><input type="number" min="0" step="1" name="size<?=$i?>_qty" id="size<?=$i?>" class="form-control size-field" value="<?= $val ?>"></div>
<?php endfor; ?>

<div class="col-4"><label>Total Qty</label><input type="number" id="tqty" class="form-control" readonly></div>
<div class="col-4"><label>Total Cost</label><input type="number" id="tcost" class="form-control" readonly></div>
<div class="col-4"><label>Total Discount</label><input type="number" id="tdisc" class="form-control" readonly></div>
<div class="col-4"><label>Total Amount</label><input type="number" id="ttotal" class="form-control" readonly></div>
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

<div class="card">
<div class="card-header">Purchase Detail List</div>
<div class="card-body">
<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th><th>Order No</th><th>Item No</th><th>Description</th>
<?php for($i=1;$i<=12;$i++) echo "<th>S$i</th>"; ?>
<th>TQty</th><th>TCost</th><th>Discount</th><th>Total</th><th>Action</th>
</tr>
</thead>
<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM purcharse_detail_temp ORDER BY id DESC");
while($r=mysqli_fetch_assoc($res)){
    echo "<tr>
    <td>{$r['id']}</td>
    <td>{$r['porder_no']}</td>
    <td>{$r['item_no']}</td>
    <td>{$r['description']}</td>";
    for($i=1;$i<=12;$i++) echo "<td>{$r['size'.$i]}</td>";
    echo "<td>{$r['tqty']}</td><td>{$r['tcost_price']}</td><td>{$r['tdisc_normal']}</td><td>{$r['ttotal']}</td>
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
function calc(){
    let tqty=0, tdisc=0;
    let cost=parseFloat(document.getElementById("cost").value)||0;
    let price=parseFloat(document.getElementById("price").value)||0;
    let disc=parseFloat(document.getElementById("disc_normal").value)||0;

    for(let i=1;i<=12;i++){
        let val=parseInt(document.getElementById("size"+i).value)||0;
        tqty += val;
        tdisc += val*(price*disc/100);
    }
    let tcost = tqty*cost;
    let ttotal = tqty*price - tdisc;

    document.getElementById("tqty").value = tqty;
    document.getElementById("tcost").value = tcost.toFixed(2);
    document.getElementById("tdisc").value = tdisc.toFixed(2);
    document.getElementById("ttotal").value = ttotal.toFixed(2);
}

document.querySelectorAll(".size-field, #cost, #price, #disc_normal").forEach(el=>el.addEventListener("input",calc));
window.onload = calc;

// ✅ ENTER KEY MOVE TO NEXT FIELD
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("form");
    const focusable = form.querySelectorAll("input, select, textarea, button");

    form.addEventListener("keydown", function(e) {
        if (e.key === "Enter") {
            e.preventDefault(); // stop form submit

            let index = Array.prototype.indexOf.call(focusable, e.target);
            if (index > -1 && index < focusable.length - 1) {
                focusable[index + 1].focus();
            }
        }
    });
});

// Reset function
function resetForm(){
    window.location.href = '<?= $_SERVER['PHP_SELF'] ?>';
}

</script>
</body>
</html>