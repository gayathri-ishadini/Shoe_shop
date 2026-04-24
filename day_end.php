<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");
if(!$conn){ die("Connection Failed: " . mysqli_connect_error()); }

$msg = "";
$edit_id = 0;
$edit_data = [];

// EDIT LOAD
if(isset($_GET['edit'])){
    $edit_id = intval($_GET['edit']);
    $res = mysqli_query($conn,"SELECT * FROM day_end WHERE id=$edit_id");
    if($r=mysqli_fetch_assoc($res)){
        $edit_data = $r;
    }
}

// SAVE
if(isset($_POST['save'])){
    $day_end_by = $_POST['day_end_by'];
    $day_end_time = $_POST['day_end_time'];
    $day_end_status = $_POST['day_end_status'];
    $day_end_day = $_POST['day_end_day'];

    $sql = "INSERT INTO day_end (day_end_by,day_end_time,day_end_status,day_end_day)
            VALUES ('$day_end_by','$day_end_time','$day_end_status','$day_end_day')";

    if(mysqli_query($conn,$sql)){
        header("Location: ".$_SERVER['PHP_SELF']."?msg=Saved Successfully!");
        exit;
    } else {
        $msg="Error: ".mysqli_error($conn);
    }
}

// UPDATE
if(isset($_POST['update'])){
    $id = intval($_POST['edit_id']);
    $day_end_by = $_POST['day_end_by'];
    $day_end_time = $_POST['day_end_time'];
    $day_end_status = $_POST['day_end_status'];
    $day_end_day = $_POST['day_end_day'];

    $sql = "UPDATE day_end SET
            day_end_by='$day_end_by',
            day_end_time='$day_end_time',
            day_end_status='$day_end_status',
            day_end_day='$day_end_day'
            WHERE id=$id";

    if(mysqli_query($conn,$sql)){
        header("Location: ".$_SERVER['PHP_SELF']."?msg=Updated Successfully!");
        exit;
    } else {
        $msg="Error: ".mysqli_error($conn);
    }
}

// DELETE
if(isset($_GET['delete'])){
    mysqli_query($conn,"DELETE FROM day_end WHERE id=".intval($_GET['delete']));
    header("Location: ".$_SERVER['PHP_SELF']."?msg=Deleted Successfully!");
    exit;
}

// MESSAGE
if(isset($_GET['msg'])){
    $msg = $_GET['msg'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Day End</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#eef2f7;padding:20px;}
.card{border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);}
.card-header{background:#dc3545;color:white;text-align:center;font-weight:bold;}
</style>
</head>
<body>

<div class="container">

<!-- MESSAGE -->
<?php if($msg!=""){ ?>
<div id="msgBox" class='alert alert-success text-center'><?= $msg ?></div>
<?php } ?>

<!-- FORM -->
<div class="card mb-3">
<div class="card-header"><?= $edit_id ? "Edit Day End" : "Day End Form" ?></div>
<div class="card-body">

<form method="POST" id="form">
<div class="row g-2">

<div class="col-3">
<label>Day End By</label>
<input type="text" id="day_end_by" name="day_end_by" class="form-control"
value="<?= $edit_data['day_end_by'] ?? '' ?>">
</div>

<div class="col-3">
<label>Date & Time</label>
<input type="datetime-local" id="day_end_time" name="day_end_time" class="form-control"
value="<?= isset($edit_data['day_end_time']) ? date('Y-m-d\TH:i', strtotime($edit_data['day_end_time'])) : '' ?>">
</div>

<div class="col-3">
<label>Status</label>
<select id="day_end_status" name="day_end_status" class="form-control">
<option value="Open">Open</option>
<option value="Closed">Closed</option>
</select>
</div>

<div class="col-3">
<label>Date</label>
<input type="date" id="day_end_day" name="day_end_day" class="form-control"
value="<?= $edit_data['day_end_day'] ?? '' ?>">
</div>

</div>

<div class="text-center mt-3">

<?php if($edit_id): ?>
<input type="hidden" name="edit_id" value="<?= $edit_id ?>">
<button type="submit" name="update" class="btn btn-primary">Update</button>
<?php else: ?>
<button type="submit" name="save" class="btn btn-success">Save</button>
<?php endif; ?>

<button type="button" onclick="newForm()" class="btn btn-warning">New</button>
<button type="button" onclick="resetForm()" class="btn btn-secondary">Reset</button>

</div>

</form>
</div>
</div>

<!-- TABLE -->
<div class="card">
<div class="card-header">Day End List</div>
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>By</th>
<th>Date Time</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>
</tr>
</thead>

<tbody>
<?php
$res = mysqli_query($conn,"SELECT * FROM day_end ORDER BY id DESC");
while($r=mysqli_fetch_assoc($res)){
echo "<tr>
<td>{$r['id']}</td>
<td>{$r['day_end_by']}</td>
<td>{$r['day_end_time']}</td>
<td>{$r['day_end_status']}</td>
<td>{$r['day_end_day']}</td>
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
// AUTO SET
function setNow(){
    let now = new Date();
    let yyyy = now.getFullYear();
    let mm = String(now.getMonth()+1).padStart(2,'0');
    let dd = String(now.getDate()).padStart(2,'0');
    let hh = String(now.getHours()).padStart(2,'0');
    let min = String(now.getMinutes()).padStart(2,'0');

    document.getElementById("day_end_time").value = `${yyyy}-${mm}-${dd}T${hh}:${min}`;
    document.getElementById("day_end_day").value = `${yyyy}-${mm}-${dd}`;
}

window.onload = function(){
    if(!document.getElementById("day_end_time").value){
        setNow();
    }
}

// ✅ RESET FIXED
function resetForm(){
    // clear inputs manually
    document.getElementById("day_end_by").value = "";
    document.getElementById("day_end_time").value = "";
    document.getElementById("day_end_status").value = "Open";
    document.getElementById("day_end_day").value = "";

    // hide message
    let msg = document.getElementById("msgBox");
    if(msg){ msg.style.display = "none"; }
}

// NEW (reload clean)
function newForm(){
    window.location.href = window.location.pathname;
}
</script>

</body>
</html>