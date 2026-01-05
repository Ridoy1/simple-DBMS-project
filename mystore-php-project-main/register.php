<?php
session_start();
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($full_name === "" || $email === "" || $password === "") {
        header("Location: index.php?error=emptyfields");
        exit;
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sss", $full_name, $email, $hashed);


    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['full_name'] = $full_name;
        header("Location: index.php");
        exit;
    } else {
        header("Location: index.php?error=emailexists");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
