<?php
include 'koneksi.php';

$status = "";
$error_msg = "";

// Logika Hapus Data
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $query = "DELETE FROM Bus WHERE bus_id = '$id'";
    
    if (mysqli_query($conn, $query)) {
        $status = "sukses";
    } else {
        $status = "gagal";
        $error_msg = mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Transportasi Kampus</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(rgba(255, 255, 255, 0.85), rgba(255, 255, 255, 0.95)), 
                        url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=2069&auto=format&fit=crop') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }
        .navbar {
            background: rgba(13, 110, 253, 0.9) !important; 
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .card {
            border: none;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden; 
        }
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 25px;
        }
        .table { margin-bottom: 0; }
        .table thead th {
            background-color: rgba(248, 249, 250, 0.5);
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            border-bottom: 2px solid #eee;
        }
        .table tbody tr:hover { background-color: rgba(13, 110, 253, 0.05); }
        .badge-status {
            padding: 8px 12px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .modal-header {
            border-bottom: 1px solid #f0f0f0;
            background-color: #fff;
            border-radius: 15px 15px 0 0;
        }
        .modal-footer {
            border-top: none;
            padding-top: 0;
            padding-bottom: 20px;
        }
        .icon-box {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark mb-5 sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <i class="bi bi-bus-front-fill fs-4"></i> 
                <span class="fw-bold">Shuttle Kampus</span>
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-11">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="m-0 fw-bold text-primary">Data Armada Bus</h4>
                            <p class="mb-0 text-muted small">Kelola jadwal dan status bus kampus</p>
                        </div>
                        <a href="tambah.php" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm fw-medium">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Bus
                        </a>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="text-secondary">
                                    <tr>
                                        <th class="ps-4 py-3 text-center" width="5%">No</th>
                                        <th class="py-3">Identitas Bus</th>
                                        <th class="py-3">Kapasitas</th>
                                        <th class="py-3">Driver</th>
                                        <th class="py-3">Status</th>
                                        <th class="text-end pe-4 py-3" width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $query = mysqli_query($conn, "SELECT * FROM Bus ORDER BY bus_id DESC");
                                    
                                    if(mysqli_num_rows($query) == 0){
                                        echo "<tr><td colspan='6' class='text-center py-5 text-muted fst-italic'>Belum ada data bus tersedia.</td></tr>";
                                    }

                                    while ($data = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td class="text-center fw-bold text-secondary"><?= $no++; ?></td>
                                        
                                        <td>
                                            <div class="fw-bold text-dark"><?= $data['nama_bus']; ?></div>
                                            <small class="text-muted bg-light border px-2 rounded"><?= $data['nomor_plat']; ?></small>
                                        </td>
                                        
                                        <td><?= $data['kapasitas']; ?> Kursi</td>
                                        
                                        <td>
                                            <i class="bi bi-person-circle text-muted me-1"></i>
                                            <?= $data['driver']; ?>
                                        </td>
                                        
                                        <td>
                                            <?php 
                                            if($data['status_bus'] == 'aktif'){
                                                echo '<span class="badge bg-success-subtle text-success border border-success-subtle badge-status"><i class="bi bi-check-circle-fill me-1"></i> Aktif</span>';
                                            } elseif($data['status_bus'] == 'maintenance'){
                                                echo '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle badge-status"><i class="bi bi-wrench me-1"></i> Maintenance</span>';
                                            } else {
                                                echo '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle badge-status"><i class="bi bi-slash-circle me-1"></i> Non-Aktif</span>';
                                            }
                                            ?>
                                        </td>
                                        
                                        <td class="text-end pe-4">
                                            <div class="btn-group shadow-sm" role="group">
                                                <a href="ubah.php?id=<?= $data['bus_id']; ?>" class="btn btn-light btn-sm text-primary border" title="Ubah Data">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                
                                                <a href="#" 
                                                   class="btn btn-light btn-sm text-danger border" 
                                                   title="Hapus Data" 
                                                   data-bs-toggle="modal" 
                                                   data-bs-target="#deleteModal"
                                                   data-href="index.php?hapus=<?= $data['bus_id']; ?>">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4 text-secondary small opacity-75">
                    &copy; 2025 Sistem Informasi Transportasi Kampus
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center pt-5">
                    <div class="icon-box bg-danger bg-opacity-10 text-danger mb-4">
                        <i class="bi bi-trash3 fs-1"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Hapus Data Bus?</h4>
                    <p class="text-muted">Data yang dihapus tidak dapat dikembalikan. Apakah Anda yakin ingin melanjutkan?</p>
                </div>
                <div class="modal-footer justify-content-center gap-2 border-0 pb-4">
                    <button type="button" class="btn btn-light px-4 rounded-pill fw-medium" data-bs-dismiss="modal">Batal</button>
                    <a href="" id="btn-confirm-delete" class="btn btn-danger px-4 rounded-pill fw-medium">Ya, Hapus</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center pt-5">
                    <div class="icon-box-success mb-4">
                        <i class="bi bi-check-lg fs-1"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Berhasil Dihapus!</h4>
                    <p class="text-muted">Data armada telah berhasil dihapus dari database.</p>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-4">
                    <a href="index.php" class="btn btn-success px-5 rounded-pill fw-medium">OK</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="errorModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center pt-5">
                    <div class="icon-box-danger mb-4">
                        <i class="bi bi-exclamation-triangle fs-1"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Gagal Menghapus!</h4>
                    <p class="text-muted">Terjadi kesalahan saat menghapus data.<br><small class="text-danger"><?= $error_msg; ?></small></p>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-4">
                    <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .icon-box-success {
            width: 80px; height: 80px; margin: 0 auto; border-radius: 50%;
            background-color: rgba(25, 135, 84, 0.1); color: #198754;
            display: flex; align-items: center; justify-content: center;
        }
        .icon-box-danger {
            width: 80px; height: 80px; margin: 0 auto; border-radius: 50%;
            background-color: rgba(220, 53, 69, 0.1); color: #dc3545;
            display: flex; align-items: center; justify-content: center;
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const deleteModal = document.getElementById('deleteModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;

            const deleteUrl = button.getAttribute('data-href');

            const confirmButton = document.getElementById('btn-confirm-delete');
            confirmButton.setAttribute('href', deleteUrl);
        });

        document.addEventListener('DOMContentLoaded', function() {
            var status = "<?= $status; ?>";

            if (status === 'sukses') {
                var myModal = new bootstrap.Modal(document.getElementById('successModal'));
                myModal.show();
            } else if (status === 'gagal') {
                var myModal = new bootstrap.Modal(document.getElementById('errorModal'));
                myModal.show();
            }
        });
    </script>

</body>
</html>