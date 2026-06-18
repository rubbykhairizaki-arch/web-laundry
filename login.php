<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");
    
    if (mysqli_num_rows($cek) === 1) {
        $data = mysqli_fetch_assoc($cek);
        
        if (password_verify($password, $data['password'])) {
            $_SESSION['status'] = "login";
            $_SESSION['username'] = $username;
            header("Location: index.php");
            exit; 
        } else {
            $error = "Password yang Anda masukkan salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TUBO LAUNDRY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #0d6efd; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); background-color: white; padding: 2rem; }
        .fade-in { animation: fadeIn 0.8s ease-in-out; }
        @keyframes fadeIn { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>
    <div class="login-card fade-in">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-primary"><i class="bi bi-droplet-fill"></i> TUBO</h2>
            <p class="text-muted mb-0">Sistem Informasi Laundry</p>
        </div>
        <?php if(isset($error)) { ?>
            <div class="alert alert-danger text-center py-2"><?= $error ?></div>
        <?php } ?>
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label fw-semibold">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan admin" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100 fw-bold py-2">Masuk ke Dashboard</button>
        </form>
    </div>
</body>
</html>