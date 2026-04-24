<?php
include "db.php";

header('Content-Type: application/json');

$date = $_POST['date'] ?? '';
$barcode = $_POST['barcode'] ?? '';
$grn_no = $_POST['grn_no'] ?? '';
$total_sale = $_POST['total_sale'] ?? 0;
$paid_amount = $_POST['paid_amount'] ?? 0;
$balance = $_POST['balance'] ?? 0;

$item_codes = $_POST['item_code'] ?? [];
$qtys = $_POST['qty'] ?? [];
$prices = $_POST['price'] ?? [];
$totals = $_POST['total'] ?? [];

// ❗ Validation
if ($date == '') {
    echo json_encode([
        "status" => "error",
        "message" => "Date is required"
    ]);
    exit;
}

// 🔥 MAIN INVOICE
$sql = "INSERT INTO invoices (date, barcode, grn_no, total_sale, paid_amount, balance)
        VALUES ('$date', '$barcode', '$grn_no', '$total_sale', '$paid_amount', '$balance')";

if (!mysqli_query($conn, $sql)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invoice save failed"
    ]);
    exit;
}

$invoice_id = mysqli_insert_id($conn);

// 🔥 ITEMS SAVE
for ($i = 0; $i < count($item_codes); $i++) {

    $item_code = $item_codes[$i];
    $qty = $qtys[$i] ?? 0;
    $price = $prices[$i] ?? 0;
    $total = $totals[$i] ?? 0;

    if ($item_code == '') continue;

    $sql2 = "INSERT INTO invoice_items (invoice_id, item_code, qty, price, total)
             VALUES ('$invoice_id', '$item_code', '$qty', '$price', '$total')";

    mysqli_query($conn, $sql2);
}

// ✅ SUCCESS RESPONSE
echo json_encode([
    "status" => "success",
    "message" => "Invoice Saved Successfully"
]);
?>