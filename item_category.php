```php
<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

$message = "";

if(isset($_POST['save']))
{
    $category_name = $_POST['category_name'];
    $category_sub_id = $_POST['category_sub_id'];
    $category_sub_name = $_POST['category_sub_name'];

    $sql = "INSERT INTO item_category 
            (category_name, category_sub_id, category_sub_name)
            VALUES 
            ('$category_name','$category_sub_id','$category_sub_name')";

    if(mysqli_query($conn,$sql))
    {
        $message = "<div class='alert alert-success text-center'>Category Saved Successfully</div>";
    }
    else
    {
        $message = "<div class='alert alert-danger text-center'>Error Saving Category</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add Item Category</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#4facfe,#00f2fe);
height:100vh;
}

.card{
border-radius:15px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

h2{
font-weight:bold;
}

</style>

</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card p-4" style="width:450px;">

<h2 class="text-center mb-4">Add Item Category</h2>

<?php echo $message; ?>

<form method="POST">
<div class="mb-3">
<label class="form-label">Category_id</label>
<input type="text" class="form-control" name="category_id" placeholder="Enter Category_id" required>
</div>

<div class="mb-3">
<label class="form-label">Category_Sub_ID</label>
<input type="number" class="form-control" name="category_sub_id" placeholder="Enter Sub Category ID" required>
</div>

<div class="mb-3">
<label class="form-label">Category_name</label>
<select class="form-control" name="category_name"> 
<option value="">Select Size</option> 
<option value="1">Rubber Slipper</option> 
<option value="2">Gens Slippers & Sandle</option> 
<option value="3">Ladies Slippers & Sandl</option>
 <option value="4">Infant Shoes</option> 
 <option value="5">Children Shoes</option>
 <option value="6">School Shoes (Black)</option>
 <option value="7">School Shoes (White)</option>
 <option value="8">Sport Shoes</option>
 <option value="9">Gens Shoes</option> 
 <option value="10">Accessories</option>
 <option value="10">Umbrella</option>
 <option value="10">Others</option>
 <option value="10">Shocks</option>
 <option value="10">School Bags</option>
  <option value="10">Hand Bag</option>
 </select> 
 </div>


<div class="mb-3">
<label class="form-label">Category_sub_name</label>
<input type="text" class="form-control" name="category_sub_name" placeholder="Enter Sub Category Name" required>
</div>

<div class="text-center mt-3">
<button type="submit" name="save" class="btn btn-primary px-5">Save Category</button>
<button type="refresh" name="refresh" class="btn btn-primary px-5">Refresh</button>
</div>
</div>

</form>

</div>

</div>

</body>
</html>

