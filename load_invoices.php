<?php
include "db.php";

header('Content-Type: application/json');

$sql = "
SELECT 
    i.date,
    i.barcode,
    GROUP_CONCAT(ii.item_code SEPARATOR ', ') AS item_codes,
    i.grn_no,
    i.total_sale,
    i.paid_amount,
    i.balance
FROM invoices i
LEFT JOIN invoice_items ii ON i.id = ii.invoice_id
GROUP BY i.id
ORDER BY i.id DESC
";

$result = mysqli_query($conn, $sql);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>