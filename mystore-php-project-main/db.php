<?php
$host = "localhost";
$user = "root";
$pass = "";          // default XAMPP MySQL password is empty
$dbname = "mystore_db";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
