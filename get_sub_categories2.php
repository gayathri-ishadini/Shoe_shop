<?php
$conn = mysqli_connect("localhost","root","","shoe_shop");

if(isset($_POST['all'])){
    $q = mysqli_query($conn,"SELECT * FROM categories WHERE parent_id IS NOT NULL");

    echo "<option value=''>Select Sub Category</option>";

    while($r = mysqli_fetch_assoc($q)){
        echo "<option value='{$r['category_id']}'>{$r['name']}</option>";
    }
    exit;
}

if(isset($_POST['category_id'])){

    $id = $_POST['category_id'];

    $q = mysqli_query($conn,"SELECT * FROM categories WHERE parent_id='$id'");

    echo "<option value=''>Select Sub Category</option>";

    while($r = mysqli_fetch_assoc($q)){
        echo "<option value='{$r['category_id']}'>{$r['name']}</option>";
    }
}
?>