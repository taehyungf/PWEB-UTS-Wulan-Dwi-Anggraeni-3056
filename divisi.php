<?php
require_once 'config.php';

// Proses Create
if (isset($_POST['create'])) {
    $nama_divisi = sanitize($_POST['nama_divisi']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $kuota = sanitize($_POST['kuota']);
    
    $query = "INSERT INTO divisi (nama_divisi, deskripsi, kuota) VALUES ('$nama_divisi', '$deskripsi', '$kuota')";
    
    if (mysqli_query($conn, $query)) {
        set_message('success', 'Data divisi berhasil ditambahkan!');
    } else {
        set_message('error', 'Gagal menambahkan data: ' . mysqli_error($conn));
    }
    redirect('divisi.php');
}

// Proses Update
if (isset($_POST['update'])) {
    $id_divisi = sanitize($_POST['id_divisi']);
    $nama_divisi = sanitize($_POST['nama_divisi']);
    $deskripsi = sanitize($_POST['deskripsi']);
    $kuota = sanitize($_POST['kuota']);
    
    $query = "UPDATE divisi SET nama_divisi='$nama_divisi', deskripsi='$deskripsi', kuota='$kuota' WHERE id_divisi='$id_divisi'";
    
    if (mysqli_query($conn, $query)) {
        set_message('success', 'Data divisi berhasil diupdate!');
    } else {
        set_message('error', 'Gagal mengupdate data: ' . mysqli_error($conn));
    }
    redirect('divisi.php');
}

// Proses Delete
if (isset($_GET['delete'])) {
    $id_divisi = sanitize($_GET['delete']);
    
    $query = "DELETE FROM divisi WHERE id_divisi='$id_divisi'";
    
    if (mysqli_query($conn, $query)) {
        set_message('success', 'Data divisi berhasil dihapus!');
    } else {
        set_message('error', 'Gagal menghapus data: ' . mysqli_error($conn));
    }
    redirect('divisi.php');
}

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_divisi = sanitize($_GET['edit']);
    $query = "SELECT * FROM divisi WHERE id_divisi='$id_divisi'";
    $result = mysqli_query($conn, $query);
    $edit_data = mysqli_fetch_assoc($result);
}

// Read - Ambil semua data divisi
$query = "SELECT * FROM divisi ORDER BY id_divisi DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Divisi - Sistem Rekrutmen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .navbar { box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
        .navbar-custom {background: #3c7affff;}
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
                        <a class="nav-link active" href="divisi.php">Divisi</a>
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

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-<?php echo $edit_data ? 'pencil-square' : 'plus-circle'; ?>"></i>
                            <?php echo $edit_data ? 'Edit Divisi' : 'Tambah Divisi Baru'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <?php if ($edit_data): ?>
                                <input type="hidden" name="id_divisi" value="<?php echo $edit_data['id_divisi']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Divisi <span class="text-danger">*</span></label>
                                <input type="text" name="nama_divisi" class="form-control" 
                                       value="<?php echo $edit_data ? $edit_data['nama_divisi'] : ''; ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="3"><?php echo $edit_data ? $edit_data['deskripsi'] : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Kuota <span class="text-danger">*</span></label>
                                <input type="number" name="kuota" class="form-control" min="1"
                                       value="<?php echo $edit_data ? $edit_data['kuota'] : '5'; ?>" required>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <?php if ($edit_data): ?>
                                    <button type="submit" name="update" class="btn btn-warning">
                                        <i class="bi bi-save"></i> Update Data
                                    </button>
                                    <a href="divisi.php" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Batal
                                    </a>
                                <?php else: ?>
                                    <button type="submit" name="create" class="btn btn-primary">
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
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Divisi</h5>
                    </div>
                    <div class="card-body">
                        <?php show_message(); ?>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Divisi</th>
                                        <th>Deskripsi</th>
                                        <th>Kuota</th>
                                        <th width="150">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $no = 1;
                                    if (mysqli_num_rows($result) > 0):
                                        while($row = mysqli_fetch_assoc($result)): 
                                    ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><strong><?php echo $row['nama_divisi']; ?></strong></td>
                                            <td><?php echo substr($row['deskripsi'], 0, 50) . '...'; ?></td>
                                            <td><span class="badge bg-info"><?php echo $row['kuota']; ?> orang</span></td>
                                            <td>
                                                <a href="divisi.php?edit=<?php echo $row['id_divisi']; ?>" 
                                                   class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="divisi.php?delete=<?php echo $row['id_divisi']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Yakin ingin menghapus divisi ini?')" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Belum ada data divisi</td>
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