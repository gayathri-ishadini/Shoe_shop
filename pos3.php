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

    foreach($_POST['item_no'] as $i=>$item){

        if($item=="") continue;

        $desc = $_POST['description'][$i];
        $size = $_POST['size'][$i];
        $qty = $_POST['qty'][$i];
        $price = $_POST['price'][$i];
        $total = $qty * $price;

        mysqli_query($conn,"INSERT INTO invoice_items
        (ref_no,item_no,description,size,qty,price,total)
        VALUES
        ('$ref','$item','$desc','$size','$qty','$price','$total')");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>POS Invoice</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#eef2f7;}
.box{
    background:white;
    padding:15px;
    border-radius:10px;
}
.size-grid input{
    width:60px;
    text-align:center;
}
.table input{
    border:none;
    width:100%;
}
</style>
</head>

<body>

<div class="container-fluid mt-3">
<form method="POST">

<div class="row">

<!-- LEFT -->
<div class="col-md-4">
<div class="box">

<label>Date</label>
<input type="date" name="date" class="form-control mb-2" required>

<label>Ref No</label>
<input type="text" name="ref_no" value="<?php echo refNo(); ?>" class="form-control mb-3" readonly>

<input type="text" id="item_no" placeholder="Item No" class="form-control mb-2">
<input type="text" id="description" placeholder="Description" class="form-control mb-2">

<label>Price</label>
<input type="number" id="price" class="form-control mb-2">

<label>Sizes</label>

<!-- GRID -->
<div class="d-flex gap-2 size-grid mb-2" id="sizeGrid">
<?php for($i=38;$i<=43;$i++){ ?>
<div>
<label><?php echo $i; ?></label>
<input type="number" class="qty-box" data-index="<?php echo $i; ?>">
</div>
<?php } ?>
</div>

<button type="button" onclick="addItem()" class="btn btn-primary w-100">ADD</button>

</div>
</div>

<!-- RIGHT -->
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
<h4>Total: Rs <span id="grand_total">0.00</span></h4>
<input type="hidden" name="total_amount" id="total_amount">
</div>

<div class="text-end mt-2">
<button name="save" class="btn btn-success">Save</button>
<button type="button" onclick="window.print()" class="btn btn-secondary">Print</button>
</div>

</div>
</div>

</div>

</form>
</div>

<script>

// 🔥 GRID ENTER FLOW (IMPORTANT)
let sizeInputs = document.querySelectorAll(".qty-box");

sizeInputs.forEach((input, index) => {

    input.addEventListener("keydown", function(e){

        if(e.key === "Enter"){
            e.preventDefault();

            // next input
            if(index < sizeInputs.length - 1){
                sizeInputs[index + 1].focus();
            }else{
                // last input -> back to first
                sizeInputs[0].focus();
            }
        }

    });

});

// ADD ITEM
function addItem(){

    let item = item_no.value;
    let desc = description.value;
    let priceVal = price.value;

    let sizes = document.querySelectorAll(".qty-box");

    sizes.forEach(input=>{
        let qty = input.value;

        if(qty > 0){

            let size = input.previousElementSibling.innerText;
            let total = qty * priceVal;

            let row = `
            <tr>
            <td>
                <input name="item_no[]" value="${item}">
                <input type="hidden" name="description[]" value="${desc}">
                ${desc}
            </td>
            <td><input name="size[]" value="${size}"></td>
            <td><input name="qty[]" value="${qty}" class="qty"></td>
            <td><input name="price[]" value="${priceVal}" class="price"></td>
            <td><input name="total[]" value="${total}" class="row_total" readonly></td>
            <td><button type="button" class="btn btn-danger btn-sm remove">X</button></td>
            </tr>`;

            tbody.insertAdjacentHTML("beforeend",row);
        }

        input.value="";
    });

    calcTotal();
}

// AUTO CALC
document.addEventListener("input",function(e){
    if(e.target.classList.contains("qty") || e.target.classList.contains("price")){
        let row = e.target.closest("tr");
        let q = row.querySelector(".qty").value || 0;
        let p = row.querySelector(".price").value || 0;

        row.querySelector(".row_total").value = q * p;
        calcTotal();
    }
});

// TOTAL
function calcTotal(){
    let totals = document.querySelectorAll(".row_total");
    let sum = 0;

    totals.forEach(t=>{
        sum += parseFloat(t.value) || 0;
    });

    grand_total.innerText = sum.toFixed(2);
    total_amount.value = sum.toFixed(2);
}

// REMOVE
document.addEventListener("click",function(e){
    if(e.target.classList.contains("remove")){
        e.target.closest("tr").remove();
        calcTotal();
    }
});

// GLOBAL ENTER FLOW
document.addEventListener("keydown",function(e){

    if(e.key==="Enter" && !e.target.classList.contains("qty-box")){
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