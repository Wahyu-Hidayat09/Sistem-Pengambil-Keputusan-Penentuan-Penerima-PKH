<?php
session_start();
include "db.php"; 

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// ======= TAMBAH DATA =======
if (isset($_POST['action']) && $_POST['action'] === 'add') {
    $kode = strtoupper(mysqli_real_escape_string($koneksi, $_POST['kode']));
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $keterangan = $_POST['keterangan']; // Benefit / Cost
    $bobot = (float)$_POST['bobot'];

    mysqli_query($koneksi, "INSERT INTO tbl_kriteria (kode,nama,keterangan,bobot)
                            VALUES ('$kode','$nama','$keterangan','$bobot')");
    header("Location: kriteria.php");
    exit;
}

// ======= EDIT DATA =======
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = (int)$_POST['id'];
    $kode = strtoupper(mysqli_real_escape_string($koneksi, $_POST['kode']));
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $keterangan = $_POST['keterangan'];
    $bobot = (float)$_POST['bobot'];

    mysqli_query($koneksi, "UPDATE tbl_kriteria SET 
        kode='$kode', nama='$nama', keterangan='$keterangan', bobot='$bobot'
        WHERE id_kriteria=$id");
    header("Location: kriteria.php");
    exit;
}

// ======= HAPUS DATA =======
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM tbl_kriteria WHERE id_kriteria=$id");
    header("Location: kriteria.php");
    exit;
}

// Ambil semua kriteria
$kriterias = [];
$data = mysqli_query($koneksi, "SELECT * FROM tbl_kriteria ORDER BY id_kriteria ASC");
while ($row = mysqli_fetch_assoc($data)) {
    $kriterias[] = $row;
}

// Hitung total bobot
$totalBobot = 0;
foreach($kriterias as $k) {
    $totalBobot += $k['bobot'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kriteria Dinamis - SPK SMART</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body { background-color: #eef3f7; font-family: 'Segoe UI', sans-serif; }

/* NAVBAR DISAMAKAN PERSIS DENGAN DASHBOARD */
.navbar {
    background: linear-gradient(90deg, #5a67d8, #6b46c1);
    box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    padding: 0.8rem 1rem;
}

.navbar-brand img {
    width: 75px; 
    height: auto;
    filter: drop-shadow(0px 0px 3px rgba(255,255,255,0.8));
}

.navbar .btn-light {
    background: rgba(255,255,255,0.9);
    color: #333;
    margin-left: 5px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.navbar .btn-light:hover, .navbar .btn-light.active {
    background: #fff;
    transform: translateY(-2px);
    color: #5a67d8;
}

/* TAMPILAN LAIN TETAP DIPERTAHANKAN */
.card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.table th { text-align: center; }
.table-hover tbody tr:hover { background-color: rgba(13,110,253,0.05); }
.table-primary th { background-color: #0d6efd !important; color: #fff; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php" style="font-size: 1.4rem; font-family: 'Poppins', sans-serif;">
        <img src="logo-agam.png" alt="Logo Agam" class="d-inline-block align-text-top me-3">
        KECAMATAN BASO
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMenu">
      <div class="d-flex ms-auto gap-2">
        <a class="btn btn-light btn-sm" href="dashboard.php">Dashboard</a>
        <a class="btn btn-light btn-sm active" href="kriteria.php">Kriteria</a>
        <a class="btn btn-light btn-sm" href="alternatif.php">Alternatif</a>
        <a class="btn btn-light btn-sm" href="perhitungan.php">Perhitungan</a>
        <a class="btn btn-danger btn-sm" href="logout.php">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-4">

  <div class="row g-3">
    <div class="col-lg-4">
      <div class="card p-3">
        <?php if(isset($_GET['edit'])): 
            $id = (int)$_GET['edit'];
            $q = mysqli_query($koneksi,"SELECT * FROM tbl_kriteria WHERE id_kriteria=$id LIMIT 1");
            $row = mysqli_fetch_assoc($q);
        ?>
        <h5>Edit Kriteria</h5>
        <form method="post">
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $id ?>">
            <div class="mb-2"><label>Kode</label>
                <input type="text" name="kode" class="form-control" required value="<?= $row['kode'] ?>">
            </div>
            <div class="mb-2"><label>Nama Kriteria</label>
                <input type="text" name="nama" class="form-control" required value="<?= $row['nama'] ?>">
            </div>
            <div class="mb-2"><label>Keterangan</label>
                <select name="keterangan" class="form-control">
                    <option value="Benefit" <?= $row['jenis']=='Benefit'?'selected':'' ?>>Benefit</option>
                    <option value="Cost" <?= $row['jenis']=='Cost'?'selected':'' ?>>Cost</option>
                </select>
            </div>
            <div class="mb-2"><label>Bobot (%)</label>
                <input type="number" step="0.01" name="bobot" class="form-control" required value="<?= $row['bobot'] ?>">
            </div>
            <button class="btn btn-primary w-100 mt-2">Simpan</button>
            <a href="kriteria.php" class="btn btn-secondary w-100 mt-2">Batal</a>
        </form>
        <?php else: ?>
        <h5>Tambah Kriteria</h5>
        <form method="post">
            <input type="hidden" name="action" value="add">
            <div class="mb-2"><label>Kode</label>
                <input type="text" name="kode" class="form-control" required>
            </div>
            <div class="mb-2"><label>Nama Kriteria</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-2"><label>Keterangan</label>
                <select name="keterangan" class="form-control">
                    <option value="Benefit">Benefit</option>
                    <option value="Cost">Cost</option>
                </select>
            </div>
            <div class="mb-2"><label>Bobot (%)</label>
                <input type="number" step="0.01" name="bobot" class="form-control" required>
            </div>
            <button class="btn btn-success w-100 mt-2">Tambah</button>
        </form>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="card p-3">
        <h5>Daftar Kriteria</h5>
        <table class="table table-bordered table-hover table-sm align-middle text-center">
            <thead class="table-primary">
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Keterangan</th>
                    <th>Bobot (%)</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($kriterias)): ?>
                <tr><td colspan="6" class="text-center text-muted">Belum ada kriteria</td></tr>
                <?php else: $no=1; foreach($kriterias as $k): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $k['kode'] ?></td>
                    <td><?= $k['nama'] ?></td>
                    <td><?= $k['jenis'] ?></td>
                    <td><?= $k['bobot'] ?></td>
                    <td>
                        <a href="kriteria.php?edit=<?= $k['id_kriteria'] ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="kriteria.php?hapus=<?= $k['id_kriteria'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold text-center">
                    <td colspan="4" class="text-end">Total Bobot</td>
                    <td><?= $totalBobot ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
      </div>
    </div>
  </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>