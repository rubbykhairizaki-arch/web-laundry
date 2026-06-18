<?php
session_start();

// Cek apakah user sudah login, jika belum arahkan kembali ke login.php
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("Location: login.php");
    exit(); 
}

// Hubungkan ke database
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUBO LAUNDRY - Dashboard</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body { background-color: #f4f7f6; }
        .fade-in { animation: fadeIn 1s ease-in-out; }
        @keyframes fadeIn { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        #signatureCanvas { border: 2px dashed #0d6efd; border-radius: 8px; cursor: crosshair; background-color: #f8f9fa; }
        .navbar { box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <audio id="successSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#"><i class="bi bi-droplet-fill"></i> TUBO LAUNDRY</a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">Halo, <?= htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?');">
                   Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4 fade-in">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-dark text-white">
                        <i class="bi bi-camera-video"></i> SOP Penerimaan Laundry
                    </div>
                    <div class="card-body text-center">
                        <video width="100%" controls poster="https://images.unsplash.com/photo-1545042746-ec9e5a59ea74?q=80&w=400&auto=format&fit=crop" style="height: 250px; object-fit: cover; border-radius: 8px;">
                            <source src="assets/vidio/CONTOH.mp4" type="video/mp4">
                            Browser Anda tidak mendukung tag video.
                        </video>
                        <p class="mt-2 text-muted small">Tonton panduan sebelum memproses pesanan baru.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-8 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold">Data Pesanan Laundry</h5>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                            <i class="bi bi-plus-circle"></i> Tambah Pesanan
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="laundryTable" class="table table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Pelanggan</th>
                                        <th>Layanan</th>
                                        <th>Berat (Kg)</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $data_pesanan = mysqli_query($conn, "SELECT * FROM pesanan ORDER BY id DESC");
                                    while($row = mysqli_fetch_assoc($data_pesanan)) {
                                    ?>
                                    <tr>
                                        <td>ORD-00<?= $row['id'] ?></td>
                                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                                        <td><?= htmlspecialchars($row['layanan']) ?></td>
                                        <td>5.0</td> 
                                        <td><span class="badge bg-warning text-dark"><?= htmlspecialchars($row['status']) ?></span></td>
                                        <td>
                                            <button class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i></button>
                                            <a href="hapus.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data pesanan ini?')"><i class="bi bi-trash"></i></a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="tambah.php" method="POST" enctype="multipart/form-data" id="laundryForm">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title"><i class="bi bi-cart-plus"></i> Form Pesanan Baru</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Pelanggan</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Layanan</label>
                                <select class="form-select" name="layanan" required>
                                    <option value="">Pilih Layanan</option>
                                    <option value="Cuci Setrika Reguler">Cuci Setrika Reguler</option>
                                    <option value="Cuci Kering Ekspres">Cuci Kering Ekspres</option>
                                    <option value="Cuci Selimut">Cuci Selimut</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Upload Bukti Pakaian Bisa lebih dari 1 foto</label>
                            <input class="form-control" type="file" name="foto[]" id="formFileMultiple" multiple accept="image/*" required>
                            <div class="form-text">Unggah foto kondisi pakaian saat diserahkan.</div>
                        </div>

                        <div class="mb-3 text-center">
                            <label class="form-label d-block text-start">Tanda Tangan Pelanggan</label>
                            <canvas id="signatureCanvas" width="400" height="150"></canvas>
                            <div class="mt-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="clearCanvas">Bersihkan TTD</button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan" class="btn btn-primary" onclick="mainkanSuara()">Simpan Pesanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            var table = $('#laundryTable').DataTable({
                lengthChange: false,
                buttons: [
                    { extend: 'excel', className: 'btn btn-success btn-sm' },
                    { extend: 'pdf', className: 'btn btn-danger btn-sm' },
                    { extend: 'print', className: 'btn btn-secondary btn-sm' }
                ],
                language: {
                    search: "Pencarian:",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    emptyTable: "Belum ada data pesanan.",
                    paginate: { previous: "Sblm", next: "Lanjut" }
                }
            });
            table.buttons().container().appendTo('#laundryTable_wrapper .col-md-6:eq(0)');
        });

        const canvas = document.getElementById('signatureCanvas');
        const ctx = canvas.getContext('2d');
        let isDrawing = false;

        canvas.addEventListener('mousedown', startPosition);
        canvas.addEventListener('mouseup', endPosition);
        canvas.addEventListener('mousemove', draw);

        function startPosition(e) { isDrawing = true; draw(e); }
        function endPosition() { isDrawing = false; ctx.beginPath(); }
        function draw(e) {
            if (!isDrawing) return;
            const rect = canvas.getBoundingClientRect();
            ctx.lineWidth = 3; ctx.lineCap = 'round'; ctx.strokeStyle = '#000';
            ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
            ctx.stroke(); ctx.beginPath();
            ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
        }

        document.getElementById('clearCanvas').addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        });

        function mainkanSuara() {
            document.getElementById('successSound').play();
        }
    </script>
</body>
</html>