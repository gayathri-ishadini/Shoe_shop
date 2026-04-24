<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");




// Save Item
if(isset($_POST['save'])){
    $bulk_unit = !empty($_POST['bulk_unit']) ? $_POST['bulk_unit'] : (isset($_POST['bulk_unit_select']) ? $_POST['bulk_unit_select'] : '');
    $brand = !empty($_POST['item_brand']) ? $_POST['item_brand'] : (isset($_POST['item_brand_select']) ? $_POST['item_brand_select'] : '');
    $type = !empty($_POST['item_type']) ? $_POST['item_type'] : (isset($_POST['item_type_select']) ? $_POST['item_type_select'] : '');

    $barcode = isset($_POST['item_barcode']) ? $_POST['item_barcode'] : '';
    $code = isset($_POST['item_code']) ? $_POST['item_code'] : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $convert_unit = isset($_POST['convert_unit']) ? $_POST['convert_unit'] : '';
    $convert_prop = isset($_POST['convert_prop']) ? $_POST['convert_prop'] : '';
    $size = !empty($_POST['item_size']) ? $_POST['item_size'] : (isset($_POST['item_size_select']) ? $_POST['item_size_select'] : '');
    $colour = isset($_POST['item_colour']) ? $_POST['item_colour'] : '';
    $category_id = isset($_POST['category_id']) ? $_POST['category_id'] : '';
    $category_sub_id = isset($_POST['category_sub_id']) ? $_POST['category_sub_id'] : '';
    $sup_id = isset($_POST['sup_id']) ? $_POST['sup_id'] : '';

    $sql = "INSERT INTO item 
        (item_barcode,item_code,description,bulk_unit,convert_unit,convert_prop,item_size,item_brand,item_colour,category_id,category_sub_id,type,sup_id)
        VALUES 
        ('$barcode','$code','$description','$bulk_unit','$convert_unit','$convert_prop','$size','$brand','$colour','$category_id','$category_sub_id','$type','$sup_id')";
    mysqli_query($conn,$sql);
    echo "<div class='alert alert-success text-center mt-3'>Item Added Successfully</div>";
}

// Update Item
if(isset($_POST['update'])){
    $id = isset($_POST['item_id']) ? $_POST['item_id'] : '';

    $bulk_unit = !empty($_POST['bulk_unit']) ? $_POST['bulk_unit'] : (isset($_POST['bulk_unit_select']) ? $_POST['bulk_unit_select'] : '');
    $brand = !empty($_POST['item_brand']) ? $_POST['item_brand'] : (isset($_POST['item_brand_select']) ? $_POST['item_brand_select'] : '');
    $type = !empty($_POST['item_type']) ? $_POST['item_type'] : (isset($_POST['item_type_select']) ? $_POST['item_type_select'] : '');

    $barcode = isset($_POST['item_barcode']) ? $_POST['item_barcode'] : '';
    $code = isset($_POST['item_code']) ? $_POST['item_code'] : '';
    $description = isset($_POST['description']) ? $_POST['description'] : '';
    $convert_unit = isset($_POST['convert_unit']) ? $_POST['convert_unit'] : '';
    $convert_prop = isset($_POST['convert_prop']) ? $_POST['convert_prop'] : '';
    $size = !empty($_POST['item_size']) ? $_POST['item_size'] : (isset($_POST['item_size_select']) ? $_POST['item_size_select'] : '');
    $colour = isset($_POST['item_colour']) ? $_POST['item_colour'] : '';
    $category_id = isset($_POST['category_id']) ? $_POST['category_id'] : '';
    $category_sub_id = isset($_POST['category_sub_id']) ? $_POST['category_sub_id'] : '';
    $sup_id = isset($_POST['sup_id']) ? $_POST['sup_id'] : '';

    $sql = "UPDATE item SET item_barcode='$barcode', item_code='$code', description='$description', bulk_unit='$bulk_unit', convert_unit='$convert_unit', convert_prop='$convert_prop', item_size='$size', item_brand='$brand', item_colour='$colour', category_id='$category_id', category_sub_id='$category_sub_id', type='$type', sup_id='$sup_id' WHERE id='$id'";
    mysqli_query($conn,$sql);
    echo "<div class='alert alert-success text-center mt-3'>Item Updated Successfully</div>";
}

// Delete Item
if(isset($_GET['delete'])){
    $del_id = $_GET['delete'];
    $del_sql = "DELETE FROM item WHERE id='$del_id'";
    mysqli_query($conn,$del_sql);
    echo "<div class='alert alert-danger text-center mt-3'>Item Deleted Successfully</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Item Management</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background: linear-gradient(135deg,#e3f2fd,#f8f9fa);padding:20px;}
.card{border:none;border-radius:15px;box-shadow:0px 10px 25px rgba(0,0,0,0.1);}
.card-header{background:#0d6efd;color:white;border-radius:15px 15px 0 0;text-align:center;font-weight:bold;font-size:22px;}
.form-control, .form-select{border-radius:8px;}
.btn-primary, .btn-success, .btn-danger, .btn-warning{border-radius:25px;}
label{font-weight:500;font-size:13px;}
.table{font-size:12px;white-space: nowrap;}
.table td, .table th{text-align:center; padding:4px;}
</style>
</head>
<body>

<div class="container">

<!-- FORM -->
<div class="card mb-4 mx-auto" style="max-width:700px;">
    <div class="card-header">Add / Update Item</div>
    <div class="card-body">
        <form method="POST" id="itemForm">
            <input type="hidden" name="item_id" id="item_id">
            <div class="row g-2">
                <!-- Barcode, Code, Description -->
                <div class="col-6"><label>Barcode</label><input type="text" class="form-control" name="item_barcode" id="item_barcode"></div>
                <div class="col-6"><label>Code</label><input type="text" class="form-control" name="item_code" id="item_code"></div>
                <div class="col-12"><label>Description</label><input type="text" class="form-control" name="description" id="description"></div>

                <!-- Bulk Unit -->
                <div class="col-6">
                    <label>Bulk Unit</label>
                    <select name="bulk_unit_select" id="bulk_unit_select" class="form-select">
                        <option value="">Select</option>
                        <option value="Kg">Kg</option><option value="g">g</option><option value="Litre">Litre</option>
                        <option value="Box">Box</option><option value="Pair">Pair</option><option value="Dozen">Dozen</option>
                        <option value="Pack">Pack</option><option value="Carton">Carton</option>
                        <option value="other">(Type) another one</option>
                    </select>
                    <input type="text" name="bulk_unit" id="bulk_unit_other" class="form-control mt-2" placeholder="Type" style="display:none;">
                </div>

                <!-- Convert -->
                <div class="col-6"><label>Convert Unit</label><input type="text" class="form-control" name="convert_unit" id="convert_unit" readonly></div>
                <div class="col-6"><label>Convert Property</label><input type="text" class="form-control" name="convert_prop" id="convert_prop" readonly></div>

                <!-- Size -->
                <div class="col-6">
                    <label>Item Size</label>
                    <select id="item_size_select" class="form-select">
                        <?php for($i=1;$i<=12;$i++){ echo "<option>$i</option>"; } ?>
                        <option value="other">(Type) another one</option>
                    </select>
                    <input type="text" name="item_size" id="item_size_other" class="form-control mt-2" placeholder="Type" style="display:none;">
                </div>

                <!-- Brand -->
                <div class="col-6">
                    <label>Brand</label>
                    <select id="item_brand_select" class="form-select">
                        <option value="">Select</option>
                        <option>SUPER SPORT</option><option>SANEEPA</option><option>BEACH</option><option>RADO</option>
                        <option>KIDS</option><option>PILL</option><option>GENS</option><option>HAPP</option>
                        <option>SHOCK</option><option>FREEDOM</option><option>LOCAL</option><option>CHAMMI</option>
                        <option value="other">(Type) another one</option>
                    </select>
                    <input type="text" name="item_brand" id="item_brand_other" class="form-control mt-2" placeholder="Type" style="display:none;">
                </div>

                <!-- Colour, Category -->
                <div class="col-6"><label>Colour</label><input type="text" class="form-control" name="item_colour" id="item_colour"></div>
                <div class="col-6"><label>Category ID</label><input type="text" class="form-control" name="category_id" id="category_id"></div>
                <div class="col-6"><label>Sub Category</label><input type="text" class="form-control" name="category_sub_id" id="category_sub_id"></div>

                <!-- Type, Supplier -->
                <div class="col-6">
                    <label>Type</label>
                    <select id="item_type_select" class="form-select">
                        <option value="">Select</option>
                        <option>Local</option><option>Brand</option><option>Others</option>
                        <option value="other">(Type) another one</option>
                    </select>
                    <input type="text" name="item_type" id="item_type_other" class="form-control mt-2" placeholder="Type" style="display:none;">
                </div>
                <div class="col-6"><label>Supplier ID</label><input type="text" class="form-control" name="sup_id" id="sup_id"></div>

            </div>
            <div class="text-center mt-3">
                <button type="submit" name="save" id="saveBtn" class="btn btn-primary">Save</button>
                <button type="submit" name="update" id="updateBtn" class="btn btn-primary">Update</button>
                <button type="button" id="refreshBtn" class="btn btn-success">Refresh</button>
            </div>
        </form>
    </div>
</div>

<!-- TABLE (same as your existing code) -->
<div class="card">
    <div class="card-header">Item List</div>
    <div class="card-body">
        <table class="table table-bordered table-hover table-sm" id="itemTable">
            <thead class="table-dark">
                <tr>
                    <th>ID</th><th>Barcode</th><th>Code</th><th>Description</th>
                    <th>Bulk Unit</th><th>Conv Unit</th><th>Conv Prop</th>
                    <th>Size</th><th>Brand</th><th>Colour</th><th>Cat ID</th>
                    <th>Sub Cat</th><th>Type</th><th>Supplier</th><th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn,"SELECT * FROM item");
                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['item_barcode']}</td>
                        <td>{$row['item_code']}</td>
                        <td>{$row['description']}</td>
                        <td>{$row['bulk_unit']}</td>
                        <td>{$row['convert_unit']}</td>
                        <td>{$row['convert_prop']}</td>
                        <td>{$row['item_size']}</td>
                        <td>{$row['item_brand']}</td>
                        <td>{$row['item_colour']}</td>
                        <td>{$row['category_id']}</td>
                        <td>{$row['category_sub_id']}</td>
                        <td>{$row['type']}</td>
                        <td>{$row['sup_id']}</td>
                        <td>
                            <button class='btn btn-sm btn-info editBtn'>Edit</button>
                            <button class='btn btn-sm btn-danger deleteBtn' data-id='{$row['id']}'>Delete</button>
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
const conversion = {
    "Kg": {unit:"g",prop:1000},
    "g": {unit:"mg",prop:1000},
    "Litre": {unit:"ml",prop:1000},
    "Box": {unit:"Pair",prop:12},
    "Pair": {unit:"Piece",prop:2},
    "Dozen": {unit:"Piece",prop:12},
    "Pack": {unit:"Piece",prop:6},
    "Carton": {unit:"Box",prop:24}
};

document.getElementById("bulk_unit_select").addEventListener("change",function(){
    if(this.value==="other"){document.getElementById("bulk_unit_other").style.display="block";document.getElementById("convert_unit").value="";document.getElementById("convert_prop").value="";}
    else{document.getElementById("bulk_unit_other").style.display="none";if(conversion[this.value]){document.getElementById("convert_unit").value=conversion[this.value].unit;document.getElementById("convert_prop").value=conversion[this.value].prop;}else{document.getElementById("convert_unit").value="";document.getElementById("convert_prop").value="";}}
});
document.getElementById("item_brand_select").addEventListener("change",function(){document.getElementById("item_brand_other").style.display=(this.value==="other")?"block":"none";});
document.getElementById("item_type_select").addEventListener("change",function(){document.getElementById("item_type_other").style.display=(this.value==="other")?"block":"none";});
document.getElementById("item_size_select").addEventListener("change",function(){document.getElementById("item_size_other").style.display=(this.value==="other")?"block":"none";});

// Refresh
document.getElementById("refreshBtn").addEventListener("click",function(){
    document.getElementById("itemForm").reset();
    document.getElementById("saveBtn").style.display="inline-block";
    document.getElementById("updateBtn").style.display="none";
});

// Delete
document.querySelectorAll(".deleteBtn").forEach(btn=>{
    btn.addEventListener("click",function(){
        if(confirm("ඔයාට මේ Item එක delete කරන්න අවශ්‍යද?")){
            window.location="?delete="+this.dataset.id;
        }
    });
});

// Edit
document.querySelectorAll(".editBtn").forEach((btn,index)=>{
    btn.addEventListener("click",function(){
        const row = this.closest("tr").children;
        document.getElementById("item_id").value = row[0].innerText;
        document.getElementById("item_barcode").value = row[1].innerText;
        document.getElementById("item_code").value = row[2].innerText;
        document.getElementById("description").value = row[3].innerText;

        const bulkVal = row[4].innerText;
        const bulkSelect = document.getElementById("bulk_unit_select");
        if([...bulkSelect.options].some(o=>o.value===bulkVal)){bulkSelect.value=bulkVal;document.getElementById("bulk_unit_other").style.display="none";}
        else{bulkSelect.value="other";document.getElementById("bulk_unit_other").style.display="block";document.getElementById("bulk_unit_other").value=bulkVal;}

        document.getElementById("convert_unit").value = row[5].innerText;
        document.getElementById("convert_prop").value = row[6].innerText;

        const sizeSelect = document.getElementById("item_size_select");
        if([...sizeSelect.options].some(o=>o.value===row[7].innerText)){sizeSelect.value=row[7].innerText;document.getElementById("item_size_other").style.display="none";}
        else{sizeSelect.value="other";document.getElementById("item_size_other").style.display="block";document.getElementById("item_size_other").value=row[7].innerText;}

        const brandSelect = document.getElementById("item_brand_select");
        if([...brandSelect.options].some(o=>o.value===row[8].innerText)){brandSelect.value=row[8].innerText;document.getElementById("item_brand_other").style.display="none";}
        else{brandSelect.value="other";document.getElementById("item_brand_other").style.display="block";document.getElementById("item_brand_other").value=row[8].innerText;}

        document.getElementById("item_colour").value=row[9].innerText;
        document.getElementById("category_id").value=row[10].innerText;
        document.getElementById("category_sub_id").value=row[11].innerText;

        const typeSelect = document.getElementById("item_type_select");
        if([...typeSelect.options].some(o=>o.value===row[12].innerText)){typeSelect.value=row[12].innerText;document.getElementById("item_type_other").style.display="none";}
        else{typeSelect.value="other";document.getElementById("item_type_other").style.display="block";document.getElementById("item_type_other").value=row[12].innerText;}

        document.getElementById("sup_id").value=row[13].innerText;

        // Show Update, Hide Save
        document.getElementById("saveBtn").style.display="none";
        document.getElementById("updateBtn").style.display="inline-block";
    });
});
</script>

</body>
</html>