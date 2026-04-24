<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

// SAVE ITEM
if(isset($_POST['save'])){

    $bulk_unit = !empty($_POST['bulk_unit']) ? $_POST['bulk_unit'] : ($_POST['bulk_unit_select'] ?? '');
    $brand     = !empty($_POST['item_brand']) ? $_POST['item_brand'] : ($_POST['item_brand_select'] ?? '');
    $size      = !empty($_POST['item_size']) ? $_POST['item_size'] : ($_POST['item_size_select'] ?? '');

    $barcode      = mysqli_real_escape_string($conn, $_POST['item_barcode'] ?? '');
    $code         = mysqli_real_escape_string($conn, $_POST['item_code'] ?? '');
    $description  = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
    $convert_unit = mysqli_real_escape_string($conn, $_POST['convert_unit'] ?? '');
    $convert_prop = mysqli_real_escape_string($conn, $_POST['convert_prop'] ?? '');
    $colour       = mysqli_real_escape_string($conn, $_POST['item_colour'] ?? '');

    $category_id     = mysqli_real_escape_string($conn, $_POST['category_id'] ?? '');
    $category_sub_id = mysqli_real_escape_string($conn, $_POST['category_sub_id'] ?? '');

    $sql = "INSERT INTO item 
    (item_barcode,item_code,description,bulk_unit,convert_unit,convert_prop,item_size,item_brand,item_colour,category_id,category_sub_id)
    VALUES 
    ('$barcode','$code','$description','$bulk_unit','$convert_unit','$convert_prop','$size','$brand','$colour','$category_id','$category_sub_id')";

    mysqli_query($conn,$sql);

    echo "<div class='alert alert-success text-center mt-3'>Item Added Successfully</div>";
}

// DELETE
if(isset($_GET['delete'])){
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM item WHERE id='$del_id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Item Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
body{background:#e3f2fd;padding:20px;}
.card{border:none;border-radius:15px;box-shadow:0 10px 25px rgba(0,0,0,0.1);}
.card-header{background:#0d6efd;color:white;font-weight:bold;text-align:center;}
label{font-weight:600;font-size:13px;}
</style>
</head>

<body>

<div class="container">

<!-- FORM -->
<div class="card mb-4">
<div class="card-header">Add / Update Item</div>

<div class="card-body">
<form method="POST">

<div class="row g-2">

<div class="col-6">
<label>Barcode</label>
<input type="text" name="item_barcode" class="form-control">
</div>

<div class="col-6">
<label>Item Code</label>
<input type="text" name="item_code" class="form-control" required>
</div>

<div class="col-12">
<label>Description</label>
<input type="text" name="description" class="form-control" required>
</div>

<!-- CATEGORY -->
<div class="col-6">
<label>Category</label>
<select id="category_id" name="category_id" class="form-select select2">
<option value="">Select Category</option>
<?php
$q = mysqli_query($conn,"SELECT * FROM categories WHERE parent_id IS NULL");
while($c = mysqli_fetch_assoc($q)){
    echo "<option value='{$c['category_id']}'>{$c['name']}</option>";
}
?>
</select>
</div>

<!-- SUB CATEGORY -->
<div class="col-6">
<label>Sub Category</label>
<select id="category_sub_id" name="category_sub_id" class="form-select select2">
<option value="">Select Sub Category</option>
</select>
</div>

<!-- BULK UNIT -->
<div class="col-4">
<label>Bulk Unit</label>
<select name="bulk_unit_select" id="bulk_unit_select" class="form-select">
<option value="">Select</option>
<?php
$units = mysqli_query($conn,"SELECT DISTINCT bulk_unit FROM item WHERE bulk_unit!=''");
while($u = mysqli_fetch_assoc($units)){
    echo "<option value='{$u['bulk_unit']}'>{$u['bulk_unit']}</option>";
}
?>
<option value="other">Other</option>
</select>

<input type="text" name="bulk_unit" id="bulk_unit_other" class="form-control mt-2" style="display:none;">
</div>

<!-- CONVERT UNIT -->
<div class="col-4">
<label>Convert Unit</label>
<input type="text" name="convert_unit" class="form-control">
</div>

<!-- CONVERT PROP -->
<div class="col-4">
<label>Convert Prop</label>
<input type="number" name="convert_prop" class="form-control">
</div>

<!-- BRAND -->
<div class="col-6">
<label>Brand</label>
<select id="item_brand_select" name="item_brand_select" class="form-select">
<option value="">Select</option>
<option value="SUPER SPORT">SUPER SPORT</option>
<option value="SANEEPA">SANEEPA</option>
<option value="other">Other</option>
</select>

<input type="text" name="item_brand" id="item_brand_other" class="form-control mt-2" style="display:none;">
</div>

<div class="col-12 text-center mt-3">
<button type="submit" name="save" class="btn btn-primary">Save Item</button>
</div>

</div>
</form>
</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header">Item List</div>
<div class="card-body">

<table class="table table-bordered">
<tr>
<th>Code</th>
<th>Description</th>
<th>Bulk</th>
<th>Convert</th>
<th>Prop</th>
<th>Action</th>
</tr>

<?php
$res = mysqli_query($conn,"SELECT * FROM item ORDER BY id DESC");
while($r = mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$r['item_code']}</td>
<td>{$r['description']}</td>
<td>{$r['bulk_unit']}</td>
<td>{$r['convert_unit']}</td>
<td>{$r['convert_prop']}</td>
<td>
<a href='?delete={$r['id']}' class='btn btn-danger btn-sm'>Delete</a>
</td>
</tr>";
}
?>

</table>

</div>
</div>

</div>

<script>
$(document).ready(function(){

    // SELECT2 INIT (SAFE)
    $('.select2').select2({ width: '100%' });

    // SUB CATEGORY LOAD (FIXED)
    $('#category_id').on('change', function(){

        let id = $(this).val();

        $('#category_sub_id').html('<option value="">Loading...</option>');

        if(id !== ""){

            $.ajax({
                url: 'get_sub_categories.php',
                type: 'POST',
                data: {category_id:id},
                success: function(data){
                    $('#category_sub_id').html(data);
                }
            });

        } else {
            $('#category_sub_id').html('<option value="">Select Sub Category</option>');
        }

    });

    // BULK UNIT
    $('#bulk_unit_select').on('change', function(){
        if($(this).val() == "other"){
            $('#bulk_unit_other').show();
        } else {
            $('#bulk_unit_other').hide();
        }
    });

    // BRAND
    $('#item_brand_select').on('change', function(){
        if($(this).val() == "other"){
            $('#item_brand_other').show();
        } else {
            $('#item_brand_other').hide();
        }
    });

});
</script>

</body>
</html>