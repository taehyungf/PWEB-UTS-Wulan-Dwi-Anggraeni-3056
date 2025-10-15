<?php
require_once 'config.php';

// Hitung statistik
$query_pendaftar = "SELECT COUNT(*) as total FROM pendaftar";
$result_pendaftar = mysqli_query($conn, $query_pendaftar);
$total_pendaftar = mysqli_fetch_assoc($result_pendaftar)['total'];

$query_divisi = "SELECT COUNT(*) as total FROM divisi";
$result_divisi = mysqli_query($conn, $query_divisi);
$total_divisi = mysqli_fetch_assoc($result_divisi)['total'];

$query_jadwal = "SELECT COUNT(*) as total FROM jadwal_wawancara WHERE status_wawancara = 'Terjadwal'";
$result_jadwal = mysqli_query($conn, $query_jadwal);
$total_jadwal = mysqli_fetch_assoc($result_jadwal)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rekrutmen Organisasi Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }
        .card {
            transition: transform 0.2s;
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,.1);
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 12px rgba(0,0,0,.15);
        }
        .hero-section {
            background: linear-gradient(135deg, #e0f04cff 0%, #59af31ff 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-top: -30px;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #e2cf22ff 0%, #2c963dff 100%);
        }
        .border-pink { 
            border-color: #3c7affff !important; 
        }
        .border-purple { 
            border-color: #13805bff !important; 
        }
        .border-orange { 
            border-color: #ebe72cff !important; 
        }


    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-people-fill"></i> Rekrutmen Ormawa
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="divisi.php">Divisi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pendaftar.php">Pendaftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="jadwal.php">Jadwal Wawancara</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">Sistem Rekrutmen</h1>
            <h2 class="h4 mb-4">Organisasi Mahasiswa</h2>
            <p class="lead">Fakultas Ilmu Komputer UNEJ</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Statistics -->
        <div class="row mb-5">
            <div class="col-md-4 mb-3">
                <div class="card stat-card text-center border-start border-pink border-4">
                    <div class="card-body">
                        <i class="bi bi-person-plus text-primary" style="font-size: 3rem;"></i>
                        <h3 class="mt-3 mb-2"><?php echo $total_pendaftar; ?></h3>
                        <p class="text-muted mb-0">Total Pendaftar</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card text-center border-start border-purple border-4">
                    <div class="card-body">
                        <i class="bi bi-diagram-3 text-success" style="font-size: 3rem;"></i>
                        <h3 class="mt-3 mb-2"><?php echo $total_divisi; ?></h3>
                        <p class="text-muted mb-0">Divisi Tersedia</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card stat-card text-center border-start border-orange border-4">
                    <div class="card-body">
                        <i class="bi bi-calendar-check text-warning" style="font-size: 3rem;"></i>
                        <h3 class="mt-3 mb-2"><?php echo $total_jadwal; ?></h3>
                        <p class="text-muted mb-0">Jadwal Terjadwal</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access -->
        <h3 class="mb-4">Menu Utama</h3>
        <div class="row mb-5">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-diagram-3-fill text-primary" style="font-size: 4rem;"></i>
                        <h5 class="card-title mt-3">Kelola Divisi</h5>
                        <p class="card-text text-muted">Tambah, edit, dan hapus data divisi organisasi</p>
                        <a href="divisi.php" class="btn btn-primary">
                            <i class="bi bi-arrow-right-circle"></i> Buka
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill text-success" style="font-size: 4rem;"></i>
                        <h5 class="card-title mt-3">Kelola Pendaftar</h5>
                        <p class="card-text text-muted">Kelola data calon anggota yang mendaftar</p>
                        <a href="pendaftar.php" class="btn btn-success">
                            <i class="bi bi-arrow-right-circle"></i> Buka
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar2-week-fill text-warning" style="font-size: 4rem;"></i>
                        <h5 class="card-title mt-3">Jadwal Wawancara</h5>
                        <p class="card-text text-muted">Atur jadwal dan lokasi seleksi wawancara</p>
                        <a href="jadwal.php" class="btn btn-warning">
                            <i class="bi bi-arrow-right-circle"></i> Buka
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light py-4 mt-5">
        <div class="container text-center text-muted">
            <p class="mb-0">&copy; 2025 Sistem Rekrutmen Organisasi Mahasiswa</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>