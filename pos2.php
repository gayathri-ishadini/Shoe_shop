<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

function refNo(){
    return "REF".time();
}

if(isset($_POST['save'])){
    $ref = $_POST['ref_no'];
    $date = $_POST['date'];
    $total_amount = $_POST['total_amount'];

    mysqli_query($conn,"INSERT INTO invoices(ref_no,date,total_amount)
    VALUES('$ref','$date','$total_amount')");

    foreach($_POST['item_no'] as $i=>$item){

        if($item=="") continue;

        $desc = $_POST['description'][$i];

        for($s=38;$s<=43;$s++){
            $qty = $_POST['size'][$s][$i] ?? 0;
            $price = $_POST['price'][$i];

            if($qty > 0){
                $total = $qty * $price;

                mysqli_query($conn,"INSERT INTO invoice_items
                (ref_no,item_no,description,size,qty,price,total)
                VALUES
                ('$ref','$item','$desc','$s','$qty','$price','$total')");
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#eef2f7;}
.box{background:white;padding:15px;border-radius:10px;}
table input{width:100%;border:none;text-align:center;}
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

<h4>INVOICE</h4>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
<th>Item No</th>
<th>Description</th>

<?php for($i=38;$i<=43;$i++){ ?>
<th><?php echo $i; ?></th>
<?php } ?>

<th>Price</th>
<th>Total</th>
<th></th>
</tr>
</thead>

<tbody id="tbody">

<!-- ROW TEMPLATE -->
<tr>
<td><input name="item_no[]"></td>
<td><input name="description[]"></td>

<?php for($i=38;$i<=43;$i++){ ?>
<td><input type="number" name="size[<?php echo $i;?>][]" class="qty"></td>
<?php } ?>

<td><input type="number" name="price[]" class="price"></td>
<td><input class="row_total" readonly></td>

<td><button type="button" class="btn btn-danger remove">X</button></td>
</tr>

</tbody>
</table>

<button type="button" onclick="addRow()" class="btn btn-primary mb-2">Add Row</button>

<div class="text-end">
<h4>Total: Rs <span id="grand_total">0.00</span></h4>
<input type="hidden" name="total_amount" id="total_amount">
</div>

<button name="save" class="btn btn-success">Save</button>

</div>
</form>
</div>

<script>

// ADD ROW
function addRow(){
    let row = document.querySelector("#tbody tr").cloneNode(true);

    row.querySelectorAll("input").forEach(i=> i.value="");

    document.getElementById("tbody").appendChild(row);
}

// CALCULATE
document.addEventListener("input", function(e){

    if(e.target.classList.contains("qty") || e.target.classList.contains("price")){

        let row = e.target.closest("tr");

        let qtys = row.querySelectorAll(".qty");
        let price = row.querySelector(".price").value || 0;

        let sumQty = 0;

        qtys.forEach(q=>{
            sumQty += parseFloat(q.value) || 0;
        });

        let total = sumQty * price;
        row.querySelector(".row_total").value = total;

        calcTotal();
    }
});

// GRAND TOTAL
function calcTotal(){
    let rows = document.querySelectorAll(".row_total");
    let sum = 0;

    rows.forEach(r=>{
        sum += parseFloat(r.value) || 0;
    });

    document.getElementById("grand_total").innerText = sum.toFixed(2);
    document.getElementById("total_amount").value = sum.toFixed(2);
}

// REMOVE ROW
document.addEventListener("click", function(e){
    if(e.target.classList.contains("remove")){
        e.target.closest("tr").remove();
        calcTotal();
    }
});

// ENTER NAVIGATION (IMPORTANT)
document.addEventListener("keydown", function(e){

    if(e.key === "Enter"){
        e.preventDefault();

        let inputs = Array.from(document.querySelectorAll("input"));
        let index = inputs.indexOf(document.activeElement);

        if(index > -1 && index < inputs.length-1){
            inputs[index+1].focus();
        }
    }

});

</script>

</body>
</html>