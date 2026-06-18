<?php
include "koneksi.php";

$username = "admin";
$password_asli = "admin123";
$password_hash = password_hash($password_asli, PASSWORD_DEFAULT);

$query = mysqli_query($conn, "INSERT INTO user (username, password) VALUES ('$username', '$password_hash')");

if ($query) {
    echo "Admin berhasil dibuat! Silakan hapus file setup.php ini untuk keamanan.";
} else {
    echo "Gagal membuat admin.";
}
?>