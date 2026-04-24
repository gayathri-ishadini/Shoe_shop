<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "shoe_shop";   // 👈 ඔයාගේ database name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("DB Connection Failed: " . mysqli_connect_error());
}

?>