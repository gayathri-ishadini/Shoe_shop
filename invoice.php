<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Stock Adjustment</title>

<style>
body{
    font-family: Arial;
    background:#f5f5f5;
}

.container{
    width:95%;
    margin:auto;
    background:white;
    padding:20px;
}

.row{
    display:flex;
    gap:5px;
    margin-bottom:5px;
}

input,select{
    padding:5px;
    text-align:center;
}

.box{
    border:2px solid orange;
    padding:10px;
}

button{
    padding:8px 15px;
    background:orange;
    border:none;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="container">

<h2>INVOICE - STOCK ADJUST</h2>

<!-- ITEM SELECT -->
<select id="item_no">
    <option value="">Select Item</option>
    <option value="Item1">Item 1</option>
    <option value="Item2">Item 2</option>
</select>

<!-- MAX SIZE -->
<input type="number" id="maxSize" placeholder="Enter Max Size (ex:30)">

<button onclick="generateSizes()">Generate</button>

<br><br>

<div class="box">

<!-- SIZE ROW -->
<div class="row" id="sizeRow"></div>

<!-- QTY -->
<div class="row" id="qtyRow"></div>

<!-- PRICE -->
<div class="row" id="priceRow"></div>

<!-- COST -->
<div class="row" id="costRow"></div>

<br>

<button onclick="addItem()">ADD</button>

</div>

<br>

<!-- TABLE -->
<table border="1" width="100%">
<thead>
<tr>
<th>Item</th>
<th>Total Qty</th>
<th>Total Cost</th>
</tr>
</thead>

<tbody id="tableBody"></tbody>
</table>

</div>

<script>

function generateSizes(){

    let max = parseInt(document.getElementById("maxSize").value);

    let sizeRow = document.getElementById("sizeRow");
    let qtyRow = document.getElementById("qtyRow");
    let priceRow = document.getElementById("priceRow");
    let costRow = document.getElementById("costRow");

    sizeRow.innerHTML = "";
    qtyRow.innerHTML = "";
    priceRow.innerHTML = "";
    costRow.innerHTML = "";

    // LEFT SIDE (29 → 1)
    for(let i = max-1; i >= 1; i--){
        sizeRow.innerHTML += <input value="${i}">;
        qtyRow.innerHTML += <input type="number" class="qty">;
        priceRow.innerHTML += <input type="number" class="price">;
        costRow.innerHTML += <input class="cost" readonly>;
    }

    // CENTER (30)
    sizeRow.innerHTML += <input value="${max}" style="background:#ffd;">;
    qtyRow.innerHTML += <input type="number" class="qty">;
    priceRow.innerHTML += <input type="number" class="price">;
    costRow.innerHTML += <input class="cost" readonly>;

    // RIGHT SIDE (1 → ...)
    for(let i = 1; i <= max-1; i++){
        sizeRow.innerHTML += <input value="${i}">;
        qtyRow.innerHTML += <input type="number" class="qty">;
        priceRow.innerHTML += <input type="number" class="price">;
        costRow.innerHTML += <input class="cost" readonly>;
    }

    calculate();
}

function calculate(){

    let qty = document.querySelectorAll(".qty");
    let price = document.querySelectorAll(".price");
    let cost = document.querySelectorAll(".cost");

    for(let i=0;i<qty.length;i++){

        qty[i].addEventListener("input", ()=>{
            cost[i].value = (qty[i].value * price[i].value) || 0;
        });

        price[i].addEventListener("input", ()=>{
            cost[i].value = (qty[i].value * price[i].value) || 0;
        });

    }
}

function addItem(){

    let item = document.getElementById("item_no").value;

    let qty = document.querySelectorAll(".qty");
    let cost = document.querySelectorAll(".cost");

    let totalQty = 0;
    let totalCost = 0;

    qty.forEach(q=>{
        totalQty += parseInt(q.value) || 0;
    });

    cost.forEach(c=>{
        totalCost += parseFloat(c.value) || 0;
    });

    let row = `
    <tr>
        <td>${item}</td>
        <td>${totalQty}</td>
        <td>${totalCost.toFixed(2)}</td>
    </tr>
    `;

    document.getElementById("tableBody").innerHTML += row;
}

</script>

</body>
</html>