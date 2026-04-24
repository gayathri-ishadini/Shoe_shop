<?php
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // 🔥 mysqli prepared statement
    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)");

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, "ss", $username, $password);

        if (mysqli_stmt_execute($stmt)) {
            $message = "✅ User created successfully!";
        } else {
            $message = "❌ Error creating user!";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "❌ Prepare failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Create User</title>

<style>
body {
    margin:0;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:"Segoe UI", sans-serif;
    background: linear-gradient(160deg, #99ccff, #3399ff);
}
.card-box {
    width: 420px;
    padding: 40px;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 12px 30px rgba(0,0,0,0.1);
    text-align: center;
}
.card-box h3 {
    margin-bottom: 25px;
    color: #0056b3;
    font-weight: 700;
}
.form-control {
    width:100%;
    height: 45px;
    border-radius: 10px;
    border:1px solid #ccc;
    padding:10px;
    margin-bottom:15px;
}
.btn-submit {
    width:100%;
    padding: 12px;
    border:none;
    border-radius:10px;
    font-weight:600;
    background-color:#28a745;
    color:white;
    cursor:pointer;
}
.btn-submit:hover {
    background-color:#1e7e34;
}
.message {
    margin-bottom:15px;
    padding:10px;
    border-radius:8px;
    background:#e6ffe6;
    color:#155724;
}
</style>

</head>
<body>

<div class="card-box">
    <h3>➕ Create New User</h3>

    <?php if($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>

        <button type="submit" class="btn-submit">Create User</button>
    </form>

    <a href="login.php" class="btn-register">Back to LOGIN</a>
</div>

</body>
</html>