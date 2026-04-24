<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

// EDIT LOAD
$edit_data = null;
if(isset($_GET['edit'])){
    $edit_id = $_GET['edit'];
    $res = mysqli_query($conn, "SELECT * FROM item WHERE id='$edit_id'");
    $edit_data = mysqli_fetch_assoc($res);
}

// SAVE / UPDATE
if(isset($_POST['save'])){

    $id = $_POST['item_id'] ?? null;

    $barcode = mysqli_real_escape_string($conn, $_POST['item_barcode'] ?? '');
    $code = mysqli_real_escape_string($conn, $_POST['item_code']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    // BULK UNIT
    if(!empty($_POST['bulk_unit']) && $_POST['bulk_unit_select'] == 'other'){
        $bulk_unit = mysqli_real_escape_string($conn, $_POST['bulk_unit']);
    } else {
        $bulk_unit = mysqli_real_escape_string($conn, $_POST['bulk_unit_select'] ?? '');
    }

    // BRAND
    if(!empty($_POST['item_brand']) && $_POST['item_brand_select'] == 'other'){
        $brand = mysqli_real_escape_string($conn, $_POST['item_brand']);
    } else {
        $brand = mysqli_real_escape_string($conn, $_POST['item_brand_select'] ?? '');
    }

    $convert_unit = mysqli_real_escape_string($conn, $_POST['convert_unit'] ?? '');
    $convert_prop = mysqli_real_escape_string($conn, $_POST['convert_prop'] ?? '');
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id'] ?? '');
    $category_sub_id = mysqli_real_escape_string($conn, $_POST['category_sub_id'] ?? '');

    if($id){

        $sql = "UPDATE item SET
            item_barcode='$barcode',
            item_code='$code',
            description='$description',
            bulk_unit='$bulk_unit',
            convert_unit='$convert_unit',
            convert_prop='$convert_prop',
            item_brand='$brand',
            category_id='$category_id',
            category_sub_id='$category_sub_id'
            WHERE id='$id'";

    } else {

        $sql = "INSERT INTO item 
        (item_barcode,item_code,description,bulk_unit,convert_unit,convert_prop,item_brand,category_id,category_sub_id)
        VALUES 
        ('$barcode','$code','$description','$bulk_unit','$convert_unit','$convert_prop','$brand','$category_id','$category_sub_id')";
    }

    mysqli_query($conn,$sql);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// DELETE
if(isset($_GET['delete'])){
    $del_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM item WHERE id='$del_id'");
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Item Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#e3f2fd,#f8f9fa);
    padding:20px;
}
.card{
    border:none;
    border-radius:15px;
    box-shadow:0px 10px 25px rgba(0,0,0,0.1);
}
.card-header{
    background:#0d6efd;
    color:white;
    text-align:center;
    font-size:22px;
}
.table{font-size:12px;}
</style>
</head>

<body>

<div class="container">

<!-- FORM -->
<div class="card mb-4 mx-auto" style="max-width:800px;">
<div class="card-header">
<?= $edit_data ? 'Update Item' : 'Add Item' ?>
</div>

<div class="card-body">
<form method="POST">

<input type="hidden" name="item_id" value="<?= $edit_data['id'] ?? '' ?>">

<div class="row g-2">

<div class="col-6">
<label>Barcode</label>
<input type="text" name="item_barcode" class="form-control"
value="<?= $edit_data['item_barcode'] ?? '' ?>">
</div>

<div class="col-6">
<label>Item Code</label>
<input type="text" name="item_code" class="form-control" required
value="<?= $edit_data['item_code'] ?? '' ?>">
</div>

<div class="col-12">
<label>Description</label>
<input type="text" name="description" class="form-control" required
value="<?= $edit_data['description'] ?? '' ?>">
</div>

<!-- BULK UNIT -->
<div class="col-4">
<label>Bulk Unit</label>

<select name="bulk_unit_select" id="bulk_unit_select" class="form-select">
<option value="">Select</option>

<?php 
$units = mysqli_query($conn, "SELECT DISTINCT bulk_unit FROM item WHERE bulk_unit != ''");
while($u = mysqli_fetch_assoc($units)) {

$selected = ($edit_data && $edit_data['bulk_unit'] == $u['bulk_unit']) ? 'selected' : '';

echo "<option $selected value='{$u['bulk_unit']}'>{$u['bulk_unit']}</option>";
}
?>

<option value="other" <?= ($edit_data && !in_array($edit_data['bulk_unit'], array_column(mysqli_fetch_all($units, MYSQLI_ASSOC),'bulk_unit'))) ? 'selected' : '' ?>>Other</option>
</select>

<input type="text"
name="bulk_unit"
id="bulk_unit_other"
class="form-control mt-2"
placeholder="Enter Bulk Unit"
value="<?= $edit_data['bulk_unit'] ?? '' ?>"
style="display:none;">
</div>

<!-- CONVERT -->
<div class="col-4">
<label>Convert Unit</label>
<input type="text" name="convert_unit" class="form-control"
value="<?= $edit_data['convert_unit'] ?? '' ?>">
</div>

<div class="col-4">
<label>Convert Prop</label>
<input type="number" step="any" name="convert_prop" class="form-control"
value="<?= $edit_data['convert_prop'] ?? '' ?>">
</div>

<!-- BRAND -->
<div class="col-6">
<label>Brand</label>

<select name="item_brand_select" id="item_brand_select" class="form-select">
<option value="">Select</option>

<?php
$brands = ['SUPER SPORT','SANEEPA'];

foreach($brands as $b){
$selected = ($edit_data && $edit_data['item_brand'] == $b) ? 'selected' : '';
echo "<option $selected value='$b'>$b</option>";
}
?>

<option value="other">Other</option>
</select>

<input type="text"
name="item_brand"
id="item_brand_other"
class="form-control mt-2"
placeholder="Enter Brand"
value="<?= $edit_data['item_brand'] ?? '' ?>"
style="display:none;">
</div>

<!-- CATEGORY -->
<div class="col-3">
<label>Category</label>
<input type="text" name="category_id" class="form-control"
value="<?= $edit_data['category_id'] ?? '' ?>">
</div>

<div class="col-3">
<label>Sub Category</label>
<input type="text" name="category_sub_id" class="form-control"
value="<?= $edit_data['category_sub_id'] ?? '' ?>">
</div>

</div>

<div class="text-center mt-3">
<button type="submit" name="save" class="btn btn-primary">
<?= $edit_data ? 'Update Item' : 'Save Item' ?>
</button>

<a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-success">Clear</a>
</div>

</form>
</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header">Item List</div>

<div class="card-body">
<table class="table table-bordered table-hover">

<tr>
<th>Barcode</th>
<th>Description</th>
<th>Bulk</th>
<th>Convert</th>
<th>Prop</th>
<th>Brand</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM item ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)){
echo "<tr>
<td>{$row['item_barcode']}</td>
<td>{$row['description']}</td>
<td>{$row['bulk_unit']}</td>
<td>{$row['convert_unit']}</td>
<td>{$row['convert_prop']}</td>
<td>{$row['item_brand']}</td>
<td>
<a href='?edit={$row['id']}' class='btn btn-sm btn-warning'>Edit</a>
<a href='?delete={$row['id']}' class='btn btn-sm btn-danger' onclick='return confirm(\"Delete?\")'>Delete</a>
</td>
</tr>";
}
?>

</table>
</div>
</div>

</div>

<!-- JS FIX -->
<script>
function toggleFields(){

    const bulk = document.getElementById('bulk_unit_select');
    const brand = document.getElementById('item_brand_select');

    const bulkOther = document.getElementById('bulk_unit_other');
    const brandOther = document.getElementById('item_brand_other');

    function check(){
        bulkOther.style.display = (bulk.value === 'other') ? 'block' : 'none';
        brandOther.style.display = (brand.value === 'other') ? 'block' : 'none';
    }

    bulk.addEventListener('change', check);
    brand.addEventListener('change', check);

    check(); // run on load (IMPORTANT for edit mode)
}

toggleFields();
</script>

</body>
</html>