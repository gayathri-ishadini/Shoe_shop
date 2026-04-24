<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

function refNo(){
    return "REF".time();
}

// 🔍 SEARCH (AJAX)
if(isset($_GET['search'])){
    $term = $_GET['search'];

    $res = mysqli_query($conn,"SELECT * FROM item 
    WHERE item_no LIKE '%$term%' OR ref_no LIKE '%$term%' LIMIT 10");

    $data = [];
    while($row = mysqli_fetch_assoc($res)){
        $data[] = $row;
    }

    echo json_encode($data);
    exit;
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
<title>Invoice System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#eef2f7;}
.box{background:white;padding:15px;border-radius:10px;}

table{border-collapse:collapse;width:100%;}
th, td{border:1px solid #000;text-align:center;}
th{background:#f3f3f3;}

table input{
    width:100%;height:45px;border:none;text-align:center;
}

table input:focus{
    background:#ffeaa7;
    outline:none;
}
</style>
</head>

<body>

<div class="container mt-3">
<form method="POST">

<div class="box">

<div class="row mb-3">
  <div class="col">
    <label>Date</label>
    <input type="date" name="date" class="form-control" required>
  </div>

  <div class="col">
    <label>Reference No</label>
    <input type="text" name="ref_no" id="ref_no" value="<?php echo refNo(); ?>" class="form-control">
  </div>
</div>

<div class="row mb-3">
  <div class="col">
    <label>Item No / Ref Search</label>
    <input list="itemList" id="item_search" class="form-control" placeholder="Type Item No or Ref No">
    <datalist id="itemList"></datalist>
  </div>

  <div class="col">
    <label>Description</label>
    <input type="text" name="description" id="description" class="form-control">
  </div>

  <div class="col d-flex align-items-end">
    <button type="button" onclick="searchItem()" class="btn btn-primary w-100">Search</button>
  </div>
</div>

<input type="hidden" name="item_no" id="item_no">

<div class="mb-3">
  <label>Starting Size</label>
  <input type="number" id="size_start" class="form-control" value="30">
</div>

<h5>📊 Data Grid</h5>

<table id="invoiceTable">
<thead>
<tr id="sizeRow"><th>Size</th></tr>
<tr id="qtyRow"><th>Qty</th></tr>
<tr id="priceRow"><th>Price</th></tr>
<tr id="costRow"><th>Cost</th></tr>
</thead>
</table>

<div class="text-end mt-3">
<h4>Total: Rs <span id="grand_total">0.00</span></h4>
<input type="hidden" name="total_amount" id="total_amount">
</div>

<div class="text-end mt-2">
<button name="save" class="btn btn-success">Save</button>
</div>

</div>
</form>
</div>

<script>

// 🔍 AUTO DROPDOWN SEARCH
document.getElementById("item_search").addEventListener("input", function(){
    let val = this.value;

    fetch("?search=" + val)
    .then(res => res.json())
    .then(data => {
        let list = document.getElementById("itemList");
        list.innerHTML = "";

        data.forEach(item=>{
            let opt = document.createElement("option");
            opt.value = item.item_no + " | " + item.ref_no;
            list.appendChild(opt);
        });
    });
});

// 🔍 SELECT ITEM
function searchItem(){
    let val = document.getElementById("item_search").value;

    fetch("?search=" + val)
    .then(res => res.json())
    .then(data => {
        if(data.length > 0){
            let item = data[0];

            document.getElementById("item_no").value = item.item_no;
            document.getElementById("description").value = item.description;
            document.getElementById("ref_no").value = item.ref_no;
        }
    });
}

// SIZE
function generateSizes(start){
    let maxSize = 35;
    let total = 10;
    let sizes = [];

    let current = Number(start);

    for(let i=0;i<total;i++){
        sizes.push(current);
        current++;
        if(current > maxSize) current = 1;
    }

    return sizes;
}

// GRID
function buildGrid(){
    let start = document.getElementById("size_start").value;
    let sizes = generateSizes(start);

    let sizeRow = document.getElementById("sizeRow");
    let qtyRow = document.getElementById("qtyRow");
    let priceRow = document.getElementById("priceRow");
    let costRow = document.getElementById("costRow");

    sizeRow.innerHTML="<th>Size</th>";
    qtyRow.innerHTML="<th>Qty</th>";
    priceRow.innerHTML="<th>Price</th>";
    costRow.innerHTML="<th>Cost</th>";

    sizes.forEach(s=>{
        sizeRow.innerHTML += `<th>${s}<input type="hidden" name="sizes[]" value="${s}"></th>`;
        qtyRow.innerHTML += `<td><input type="number" class="qty" name="qty[]" value="0"></td>`;
        priceRow.innerHTML += `<td><input type="number" class="price" name="price[]" value="0"></td>`;
        costRow.innerHTML += `<td><input type="number" class="cost" readonly></td>`;
    });

    addEvents();
}

function addEvents(){
    let qty=document.querySelectorAll(".qty");
    let price=document.querySelectorAll(".price");

    qty.forEach((q,i)=> q.addEventListener("input",()=>calc(i)));
    price.forEach((p,i)=> p.addEventListener("input",()=>calc(i)));
}

function calc(i){
    let q=document.querySelectorAll(".qty")[i].value||0;
    let p=document.querySelectorAll(".price")[i].value||0;

    document.querySelectorAll(".cost")[i].value=q*p;
    calcTotal();
}

function calcTotal(){
    let total=0;
    document.querySelectorAll(".cost").forEach(c=>{
        total+=Number(c.value)||0;
    });

    document.getElementById("grand_total").innerText=total.toFixed(2);
    document.getElementById("total_amount").value=total.toFixed(2);
}

// INIT
window.onload=()=>{
    buildGrid();
    document.getElementById("size_start").addEventListener("input", buildGrid);
};

</script>

</body>
</html>