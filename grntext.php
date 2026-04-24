<?php
// DB connection
$conn = new mysqli("localhost", "root", "", "grn_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Save GRN and Items
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['grn_date'];
    $item_nos = $_POST['item_no'];
    $sizes = $_POST['size'];
    $qtys = $_POST['qty'];
    $prices = $_POST['price'];
    $costs = $_POST['cost'];
    $discounts = $_POST['discount'];

    // Insert into grn table
    $stmt = $conn->prepare("INSERT INTO grn (grn_date) VALUES (?)");
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $grn_id = $stmt->insert_id;
    $stmt->close();

    // Insert items
    $stmt = $conn->prepare("INSERT INTO grn_items (grn_id, item_no, size, qty, price, cost, discount) VALUES (?, ?, ?, ?, ?, ?, ?)");
    for ($i=0; $i<count($item_nos); $i++) {
        if (!empty($item_nos[$i])) {
            $stmt->bind_param("issiddd", $grn_id, $item_nos[$i], $sizes[$i], $qtys[$i], $prices[$i], $costs[$i], $discounts[$i]);
            $stmt->execute();
        }
    }
    $stmt->close();

    echo "<p style='color:green;'>GRN saved successfully with ID: $grn_id</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple GRN Form</title>
</head>
<body>
    <h2>Good Received Note (GRN)</h2>

    <form method="POST" action="">
        Date: <input type="date" name="grn_date" required value="<?php echo date('Y-m-d'); ?>"><br><br>

        <table border="1" cellpadding="5">
            <tr>
                <th>Item No</th>
                <th>Size</th>
                <th>Qty</th>
                <th>Price</th>
                <th>Cost</th>
                <th>Discount %</th>
            </tr>
            <?php for ($i=0; $i<5; $i++) { ?>
            <tr>
                <td><input type="text" name="item_no[]" ></td>
                <td><input type="text" name="size[]" ></td>
                <td><input type="number" name="qty[]" min="0" ></td>
                <td><input type="number" step="0.01" name="price[]" min="0" ></td>
                <td><input type="number" step="0.01" name="cost[]" min="0" ></td>
                <td><input type="number" step="0.01" name="discount[]" min="0" max="100" ></td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <button type="submit">Save GRN</button>
    </form>

    <hr>

    <h3>Existing GRNs</h3>
    <?php
    $result = $conn->query("SELECT * FROM grn ORDER BY grn_id DESC LIMIT 10");
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<h4>GRN ID: " . $row['grn_id'] . " | Date: " . $row['grn_date'] . "</h4>";
            $items_res = $conn->query("SELECT * FROM grn_items WHERE grn_id = " . $row['grn_id']);
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>Item No</th><th>Size</th><th>Qty</th><th>Price</th><th>Cost</th><th>Discount %</th></tr>";
            while ($item = $items_res->fetch_assoc()) {
                echo "<tr>
                        <td>".$item['item_no']."</td>
                        <td>".$item['size']."</td>
                        <td>".$item['qty']."</td>
                        <td>".$item['price']."</td>
                        <td>".$item['cost']."</td>
                        <td>".$item['discount']."</td>
                      </tr>";
            }
            echo "</table>";
        }
    } else {
        echo "No GRN records found.";
    }
    $conn->close();
    ?>
</body>
</html>