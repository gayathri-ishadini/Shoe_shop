<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // 🔥 mysqli prepared statement
    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");

    if ($stmt) {

        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        mysqli_stmt_close($stmt);

        if ($user) {

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];

                header("Location: dashboard.php");
                exit();

            } else {
                $error = "Incorrect password!";
            }

        } else {
            $error = "User not found!";
        }

    } else {
        $error = "Query error!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>POS Login</title>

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
.btn-login {
    width:100%;
    padding: 12px;
    border:none;
    border-radius:10px;
    font-weight:600;
    background-color:#0056b3;
    color:white;
    cursor:pointer;
}
.btn-login:hover {
    background-color:#003d80;
}

.btn-register {
    display:block;
    width:100%;
    margin-top:15px;
    padding:12px;
    border-radius:10px;
    text-align:center;
    font-weight:600;
    background-color:#28a745;
    color:white;
    text-decoration:none;
}
.btn-register:hover {
    background-color:#1e7e34;
}

.error {
    background:#ffdddd;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
    color:#a00;
}
.password-wrapper {
    position: relative;
}
.toggle-password {
    position: absolute;
    right: 10px;
    top: 12px;
    cursor: pointer;
}
</style>

</head>
<body>

<div class="card-box">
    <h3>🔒 POS System Login</h3>

    <?php if($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="username" class="form-control" placeholder="Username" required>

        <div class="password-wrapper">
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
            <span class="toggle-password" onclick="togglePass()">👁</span>
        </div>

        <button class="btn-login" type="submit">Login</button>
    </form>

    <a href="create_user.php" class="btn-register">➕ Register New User</a>
</div>

<script>
function togglePass() {
    let p = document.getElementById("password");
    p.type = (p.type === "password") ? "text" : "password";
}
</script>

</body>
</html>