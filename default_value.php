<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");
if(!$conn){ die("Connection Failed: " . mysqli_connect_error()); }

$msg = "";
$edit_id = 0;
$edit_data = [];

// EDIT LOAD
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn,"SELECT * FROM default_value WHERE id=$edit_id");
    if($r=mysqli_fetch_assoc($res)){
        $edit_data = $r;
    }
}

// SAVE
if(isset($_POST['save'])){
    $description = $_POST['description'];
    $value = floatval($_POST['value']);

    $sql = "INSERT INTO default_value (description,value)
            VALUES ('$description',$value)";

    mysqli_query($conn,$sql) ? $msg="Saved Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// UPDATE
if(isset($_POST['update'])){
    $id = intval($_POST['edit_id']);
    $description = $_POST['description'];
    $value = floatval($_POST['value']);

    $sql = "UPDATE default_value SET
            description='$description',
            value=$value
            WHERE id=$id";

    mysqli_query($conn,$sql) ? $msg="Updated Successfully!" : $msg="Error: ".mysqli_error($conn);
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM default_value WHERE id=".intval($_GET['delete']));
    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Default Value</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#eef2f7;padding:20px;}
.card{border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
.card-header{background:#0d6efd;color:white;text-align:center;font-weight:bold;}
</style>
</head>
<body>

<div class="container">

<?php if($msg!=""){ echo "<div class='alert alert-success text-center'>$msg</div>"; } ?>

<!-- FORM -->
<div class="card mb-3">
<div class="card-header"><?= $edit_id ? "Edit Default Value" : "Default Value Form" ?></div>
<div class="card-body">

<form method="POST" id="form">
<div class="row g-2">

<div class="col-6">
<label>Description</label>
<input type="text" id="description" name="description" class="form-control"
value="<?= $edit_data['description'] ?? '' ?>">
</div>

<div class="col-6">
<label>Value</label>
<input type="number" step="0.01" id="value" name="value" class="form-control"
value="<?= $edit_data['value'] ?? 0 ?>">
</div>

<!-- Example Auto Calculate Field -->
<div class="col-6">
<label>Value + 10 (Auto)</label>
<input type="number" id="auto_value" class="form-control" readonly>
</div>

</div>

<div class="text-center mt-3">
<?php if($edit_id): ?>
<input type="hidden" name="edit_id" value="<?= $edit_id ?>">
<button type="submit" name="update" class="btn btn-primary">Update</button>
<button type="button" onclick="newForm()" class="btn btn-success">New</button>
<?php else: ?>
<button type="submit" name="save" class="btn btn-success">Save</button>
<?php endif; ?>

<button type="button" onclick="resetForm()" class="btn btn-secondary">Reset</button>
</div>

</form>
</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header">Default Value List</div>
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Description</th>
<th>Value</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM default_value ORDER BY id DESC");
while($r=mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['description']}</td>
<td>{$r['value']}</td>
<td>
<a href='?edit={$r['id']}' class='btn btn-primary btn-sm'>Edit</a>
<a href='?delete={$r['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete?\")'>Delete</a>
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
// AUTO CALCULATE (example)
function calc(){
    let val = parseFloat(document.getElementById("value").value) || 0;
    document.getElementById("auto_value").value = (val + 10).toFixed(2);
}

document.getElementById("value").addEventListener("input",calc);
window.onload = calc;

// ✅ RESET (FULL CLEAR FIX)
function resetForm(){
    window.location.href = window.location.pathname;
}

// NEW
function newForm(){
    window.location.href = window.location.pathname;
}
</script>

</body>
</html>