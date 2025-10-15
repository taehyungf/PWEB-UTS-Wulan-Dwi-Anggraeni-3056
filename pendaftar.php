<?php
require_once 'config.php';

// Proses Create
if (isset($_POST['create'])) {
    $nim = sanitize($_POST['nim']);
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $email = sanitize($_POST['email']);
    $no_telepon = sanitize($_POST['no_telepon']);
    $jurusan = sanitize($_POST['jurusan']);
    $semester = sanitize($_POST['semester']);
    $id_divisi = sanitize($_POST['id_divisi']);
    $status = sanitize($_POST['status']);
    
    $query = "INSERT INTO pendaftar (nim, nama_lengkap, email, no_telepon, jurusan, semester, id_divisi, status) 
              VALUES ('$nim', '$nama_lengkap', '$email', '$no_telepon', '$jurusan', '$semester', '$id_divisi', '$status')";
    
    if (mysqli_query($conn, $query)) {
        set_message('success', 'Data pendaftar berhasil ditambahkan!');
    } else {
        set_message('error', 'Gagal menambahkan data: ' . mysqli_error($conn));
    }
    redirect('pendaftar.php');
}

// Proses Update
if (isset($_POST['update'])) {
    $id_pendaftar = sanitize($_POST['id_pendaftar']);
    $nim = sanitize($_POST['nim']);
    $nama_lengkap = sanitize($_POST['nama_lengkap']);
    $email = sanitize($_POST['email']);
    $no_telepon = sanitize($_POST['no_telepon']);
    $jurusan = sanitize($_POST['jurusan']);
    $semester = sanitize($_POST['semester']);
    $id_divisi = sanitize($_POST['id_divisi']);
    $status = sanitize($_POST['status']);
    
    $query = "UPDATE pendaftar SET nim='$nim', nama_lengkap='$nama_lengkap', email='$email', 
              no_telepon='$no_telepon', jurusan='$jurusan', semester='$semester', 
              id_divisi='$id_divisi', status='$status' WHERE id_pendaftar='$id_pendaftar'";
    
    if (mysqli_query($conn, $query)) {
        set_message('success', 'Data pendaftar berhasil diupdate!');
    } else {
        set_message('error', 'Gagal mengupdate data: ' . mysqli_error($conn));
    }
    redirect('pendaftar.php');
}

// Proses Delete
if (isset($_GET['delete'])) {
    $id_pendaftar = sanitize($_GET['delete']);
    
    $query = "DELETE FROM pendaftar WHERE id_pendaftar='$id_pendaftar'";
    
    if (mysqli_query($conn, $query)) {
        set_message('success', 'Data pendaftar berhasil dihapus!');
    } else {
        set_message('error', 'Gagal menghapus data: ' . mysqli_error($conn));
    }
    redirect('pendaftar.php');
}

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_pendaftar = sanitize($_GET['edit']);
    $query = "SELECT * FROM pendaftar WHERE id_pendaftar='$id_pendaftar'";
    $result = mysqli_query($conn, $query);
    $edit_data = mysqli_fetch_assoc($result);
}

// Read - Ambil semua data pendaftar dengan join ke divisi
$query = "SELECT p.*, d.nama_divisi 
          FROM pendaftar p 
          LEFT JOIN divisi d ON p.id_divisi = d.id_divisi 
          ORDER BY p.id_pendaftar DESC";
$result = mysqli_query($conn, $query);

// Ambil data divisi untuk dropdown
$query_divisi = "SELECT * FROM divisi ORDER BY nama_divisi ASC";
$result_divisi = mysqli_query($conn, $query_divisi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pendaftar - Sistem Rekrutmen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .navbar-custom {background: #13805bff;}
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.1); }
    </style>
</head>
<body class="bg-light">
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
                        <a class="nav-link" href="index.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="divisi.php">Divisi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pendaftar.php">Pendaftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="jadwal.php">Jadwal Wawancara</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-<?php echo $edit_data ? 'pencil-square' : 'plus-circle'; ?>"></i>
                            <?php echo $edit_data ? 'Edit Pendaftar' : 'Tambah Pendaftar Baru'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <?php if ($edit_data): ?>
                                <input type="hidden" name="id_pendaftar" value="<?php echo $edit_data['id_pendaftar']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label">NIM <span class="text-danger">*</span></label>
                                <input type="text" name="nim" class="form-control" 
                                       value="<?php echo $edit_data ? $edit_data['nim'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" class="form-control" 
                                       value="<?php echo $edit_data ? $edit_data['nama_lengkap'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo $edit_data ? $edit_data['email'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="no_telepon" class="form-control" 
                                       value="<?php echo $edit_data ? $edit_data['no_telepon'] : ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control" 
                                       value="<?php echo $edit_data ? $edit_data['jurusan'] : ''; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Semester</label>
                                <input type="number" name="semester" class="form-control" min="1" max="14"
                                       value="<?php echo $edit_data ? $edit_data['semester'] : '3'; ?>">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Divisi yang Dipilih <span class="text-danger">*</span></label>
                                <select name="id_divisi" class="form-select" required>
                                    <option value="">-- Pilih Divisi --</option>
                                    <?php 
                                    mysqli_data_seek($result_divisi, 0);
                                    while($divisi = mysqli_fetch_assoc($result_divisi)): 
                                    ?>
                                        <option value="<?php echo $divisi['id_divisi']; ?>"
                                                <?php echo ($edit_data && $edit_data['id_divisi'] == $divisi['id_divisi']) ? 'selected' : ''; ?>>
                                            <?php echo $divisi['nama_divisi']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="Menunggu" <?php echo ($edit_data && $edit_data['status'] == 'Menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                                    <option value="Lolos" <?php echo ($edit_data && $edit_data['status'] == 'Lolos') ? 'selected' : ''; ?>>Lolos</option>
                                    <option value="Tidak Lolos" <?php echo ($edit_data && $edit_data['status'] == 'Tidak Lolos') ? 'selected' : ''; ?>>Tidak Lolos</option>
                                </select>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <?php if ($edit_data): ?>
                                    <button type="submit" name="update" class="btn btn-warning">
                                        <i class="bi bi-save"></i> Update Data
                                    </button>
                                    <a href="pendaftar.php" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Batal
                                    </a>
                                <?php else: ?>
                                    <button type="submit" name="create" class="btn btn-success">
                                        <i class="bi bi-plus-circle"></i> Tambah Data
                                    </button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Pendaftar</h5>
                    </div>
                    <div class="card-body">
                        <?php show_message(); ?>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>NIM</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Jurusan</th>
                                        <th>Divisi</th>
                                        <th>Status</th>
                                        <th width="100">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    if (mysqli_num_rows($result) > 0):
                                        while($row = mysqli_fetch_assoc($result)): 
                                            $badge_class = '';
                                            switch($row['status']) {
                                                case 'Lolos':
                                                    $badge_class = 'bg-success';
                                                    break;
                                                case 'Tidak Lolos':
                                                    $badge_class = 'bg-danger';
                                                    break;
                                                default:
                                                    $badge_class = 'bg-warning';
                                            }
                                    ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><strong><?php echo $row['nim']; ?></strong></td>
                                            <td><?php echo $row['nama_lengkap']; ?></td>
                                            <td><small><?php echo $row['email']; ?></small></td>
                                            <td><?php echo $row['jurusan']; ?></td>
                                            <td><span class="badge bg-info"><?php echo $row['nama_divisi'] ?? '-'; ?></span></td>
                                            <td><span class="badge <?php echo $badge_class; ?>"><?php echo $row['status']; ?></span></td>
                                            <td>
                                                <a href="pendaftar.php?edit=<?php echo $row['id_pendaftar']; ?>" 
                                                   class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="pendaftar.php?delete=<?php echo $row['id_pendaftar']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Yakin ingin menghapus pendaftar ini?')" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">Belum ada data pendaftar</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>