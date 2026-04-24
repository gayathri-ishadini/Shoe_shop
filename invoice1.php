<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

function refNo(){
    return "REF".time();
}

// SAVE
if(isset($_POST['save'])){
    $ref = $_POST['ref_no'];
    $date = $_POST['date'];
    $total_qty = $_POST['total_qty'];
    $total_amount = $_POST['total_amount'];

    mysqli_query($conn,"INSERT INTO invoices(ref_no,date,total_qty,total_amount)
    VALUES('$ref','$date','$total_qty','$total_amount')");

    foreach($_POST['item_id'] as $i=>$item){
        if($item=="") continue;

        $size = $_POST['size'][$i];
        $qty = $_POST['qty'][$i];
        $price = $_POST['price'][$i];
        $total = $qty * $price;

        mysqli_query($conn,"INSERT INTO invoice_items
        (ref_no,item_id,size,qty,price,total)
        VALUES
        ('$ref','$item','$size','$qty','$price','$total')");
    }
}

// LOAD DATA
$items = mysqli_query($conn,"SELECT * FROM items");
$sizes = mysqli_query($conn,"SELECT * FROM sizes");
?>

<!DOCTYPE html>
<html>
<head>
<title>Shoe POS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#eef2f7;}
.box{
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}
.size-box input{
    width:60px;
    text-align:center;
}
.table input{border:none;width:100%;}
</style>
</head>

<body>

<div class="container-fluid mt-3">
<form method="POST">

<div class="row">

<!-- LEFT PANEL -->
<div class="col-md-4">
<div class="box">

<label>Date</label>
<input type="date" name="date" class="form-control mb-2" required>

<label>Ref No</label>
<input type="text" name="ref_no" value="<?php echo refNo(); ?>" class="form-control mb-3" readonly>

<label>Item</label>
<select id="item_id" class="form-control mb-2">
<option value="">Select Item</option>
<?php while($i=mysqli_fetch_assoc($items)){ ?>
<option value="<?php echo $i['id']; ?>"><?php echo $i['item_name']; ?></option>
<?php } ?>
</select>

<label>Price</label>
<input type="number" id="price" class="form-control mb-2">

<!-- SIZE GRID -->
<label>Sizes</label>
<div class="d-flex flex-wrap gap-2 size-box mb-2">

<?php
$sizes2 = mysqli_query($conn,"SELECT * FROM sizes");
while($s=mysqli_fetch_assoc($sizes2)){
?>
<div>
<label><?php echo $s['size']; ?></label>
<input type="number" class="qty" data-size="<?php echo $s['size']; ?>">
</div>
<?php } ?>

</div>

<button type="button" onclick="addItem()" class="btn btn-primary w-100">ADD</button>

</div>
</div>

<!-- RIGHT PANEL -->
<div class="col-md-8">
<div class="box">

<h4>INVOICE</h4>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
<th>Item</th>
<th>Size</th>
<th>Qty</th>
<th>Price</th>
<th>Total</th>
<th></th>
</tr>
</thead>

<tbody id="tbody"></tbody>

</table>

<div class="text-end">
<h5>Total Qty: <span id="total_qty">0</span></h5>
<h4>Total: Rs <span id="total_amount">0.00</span></h4>

<input type="hidden" name="total_qty" id="total_qty_input">
<input type="hidden" name="total_amount" id="total_amount_input">
</div>

<button name="save" class="btn btn-success">Save Invoice</button>

</div>
</div>

</div>

</form>
</div>

<script>

// ADD MULTI SIZE
function addItem(){
    let itemSelect = document.getElementById("item_id");
    let itemText = itemSelect.options[itemSelect.selectedIndex].text;
    let itemVal = itemSelect.value;
    let price = document.getElementById("price").value;

    document.querySelectorAll(".qty").forEach(q=>{
        let qty = q.value;
        if(qty > 0){

            let size = q.dataset.size;
            let total = qty * price;

            let row = `
            <tr>
            <td><input name="item_id[]" value="${itemVal}"> ${itemText}</td>
            <td><input name="size[]" value="${size}"></td>
            <td><input name="qty[]" value="${qty}" class="qty2"></td>
            <td><input name="price[]" value="${price}" class="price"></td>
            <td><input name="total[]" value="${total}" class="row_total" readonly></td>
            <td><button type="button" class="btn btn-danger btn-sm remove">X</button></td>
            </tr>`;

            tbody.insertAdjacentHTML("beforeend",row);
        }

        q.value = "";
    });

    calcTotal();
}

// AUTO CALC
document.addEventListener("input",function(e){
    if(e.target.classList.contains("qty2") || e.target.classList.contains("price")){
        let row = e.target.closest("tr");
        let qty = row.querySelector(".qty2").value || 0;
        let price = row.querySelector(".price").value || 0;

        row.querySelector(".row_total").value = qty * price;
        calcTotal();
    }
});

// TOTAL
function calcTotal(){
    let totals = document.querySelectorAll(".row_total");
    let qtys = document.querySelectorAll(".qty2");

    let sum = 0;
    let totalQty = 0;

    totals.forEach(t=> sum += parseFloat(t.value) || 0);
    qtys.forEach(q=> totalQty += parseInt(q.value) || 0);

    total_amount.innerText = sum.toFixed(2);
    total_qty.innerText = totalQty;

    total_amount_input.value = sum;
    total_qty_input.value = totalQty;
}

// REMOVE
document.addEventListener("click",function(e){
    if(e.target.classList.contains("remove")){
        e.target.closest("tr").remove();
        calcTotal();
    }
});

// ENTER NAVIGATION
document.addEventListener("keydown",function(e){
    if(e.key==="Enter"){
        e.preventDefault();
        let inputs = Array.from(document.querySelectorAll("input,select"));
        let i = inputs.indexOf(document.activeElement);
        if(i > -1 && i < inputs.length-1){
            inputs[i+1].focus();
        }
    }
});

</script>

</body>
</html>