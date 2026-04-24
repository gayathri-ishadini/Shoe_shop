<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
</head>

<body>

<div class="container mt-4">

	 
	  <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Invoice</h4>
        <a href="dashboard.php" class="btn btn-light btn-sm text-primary fw-bold">&larr; Back</a>
    </div>
	 
	 
	 

    <!-- ✅ MESSAGE BOX -->
    <div id="msgBox"></div>

    <!-- ✅ FORM (CHANGED) -->
    <form id="invoiceForm">

        <div class="row">

            <div class="col-md-3">
                <label>Date</label>
                <input type="date" name="date" class="form-control" required>
            </div>

            <div class="col-md-3">
                <label>Barcode</label>
                <input type="text" name="barcode" class="form-control">
            </div>

            <div class="col-md-3">
                <label>GRN No</label>
                <input type="text" name="grn_no" class="form-control">
            </div>

            <div class="col-md-3">
                <label>Item Code</label>
                <select id="item_code_select" class="form-control" style="width:100%"></select>
            </div>

        </div>

        <hr>

        <table class="table table-bordered" id="itemTable">
            <thead>
                <tr>
                    <th>Item Code</th>
                    <th>Description</th>
                    <th>Size</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <hr>

        <div class="row">

            <div class="col-md-3">
                <label>Total Items</label>
                <input type="text" id="no_items" class="form-control" readonly>
            </div>

            <div class="col-md-3">
                <label>Total Qty</label>
                <input type="text" id="no_qty" class="form-control" readonly>
            </div>

            <div class="col-md-3">
                <label>Total</label>
                <input type="text" id="subtotal" class="form-control" readonly>
            </div>

        </div>

        <hr>

        <div class="row">

            <div class="col-md-3">
                <label>Total (View)</label>
                <input type="text" id="total_sale_view" class="form-control" readonly>
            </div>

            <div class="col-md-3">
                <label>Paid Amount</label>
                <input type="number" name="paid_amount" id="paid_amount" class="form-control" oninput="calcBalance()">
            </div>

            <div class="col-md-3">
                <label>Balance</label>
                <input type="text" name="balance" id="balance" class="form-control" readonly>
            </div>

        </div>

        <input type="hidden" name="total_sale" id="total_sale">

        <br>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success">Completed</button>
            <button type="reset" class="btn btn-warning">Cancel</button>
            <button type="button" onclick="goPrint()" class="btn btn-secondary">Print</button>
        </div>

    </form>

    <hr>

    <h4>Saved Invoices</h4>

    <table class="table table-bordered" id="savedTable">
        <thead>
            <tr>
                <th>Date</th>
                <th>Barcode</th>
                <th>Item Code</th>
                <th>GRN No</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Balance</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

// ✅ AJAX SUBMIT
$("#invoiceForm").on("submit", function(e){
    e.preventDefault();

    calc(); // ensure latest values

    let formData = new FormData(this);

    fetch("save_invoice.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(res => {

        if(res.status === "success"){

            $("#msgBox").html(`
                <div class="alert alert-success">
                    ${res.message}
                </div>
            `);

            // reset
            $("#invoiceForm")[0].reset();
            $("#itemTable tbody").html("");

            calc();

            loadInvoices();

            // auto hide
            setTimeout(() => {
                $("#msgBox").html("");
            }, 3000);
        }
    });
});


// PRINT
function goPrint(){
    let rows = document.querySelectorAll("#itemTable tbody tr");
    let items = [];

    rows.forEach(row => {
        items.push({
            code: row.querySelector("input[name='item_code[]']").value,
            desc: row.querySelector("input[name='description[]']").value,
            size: row.querySelector("input[name='size[]']").value,
            qty: row.querySelector(".qty").value,
            price: row.querySelector(".price").value,
            total: row.querySelector(".total").value
        });
    });

    let data = encodeURIComponent(JSON.stringify(items));

    let paid = $("#paid_amount").val();
    let balance = $("#balance").val();
    let total = $("#total_sale").val();

    window.open(
        "print_invoice.php?data="+data+"&paid="+paid+"&balance="+balance+"&total="+total,
        "_blank"
    );
}


// SELECT2
$(document).ready(function () {

    $("#item_code_select").select2({
        placeholder: "Search item code",
        allowClear: true,
        width: "100%",
        ajax: {
            url: "fetch_items.php",
            dataType: "json",
            delay: 250,
            data: function (params) {
                return { query: params.term || "" };
            },
            processResults: function (data) {
                return { results: data };
            }
        }
    });

    loadInvoices();
});


// ADD ITEM
$("#item_code_select").on("change", function () {

    let code = $(this).val();
    if (!code) return;

    fetch("get_item.php?code=" + code)
        .then(res => res.json())
        .then(data => {

            $("#itemTable tbody").append(`
                <tr>
                    <td><input name="item_code[]" value="${code}" class="form-control" readonly></td>
                    <td><input name="description[]" value="${data.description || ''}" class="form-control"></td>
                    <td><input name="size[]" class="form-control"></td>
                    <td><input name="qty[]" class="form-control qty" oninput="calc()"></td>
                    <td><input name="price[]" class="form-control price" oninput="calc()"></td>
                    <td><input name="total[]" class="form-control total" readonly></td>
                    <td><button type="button" class="btn btn-danger" onclick="removeRow(this)">X</button></td>
                </tr>
            `);

            calc();
            $("#item_code_select").val(null).trigger('change');
        });
});

function removeRow(btn){
    $(btn).closest("tr").remove();
    calc();
}


// CALC
function calc(){

    let rows = document.querySelectorAll("#itemTable tbody tr");

    let subtotal = 0;
    let totalQty = 0;

    rows.forEach(row => {

        let q = parseFloat(row.querySelector(".qty")?.value) || 0;
        let p = parseFloat(row.querySelector(".price")?.value) || 0;

        let t = q * p;

        row.querySelector(".total").value = t;

        subtotal += t;
        totalQty += q;
    });

    $("#subtotal").val(subtotal);
    $("#total_sale").val(subtotal);
    $("#total_sale_view").val(subtotal);

    $("#no_items").val(rows.length);
    $("#no_qty").val(totalQty);

    calcBalance();
}


// BALANCE
function calcBalance(){

    let total = parseFloat($("#total_sale").val()) || 0;
    let paid = parseFloat($("#paid_amount").val()) || 0;

    let balance = total - paid;

    $("#balance").val(balance);
}


// LOAD INVOICES
function loadInvoices(){

    fetch("load_invoices.php")
        .then(res => res.json())
        .then(data => {

            let tbody = $("#savedTable tbody");
            tbody.html("");

            data.forEach(inv => {

                tbody.append(`
                    <tr>
                        <td>${inv.date}</td>
                        <td>${inv.barcode}</td>
                        <td>${inv.item_codes || ''}</td>
                        <td>${inv.grn_no}</td>
                        <td>${inv.total_sale}</td>
                        <td>${inv.paid_amount || 0}</td>
                        <td>${inv.balance || 0}</td>
                    </tr>
                `);
            });
        });
}

// ===============================
// 🔥 ENTER KEY NAVIGATION SYSTEM
// ===============================

// 1️⃣ General Enter navigation (input → next input)
$(document).on("keydown", "input, select", function(e){

    if(e.key === "Enter"){
        e.preventDefault();

        let inputs = $("input, select").filter(":visible");
        let index = inputs.index(this);

        if(index > -1 && index < inputs.length - 1){
            inputs.eq(index + 1).focus();
        }
    }
});


// 2️⃣ Qty → Price direct jump
$(document).on("keydown", ".qty", function(e){
    if(e.key === "Enter"){
        e.preventDefault();
        $(this).closest("tr").find(".price").focus();
    }
});


// 3️⃣ Price → back to item select (add new item flow)
$(document).on("keydown", ".price", function(e){
    if(e.key === "Enter"){
        e.preventDefault();
        $("#item_code_select").focus();
    }
});


// 4️⃣ Paid amount → submit form
$("#paid_amount").on("keydown", function(e){
    if(e.key === "Enter"){
        e.preventDefault();
        $("#invoiceForm").submit();
    }
});


// 5️⃣ Auto focus start (optional)
$(document).ready(function(){
    $("#item_code_select").focus();
});

</script>

</body>
</html>