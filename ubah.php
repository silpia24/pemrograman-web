<?php
include 'koneksi.php';

$status = "";
$error_msg = "";

$id = $_GET['id'];
$ambil = mysqli_query($conn, "SELECT * FROM Bus WHERE bus_id = '$id'");
$data = mysqli_fetch_array($ambil);

if (isset($_POST['ubah'])) {
    $nama      = $_POST['nama_bus'];
    $plat      = $_POST['nomor_plat'];
    $kapasitas = $_POST['kapasitas'];
    $driver    = $_POST['driver'];
    $status_bus = $_POST['status_bus'];

    $query = "UPDATE Bus SET 
              nama_bus='$nama', 
              nomor_plat='$plat', 
              kapasitas='$kapasitas', 
              driver='$driver', 
              status_bus='$status_bus' 
              WHERE bus_id='$id'";
    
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
    <title>Ubah Data Bus</title>
    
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
        }
        .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 20px 25px;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 10px 15px;
            border: 1px solid #dee2e6;
            background-color: rgba(255, 255, 255, 0.8);
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15);
            border-color: #86b7fe;
            background-color: #fff;
        }
        .input-group-text {
            border-radius: 10px 0 0 10px !important;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #6c757d;
        }
        .input-group .form-control { border-radius: 0 10px 10px 0 !important; }

        .modal-content {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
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
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark mb-5 sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
                <i class="bi bi-bus-front-fill fs-4"></i> 
                <span class="fw-bold">Shuttle Kampus</span>
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="m-0 fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i>Ubah Data Armada</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <input type="hidden" name="bus_id" value="<?= $data['bus_id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">NAMA BUS</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-bus-front"></i></span>
                                    <input type="text" name="nama_bus" class="form-control" value="<?= $data['nama_bus']; ?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small fw-bold">PLAT NOMOR</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-postcard"></i></span>
                                        <input type="text" name="nomor_plat" class="form-control" value="<?= $data['nomor_plat']; ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted small fw-bold">KAPASITAS</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-people"></i></span>
                                        <input type="number" name="kapasitas" class="form-control" value="<?= $data['kapasitas']; ?>" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">NAMA DRIVER</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                    <input type="text" name="driver" class="form-control" value="<?= $data['driver']; ?>" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-bold">STATUS OPERASIONAL</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-activity"></i></span>
                                    <select name="status_bus" class="form-select" required>
                                        <option value="aktif" <?= ($data['status_bus'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                        <option value="maintenance" <?= ($data['status_bus'] == 'maintenance') ? 'selected' : ''; ?>>Maintenance</option>
                                        <option value="non-aktif" <?= ($data['status_bus'] == 'non-aktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                                    </select>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" name="ubah" class="btn btn-primary py-2 rounded-3 fw-bold shadow-sm">
                                    <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                                </button>
                                <a href="index.php" class="btn btn-light py-2 rounded-3 text-muted border">
                                    <i class="bi bi-arrow-left"></i> Batal
                                </a>
                            </div>

                        </form>
                    </div>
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
                    <h4 class="fw-bold mb-2">Berhasil Diubah!</h4>
                    <p class="text-muted">Data armada telah berhasil diperbarui di database.</p>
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
                    <h4 class="fw-bold mb-2">Gagal Mengubah!</h4>
                    <p class="text-muted">Terjadi kesalahan saat mengubah data.<br><small class="text-danger"><?= $error_msg; ?></small></p>
                </div>
                <div class="modal-footer justify-content-center border-0 pb-4">
                    <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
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