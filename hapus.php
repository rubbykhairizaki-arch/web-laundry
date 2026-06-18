<?php
session_start();
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit(); 
}

include "koneksi.php";

$id = $_GET['id'];
$query = mysqli_query($conn, "DELETE FROM pesanan WHERE id='$id'");

header("Location: index.php");
exit;
?>