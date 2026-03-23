<?php
$host = "localhost";
$user = "root"; // ያንተ የ MySQL username
$pass = "";     // ያንተ የ MySQL password
$dbname = "schoolmanagementsystem";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>