<?php
session_start();
include "koneksi.php";

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $layanan = $_POST['layanan'];
    $status = "Proses"; 

    $nama_file_foto = "";
    if(isset($_FILES['foto']['name'][0]) && $_FILES['foto']['name'][0] != "") {
        $jumlah_file = count($_FILES['foto']['name']);
        $kumpulan_nama_file = [];
        
        for($i = 0; $i < $jumlah_file; $i++){
            $nama_file = $_FILES['foto']['name'][$i];
            $tmp_file = $_FILES['foto']['tmp_name'][$i];
            
            // Simpan foto ke folder img
            move_uploaded_file($tmp_file, "img/".$nama_file);
            $kumpulan_nama_file[] = $nama_file;
        }
        $nama_file_foto = implode(",", $kumpulan_nama_file); 
    }

    $query = mysqli_query($conn, "INSERT INTO pesanan (nama_pelanggan, layanan, bukti_foto, status) VALUES ('$nama', '$layanan', '$nama_file_foto', '$status')");

    if($query){
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>