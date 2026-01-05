<?php
session_start();
require_once "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=notloggedin");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['pName']);
    $price = trim($_POST['pPrice']);

    if ($name === "" || $price === "") {
        header("Location: index.php?error=emptyproduct");
        exit;
    }

    $price = floatval($price);

    $sql = "INSERT INTO products (name, price) VALUES (?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sd", $name, $price);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?success=productadded");
        exit;
    } else {
        header("Location: index.php?error=dberror");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
