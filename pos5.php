<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

// ✅ Check if user submitted a ref number via form
if(isset($_POST['submit_ref'])){
    $ref_input = mysqli_real_escape_string($conn, $_POST['ref_no']);

    // ✅ Fetch invoice
    $inv_query = mysqli_query($conn,"SELECT * FROM invoices WHERE ref_no='$ref_input'");
    if(!$inv_query || mysqli_num_rows($inv_query) == 0){
        $error = "❌ Invoice not found for Ref: $ref_input";
        $inv = null;
    } else {
        $inv = mysqli_fetch_assoc($inv_query);
        // ✅ Fetch items
        $items_query = mysqli_query($conn,"SELECT * FROM invoice_items WHERE ref_no='$ref_input'");
    }
} else {
    $inv = null;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Invoice Bill</title>
<style>
body{
    font-family: monospace;
    width:320px;
    margin:auto;
}

h3{text-align:center; margin-bottom:5px;}
p{font-size:14px;}

table{
    width:100%;
    border-collapse:collapse;
    font-size:13px;
}

th{
    border-bottom:1px solid #000;
    text-align:left;
}

td{
    padding:4px 2px;
    border-bottom:1px dashed #aaa;
}

.total{
    font-weight:bold;
    border-top:2px solid #000;
}

.center{text-align:center;}

button, input[type=text]{
    width:100%;
    padding:8px;
    margin-top:5px;
}

.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}

@media print{
    form, button{display:none;}
}
</style>
</head>
<body>

<h3>👟 SHOE SHOP</h3>

<?php
if(!$inv) {
    // Show form if invoice not loaded
?>
<form method="POST">
    <p class="center">Enter Reference No to view invoice:</p>
    <input type="text" name="ref_no" placeholder="REF123456" required>
    <button type="submit" name="submit_ref">View Invoice</button>
</form>
<?php
    if(isset($error)){
        echo "<p class='error'>$error</p>";
    }
} else {
    // Show invoice table
?>
<p>
Ref: <?php echo $inv['ref_no']; ?><br>
Date: <?php echo $inv['date']; ?>
</p>

<table>
<tr>
<th>Item</th>
<th>Size</th>
<th>Qty</th>
<th>Total</th>
</tr>

<?php
$grand_total = 0;
while($item = mysqli_fetch_assoc($items_query)){
    $grand_total += $item['total'];
?>
<tr>
<td><?php echo $item['item_no']; ?></td>
<td class="center"><?php echo $item['size']; ?></td>
<td class="center"><?php echo $item['qty']; ?></td>
<td><?php echo number_format($item['total'],2); ?></td>
</tr>
<?php } ?>

<tr class="total">
<td colspan="3">TOTAL</td>
<td><?php echo number_format($grand_total,2); ?></td>
</tr>
</table>

<p class="center">🙏 Thank You Come Again!</p>

<button onclick="window.print()">🖨 Print Bill</button>

<?php
} // end else
?>

</body>
</html>