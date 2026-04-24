<?php
$conn = mysqli_connect("localhost", "root", "", "shoe_shop");

if (isset($_POST['action']) && $_POST['action'] == 'fetch_unit_details') {
    $bulk_unit = mysqli_real_escape_string($conn, $_POST['bulk_unit']);

    // අදාළ Bulk Unit එකට අදාළව අවසන් වරට භාවිතා කළ Convert Unit සහ Prop එක සොයයි
    $query = "SELECT convert_unit, convert_prop FROM item 
              WHERE bulk_unit = '$bulk_unit' 
              AND convert_unit != '' 
              ORDER BY id DESC LIMIT 1";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo json_encode([
            'status' => 'success',
            'convert_unit' => $row['convert_unit'],
            'convert_prop' => $row['convert_prop']
        ]);
    } else {
        echo json_encode(['status' => 'empty']);
    }
    exit;
}
?>