<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

function refNo(){
    return "REF".time();
}

// SAVE
if(isset($_POST['save'])){

    $ref = $_POST['ref_no'];
    $date = $_POST['date'];
    $total_amount = $_POST['total_amount'];

    mysqli_query($conn,"INSERT INTO invoices(ref_no,date,total_amount)
    VALUES('$ref','$date','$total_amount')");

    if(isset($_POST['qty'])){
        foreach($_POST['qty'] as $i=>$q){

            $item = $_POST['item_no'];
            $desc = $_POST['description'];
            $size = $_POST['sizes'][$i];
            $qty = $q;
            $price = $_POST['price'][$i];

            if($qty > 0){
                $total = $qty * $price;

                mysqli_query($conn,"INSERT INTO invoice_items
                (ref_no,item_no,description,size,qty,price,total)
                VALUES
                ('$ref','$item','$desc','$size','$qty','$price','$total')");
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Advanced Invoice</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#eef2f7;}
.box{background:white;padding:15px;border-radius:10px;}
table input{text-align:center;border:none;width:100%;}
th{text-align:center;}
</style>
</head>

<body>

<div class="container mt-3">
<form method="POST">

<div class="box">

<div class="row mb-3">
<div class="col">
<input type="date" name="date" class="form-control" required>
</div>
<div class="col">
<input type="text" name="ref_no" value="<?php echo refNo(); ?>" class="form-control" readonly>
</div>
</div>

<!-- ITEM SEARCH -->
<div class="row mb-3">
<div class="col">
<input type="text" id="item_no" name="item_no" placeholder="Item No / Search" class="form-control">
</div>

<div class="col">
<input type="text" id="description" name="description" placeholder="Description" class="form-control">
</div>

<div class="col">
<button type="button" class="btn btn-primary w-100" onclick="loadItem()">Search</button>
</div>
</div>

<h5>INVOICE GRID</h5>

<table class="table table-bordered">

<tr>
<th>Size</th>
<?php for($i=38;$i<=43;$i++){ ?>
<th>
    <?php echo $i; ?>
    <input type="hidden" name="sizes[]" value="<?php echo $i; ?>">
</th>
<?php } ?>
</tr>

<tr>
<th>Qty</th>
<?php for($i=38;$i<=43;$i++){ ?>
<td><input type="number" name="qty[]" class="qty"></td>
<?php } ?>
</tr>

<tr>
<th>Price</th>
<?php for($i=38;$i<=43;$i++){ ?>
<td><input type="number" name="price[]" class="price"></td>
<?php } ?>
</tr>

<tr>
<th>Cost</th>
<?php for($i=38;$i<=43;$i++){ ?>
<td><input class="cost" readonly></td>
<?php } ?>
</tr>

</table>

<div class="text-end">
<h4>Total: Rs <span id="grand_total">0.00</span></h4>
<input type="hidden" name="total_amount" id="total_amount">
</div>

<div class="text-end mt-2">
<button name="save" class="btn btn-success">Save</button>
<button type="button" onclick="window.print()" class="btn btn-secondary">Print</button>
</div>

</div>
</form>
</div>

<script>

// 🔍 DEMO SEARCH (manual fill)
function loadItem(){
    // sample data (later DB connect karanna puluwan)
    document.getElementById("description").value = "Sample Shoe";
}

// AUTO CALC
document.addEventListener("input", function(){

    let qtys = document.querySelectorAll(".qty");
    let prices = document.querySelectorAll(".price");
    let costs = document.querySelectorAll(".cost");

    let grand = 0;

    for(let i=0;i<qtys.length;i++){

        let q = qtys[i].value || 0;
        let p = prices[i].value || 0;

        let total = q * p;

        costs[i].value = total;
        grand += total;
    }

    document.getElementById("grand_total").innerText = grand.toFixed(2);
    document.getElementById("total_amount").value = grand.toFixed(2);
});

// ENTER NAVIGATION (GRID STYLE)
document.addEventListener("keydown", function(e){

    if(e.key === "Enter"){
        e.preventDefault();

        let inputs = Array.from(document.querySelectorAll("input"));
        let i = inputs.indexOf(document.activeElement);

        if(i > -1 && i < inputs.length-1){
            inputs[i+1].focus();
        }
    }
});

</script>

</body>
</html>