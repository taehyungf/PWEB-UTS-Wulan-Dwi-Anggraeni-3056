<?php
require_once 'config.php';

// Proses Create
if (isset($_POST['create'])) {
    $id_pendaftar = sanitize($_POST['id_pendaftar']);
    $tanggal_wawancara = sanitize($_POST['tanggal_wawancara']);
    $waktu_mulai = sanitize($_POST['waktu_mulai']);
    $waktu_selesai = sanitize($_POST['waktu_selesai']);
    $lokasi = sanitize($_POST['lokasi']);
    $pewawancara = sanitize($_POST['pewawancara']);
    $catatan = sanitize($_POST['catatan']);
    $status_wawancara = sanitize($_POST['status_wawancara']);
    
    $query = "INSERT INTO jadwal_wawancara (id_pendaftar, tanggal_wawancara, waktu_mulai, waktu_selesai, lokasi, pewawancara, catatan, status_wawancara) 
              VALUES ('$id_pendaftar', '$tanggal_wawancara', '$waktu_mulai', '$waktu_selesai', '$lokasi', '$pewawancara', '$catatan', '$status_wawancara')";
    
    if (mysqli_query($conn, $query)) {
        set_message('success', 'Jadwal wawancara berhasil ditambahkan!');
    } else {
        set_message('error', 'Gagal menambahkan jadwal: ' . mysqli_error($conn));
    }
    redirect('jadwal.php');
}

// Proses Update
if (isset($_POST['update'])) {
    $id_jadwal = sanitize($_POST['id_jadwal']);
    $id_pendaftar = sanitize($_POST['id_pendaftar']);
    $tanggal_wawancara = sanitize($_POST['tanggal_wawancara']);
    $waktu_mulai = sanitize($_POST['waktu_mulai']);
    $waktu_selesai = sanitize($_POST['waktu_selesai']);
    $lokasi = sanitize($_POST['lokasi']);
    $pewawancara = sanitize($_POST['pewawancara']);
    $catatan = sanitize($_POST['catatan']);
    $status_wawancara = sanitize($_POST['status_wawancara']);
    
    $query = "UPDATE jadwal_wawancara SET id_pendaftar='$id_pendaftar', tanggal_wawancara='$tanggal_wawancara', 
              waktu_mulai='$waktu_mulai', waktu_selesai='$waktu_selesai', lokasi='$lokasi', 
              pewawancara='$pewawancara', catatan='$catatan', status_wawancara='$status_wawancara' 
              WHERE id_jadwal='$id_jadwal'";
    
    if (mysqli_query($conn, $query)) {
        set_message('success', 'Jadwal wawancara berhasil diupdate!');
    } else {
        set_message('error', 'Gagal mengupdate jadwal: ' . mysqli_error($conn));
    }
    redirect('jadwal.php');
}

// Proses Delete
if (isset($_GET['delete'])) {
    $id_jadwal = sanitize($_GET['delete']);
    
    $query = "DELETE FROM jadwal_wawancara WHERE id_jadwal='$id_jadwal'";
    
    if (mysqli_query($conn, $query)) {
        set_message('success', 'Jadwal wawancara berhasil dihapus!');
    } else {
        set_message('error', 'Gagal menghapus jadwal: ' . mysqli_error($conn));
    }
    redirect('jadwal.php');
}

// Ambil data untuk edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_jadwal = sanitize($_GET['edit']);
    $query = "SELECT * FROM jadwal_wawancara WHERE id_jadwal='$id_jadwal'";
    $result = mysqli_query($conn, $query);
    $edit_data = mysqli_fetch_assoc($result);
}

// Read - Ambil semua data jadwal dengan join ke pendaftar
$query = "SELECT j.*, p.nim, p.nama_lengkap, p.email 
          FROM jadwal_wawancara j 
          INNER JOIN pendaftar p ON j.id_pendaftar = p.id_pendaftar 
          ORDER BY j.tanggal_wawancara DESC, j.waktu_mulai DESC";
$result = mysqli_query($conn, $query);

// Ambil data pendaftar untuk dropdown
$query_pendaftar = "SELECT * FROM pendaftar ORDER BY nama_lengkap ASC";
$result_pendaftar = mysqli_query($conn, $query_pendaftar);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal Wawancara - Sistem Rekrutmen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .navbar { box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .navbar-custom {background:  #eeb600ff;}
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
                        <a class="nav-link" href="pendaftar.php">Pendaftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="jadwal.php">Jadwal Wawancara</a>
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
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">
                            <i class="bi bi-<?php echo $edit_data ? 'pencil-square' : 'plus-circle'; ?>"></i>
                            <?php echo $edit_data ? 'Edit Jadwal' : 'Tambah Jadwal Baru'; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <?php if ($edit_data): ?>
                                <input type="hidden" name="id_jadwal" value="<?php echo $edit_data['id_jadwal']; ?>">
                            <?php endif; ?>
                            
                            <div class="mb-3">
                                <label class="form-label">Pendaftar <span class="text-danger">*</span></label>
                                <select name="id_pendaftar" class="form-select" required>
                                    <option value="">-- Pilih Pendaftar --</option>
                                    <?php 
                                    mysqli_data_seek($result_pendaftar, 0);
                                    while($pendaftar = mysqli_fetch_assoc($result_pendaftar)): 
                                    ?>
                                        <option value="<?php echo $pendaftar['id_pendaftar']; ?>"
                                                <?php echo ($edit_data && $edit_data['id_pendaftar'] == $pendaftar['id_pendaftar']) ? 'selected' : ''; ?>>
                                            <?php echo $pendaftar['nim'] . ' - ' . $pendaftar['nama_lengkap']; ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Tanggal Wawancara <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal_wawancara" class="form-control" 
                                       value="<?php echo $edit_data ? $edit_data['tanggal_wawancara'] : ''; ?>" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Waktu Mulai <span class="text-danger">*</span></label>
                                    <input type="time" name="waktu_mulai" class="form-control" 
                                           value="<?php echo $edit_data ? $edit_data['waktu_mulai'] : ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Waktu Selesai <span class="text-danger">*</span></label>
                                    <input type="time" name="waktu_selesai" class="form-control" 
                                           value="<?php echo $edit_data ? $edit_data['waktu_selesai'] : ''; ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                                <input type="text" name="lokasi" class="form-control" 
                                       value="<?php echo $edit_data ? $edit_data['lokasi'] : ''; ?>" 
                                       placeholder="Contoh: Ruang Rapat A" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Pewawancara</label>
                                <input type="text" name="pewawancara" class="form-control" 
                                       value="<?php echo $edit_data ? $edit_data['pewawancara'] : ''; ?>" 
                                       placeholder="Nama pewawancara">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Catatan</label>
                                <textarea name="catatan" class="form-control" rows="2" 
                                          placeholder="Catatan tambahan..."><?php echo $edit_data ? $edit_data['catatan'] : ''; ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Status Wawancara</label>
                                <select name="status_wawancara" class="form-select">
                                    <option value="Terjadwal" <?php echo ($edit_data && $edit_data['status_wawancara'] == 'Terjadwal') ? 'selected' : ''; ?>>Terjadwal</option>
                                    <option value="Selesai" <?php echo ($edit_data && $edit_data['status_wawancara'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                                    <option value="Dibatalkan" <?php echo ($edit_data && $edit_data['status_wawancara'] == 'Dibatalkan') ? 'selected' : ''; ?>>Dibatalkan</option>
                                </select>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <?php if ($edit_data): ?>
                                    <button type="submit" name="update" class="btn btn-warning">
                                        <i class="bi bi-save"></i> Update Jadwal
                                    </button>
                                    <a href="jadwal.php" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Batal
                                    </a>
                                <?php else: ?>
                                    <button type="submit" name="create" class="btn btn-warning">
                                        <i class="bi bi-plus-circle"></i> Tambah Jadwal
                                    </button>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="bi bi-calendar2-week"></i> Daftar Jadwal Wawancara</h5>
                    </div>
                    <div class="card-body">
                        <?php show_message(); ?>
                        
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Pendaftar</th>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Lokasi</th>
                                        <th>Pewawancara</th>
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
                                            switch($row['status_wawancara']) {
                                                case 'Selesai':
                                                    $badge_class = 'bg-success';
                                                    break;
                                                case 'Dibatalkan':
                                                    $badge_class = 'bg-danger';
                                                    break;
                                                default:
                                                    $badge_class = 'bg-warning';
                                            }
                                            
                                            // Format tanggal Indonesia
                                            $tanggal = date('d/m/Y', strtotime($row['tanggal_wawancara']));
                                            $waktu = substr($row['waktu_mulai'], 0, 5) . ' - ' . substr($row['waktu_selesai'], 0, 5);
                                    ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td>
                                                <strong><?php echo $row['nama_lengkap']; ?></strong><br>
                                                <small class="text-muted"><?php echo $row['nim']; ?></small>
                                            </td>
                                            <td><?php echo $tanggal; ?></td>
                                            <td><small><?php echo $waktu; ?></small></td>
                                            <td><?php echo $row['lokasi']; ?></td>
                                            <td><?php echo $row['pewawancara'] ?? '-'; ?></td>
                                            <td><span class="badge <?php echo $badge_class; ?>"><?php echo $row['status_wawancara']; ?></span></td>
                                            <td>
                                                <a href="jadwal.php?edit=<?php echo $row['id_jadwal']; ?>" 
                                                   class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="jadwal.php?delete=<?php echo $row['id_jadwal']; ?>" 
                                                   class="btn btn-sm btn-danger" 
                                                   onclick="return confirm('Yakin ingin menghapus jadwal ini?')" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php 
                                        endwhile;
                                    else:
                                    ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">Belum ada jadwal wawancara</td>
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