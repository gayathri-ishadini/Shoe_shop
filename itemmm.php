<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

// Save Item
if(isset($_POST['save'])){
    $bulk_unit = !empty($_POST['bulk_unit']) ? $_POST['bulk_unit'] : ($_POST['bulk_unit_select'] ?? '');
    $brand = !empty($_POST['item_brand']) ? $_POST['item_brand'] : ($_POST['item_brand_select'] ?? '');
    $size = !empty($_POST['item_size']) ? $_POST['item_size'] : ($_POST['item_size_select'] ?? '');

    $barcode = mysqli_real_escape_string($conn, $_POST['item_barcode'] ?? '');
    $code = mysqli_real_escape_string($conn, $_POST['item_code'] ?? '');
    $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $convert_unit = mysqli_real_escape_string($conn, $_POST['convert_unit'] ?? '');
    $convert_prop = mysqli_real_escape_string($conn, $_POST['convert_prop'] ?? '');
    $colour = mysqli_real_escape_string($conn, $_POST['item_colour'] ?? '');
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id'] ?? '');
    $category_sub_id = mysqli_real_escape_string($conn, $_POST['category_sub_id'] ?? '');

    $sql = "INSERT INTO item (item_barcode,item_code,description,bulk_unit,convert_unit,convert_prop,item_size,item_brand,item_colour,category_id,category_sub_id)
            VALUES ('$barcode','$code','$description','$bulk_unit','$convert_unit','$convert_prop','$size','$brand','$colour','$category_id','$category_sub_id')";
    mysqli_query($conn,$sql);
    echo "<div class='alert alert-success text-center mt-3'>Item Added Successfully</div>";
}

// Delete Item
if(isset($_GET['delete'])){
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM item WHERE id='$del_id'");
    header("Location: " . $_SERVER['PHP_SELF']); 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Item Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        body{background: linear-gradient(135deg,#e3f2fd,#f8f9fa);padding:20px;}
        .card{border:none;border-radius:15px;box-shadow:0px 10px 25px rgba(0,0,0,0.1);}
        .card-header{background:#0d6efd;color:white;border-radius:15px 15px 0 0;text-align:center;font-weight:bold;font-size:22px;}
        label{font-weight:600;font-size:13px; color:#555;}
        .table{font-size:12px;white-space: nowrap;}
        .highlight-input { background-color: #fff9c4 !important; transition: 0.5s; }
    </style>
</head>
<body>

<div class="container">
    <div class="card mb-4 mx-auto" style="max-width:800px;">
        <div class="card-header">Add / Update Item</div>
        <div class="card-body">
            <form method="POST" id="itemForm">
                <input type="hidden" name="item_id" id="item_id">
                <div class="row g-2">
                    <div class="col-6"><label>Barcode</label><input type="text" class="form-control" name="item_barcode" id="item_barcode"></div>
                    <div class="col-6"><label>Code</label><input type="text" class="form-control" name="item_code" id="item_code"></div>
                    <div class="col-12"><label>Description</label><input type="text" class="form-control" name="description" id="description"></div>

                    <div class="col-4">
                        <label>Bulk Unit</label>
                        <select name="bulk_unit_select" id="bulk_unit_select" class="form-select">
                            <option value="">Select</option>
                            <?php 
                            $units = mysqli_query($conn, "SELECT DISTINCT bulk_unit FROM item WHERE bulk_unit != ''");
                            while($u = mysqli_fetch_assoc($units)) { echo "<option value='{$u['bulk_unit']}'>{$u['bulk_unit']}</option>"; }
                            ?>
                            <option value="other">(Type) New Unit</option>
                        </select>
                        <input type="text" name="bulk_unit" id="bulk_unit_other" class="form-control mt-2" style="display:none;" placeholder="Enter Bulk Unit">
                    </div>

                    <div class="col-4">
                        <label>Convert Unit</label>
                        <input type="text" name="convert_unit" id="convert_unit" class="form-control" placeholder="Ex: Pair/Pcs">
                    </div>

                    <div class="col-4">
                        <label>Convert Prop</label>
                        <input type="number" step="any" class="form-control" name="convert_prop" id="convert_prop" placeholder="Ratio">
                    </div>

                    <div class="col-6">
                        <label>Item Size</label>
                        <select id="item_size_select" class="form-select" name="item_size_select">
                            <option value="">Select Size</option>
                            <?php for($i=1;$i<=12;$i++){ echo "<option value='$i'>$i</option>"; } ?>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" name="item_size" id="item_size_other" class="form-control mt-2" style="display:none;">
                    </div>

                    <div class="col-6">
                        <label>Brand</label>
                        <select id="item_brand_select" class="form-select" name="item_brand_select">
                            <option value="">Select Brand</option>
                            <option value="SUPER SPORT">SUPER SPORT</option>
                            <option value="SANEEPA">SANEEPA</option>
                            <option value="other">Other</option>
                        </select>
                        <input type="text" name="item_brand" id="item_brand_other" class="form-control mt-2" style="display:none;">
                    </div>

                    <div class="col-4"><label>Colour</label><input type="text" class="form-control" name="item_colour" id="item_colour"></div>
                    <div class="col-4"><label>Category ID</label><input type="text" class="form-control" name="category_id" id="category_id"></div>
                    <div class="col-4"><label>Sub Category</label><input type="text" class="form-control" name="category_sub_id" id="category_sub_id"></div>
                </div>

                <div class="text-center mt-3">
                    <button type="submit" name="save" id="saveBtn" class="btn btn-primary">Save Item</button>
                    <button type="button" id="refreshBtn" class="btn btn-success">Clear Form</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Item List</div>
        <div class="card-body overflow-auto">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Barcode</th><th>Description</th><th>Bulk</th><th>Convert</th><th>Prop</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $result = mysqli_query($conn,"SELECT * FROM item ORDER BY id DESC");
                    while($row = mysqli_fetch_assoc($result)){
                        echo "<tr>
                            <td>{$row['item_barcode']}</td>
                            <td>{$row['description']}</td>
                            <td>{$row['bulk_unit']}</td>
                            <td>{$row['convert_unit']}</td>
                            <td>{$row['convert_prop']}</td>
                            <td>
                                <a href='?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete?\")'>Delete</a>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    
    // Bulk Unit වෙනස් කරන විට AJAX හරහා දත්ත පිරවීම
    $('#bulk_unit_select').on('change', function(){
        let selectedBulk = $(this).val();
        
        if(selectedBulk === "other") {
            $('#bulk_unit_other').show().focus();
            $('#convert_unit').val('');
            $('#convert_prop').val('');
        } else {
            $('#bulk_unit_other').hide();
            
            if(selectedBulk !== "") {
                $.ajax({
                    url: 'get_units.php',
                    type: 'POST',
                    data: { action: 'fetch_unit_details', bulk_unit: selectedBulk },
                    dataType: 'json',
                    success: function(response) {
                        if(response.status === 'success') {
                            // Convert Unit සහ Prop එක පුරවයි
                            $('#convert_unit').val(response.convert_unit).addClass('highlight-input');
                            $('#convert_prop').val(response.convert_prop).addClass('highlight-input');
                            
                            // තත්පර 1කට පසු highlight එක ඉවත් කරයි
                            setTimeout(() => {
                                $('.highlight-input').removeClass('highlight-input');
                            }, 1000);
                        } else {
                            $('#convert_unit').val('');
                            $('#convert_prop').val('');
                        }
                    }
                });
            }
        }
    });

    $('#item_brand_select').change(function(){ $(this).val() === 'other' ? $('#item_brand_other').show() : $('#item_brand_other').hide(); });
    $('#item_size_select').change(function(){ $(this).val() === 'other' ? $('#item_size_other').show() : $('#item_size_other').hide(); });
    $('#refreshBtn').on('click', function(){ window.location.href = window.location.pathname; });
});
</script>
</body>
</html>