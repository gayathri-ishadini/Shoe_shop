<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>POS Dashboard</title>
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: #f8f9fa;
}
.dashboard {
    max-width: 900px;
    margin: 50px auto;
}
.card {
    border-radius: 10px;
    transition: transform 0.2s, box-shadow 0.2s;
    cursor: pointer;
}
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}
.card i {
    font-size: 2.5rem;
    color: #0d6efd;
}
.card-title {
    font-size: 1.2rem;
    font-weight: 600;
}
.logout-btn {
    margin-top: 30px;
}
</style>
</head>
<body>

<div class="container dashboard text-center">

    <h2 class="mb-4">Welcome, <?= $_SESSION['username']; ?> 👋</h2>
    <div class="row g-4">

        <div class="col-md-4">
            <a href="sub.php" class="text-decoration-none text-dark">
            <div class="card p-4 shadow-sm">
                <i class="bi bi-box-seam"></i>
                <p class="card-title mt-2">Add Item</p>
            </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="supplier_add.php" class="text-decoration-none text-dark">
            <div class="card p-4 shadow-sm">
                <i class="bi bi-person-plus"></i>
                <p class="card-title mt-2">Add Supplier</p>
            </div>
            </a>
        </div>
		
		<div class="col-md-4">
            <a href="customer_add.php" class="text-decoration-none text-dark">
            <div class="card p-4 shadow-sm">
                <i class="bi bi-person-plus"></i>
                <p class="card-title mt-2">Add Customer</p>
            </div>
            </a>
        </div>
		
		<div class="col-md-4">
            <a href="invoicee.php" class="text-decoration-none text-dark">
            <div class="card p-4 shadow-sm">
                <i class="bi bi-person-plus"></i>
                <p class="card-title mt-2">Invoice</p>
            </div>
            </a>
        </div>

        <div class="col-md-4">
            <a href="logout.php" class="text-decoration-none text-dark">
            <div class="card p-4 shadow-sm">
                <i class="bi bi-box-arrow-right"></i>
                <p class="card-title mt-2">Logout</p>
            </div>
            </a>
        </div>

    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>