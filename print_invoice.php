<?php
$data = json_decode($_GET['data'], true);

$total = $_GET['total'] ?? 0;
$paid = $_GET['paid'] ?? 0;
$balance = $_GET['balance'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Print</title>
    <style>
        body {
            width: 300px;
            font-family: monospace;
        }
        table {
            width: 100%;
            font-size: 12px;
        }
        th, td {
            text-align: left;
        }
    </style>
</head>

<body onload="window.print()">

<h3 style="text-align:center;">INVOICE</h3>

<p>
Date: <?php echo date("Y-m-d"); ?><br>
Time: <?php echo date("H:i:s"); ?>
</p>

<hr>

<table>
<tr>
    <th>Item</th>
    <th>Qty</th>
    <th>Total</th>
</tr>

<?php
$totalQty = 0;
$subtotal = 0;

foreach($data as $row){

    $totalQty += $row['qty'];
    $subtotal += $row['total'];

    echo "<tr>
        <td>{$row['code']}<br>{$row['desc']} ({$row['size']})</td>
        <td>{$row['qty']}</td>
        <td>{$row['total']}</td>
    </tr>";
}
?>

</table>

<hr>

<p>
Total Qty: <?php echo $totalQty; ?><br>
Subtotal: <?php echo $subtotal; ?><br><br>

<b>Total Bill: <?php echo $total; ?></b><br>
Paid: <?php echo $paid; ?><br>
Balance: <?php echo $balance; ?>
</p>

<hr>

<p style="text-align:center;">Thank You!</p>

</body>
</html>