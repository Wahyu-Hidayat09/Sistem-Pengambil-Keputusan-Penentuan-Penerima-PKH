<?php
session_start();
include "db.php";
require 'vendor/autoload.php'; 
use PhpOffice\PhpSpreadsheet\IOFactory;

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

// ===== Ambil semua kriteria =====
$kriterias = [];
$qk = mysqli_query($koneksi,"SELECT * FROM tbl_kriteria ORDER BY id_kriteria ASC");
while($r = mysqli_fetch_assoc($qk)){
    $kriterias[$r['id_kriteria']] = $r;
}

// ===== Logic Simpan (Tambah atau Update) =====
if(isset($_POST['tambah_alternatif'])){
    $nama = mysqli_real_escape_string($koneksi,$_POST['nama']);
    $id_edit = $_POST['id_edit'] ?? '';

    if($id_edit != ""){
        mysqli_query($koneksi,"UPDATE tbl_alternatif SET nama='$nama' WHERE id_alternatif=$id_edit");
        mysqli_query($koneksi,"DELETE FROM tbl_nilai_alternatif WHERE id_alternatif=$id_edit");
        $id_alternatif = $id_edit;
    } else {
        mysqli_query($koneksi,"INSERT INTO tbl_alternatif (nama) VALUES ('$nama')");
        $id_alternatif = mysqli_insert_id($koneksi);
    }

    foreach($kriterias as $id_k=>$k){
        $nilai_input = $_POST['nilai_'.$id_k] ?? '';
        $nilai_final = $nilai_input;

        switch($k['kode']){
            case 'C1': case 'C2': case 'C3': case 'C5':
                $nilai_final = ($nilai_input=='Iya')?100:50; break;
            case 'C4':
                if($nilai_input=='SD') $nilai_final=100;
                elseif($nilai_input=='SMP') $nilai_final=75;
                elseif($nilai_input=='SMA') $nilai_final=50;
                else $nilai_final=25; break;
            case 'C8':
                if($nilai_input=='Non Permanen') $nilai_final=100;
                elseif($nilai_input=='Semi Permanen') $nilai_final=50;
                else $nilai_final=25; break;
            default: $nilai_final = $nilai_input; break;
        }
        $nilai_safe = mysqli_real_escape_string($koneksi,$nilai_final);
        mysqli_query($koneksi,"INSERT INTO tbl_nilai_alternatif (id_alternatif,id_kriteria,nilai) VALUES ($id_alternatif,$id_k,'$nilai_safe')");
    }
    header("Location: alternatif.php"); exit;
}

// ===== Logic Import Excel =====
if(isset($_POST['import'])){
    $file = $_FILES['excel']['tmp_name'];
    if($file){
        $spreadsheet = IOFactory::load($file);
        $rows = $spreadsheet->getActiveSheet()->toArray();
        for($i=1; $i<count($rows); $i++){
            $nama = mysqli_real_escape_string($koneksi, $rows[$i][0]);
            if(empty($nama)) continue;
            mysqli_query($koneksi, "INSERT INTO tbl_alternatif (nama) VALUES ('$nama')");
            $id_new = mysqli_insert_id($koneksi);
            $col = 1; 
            foreach($kriterias as $id_k=>$k){
                $val_excel = $rows[$i][$col] ?? '';
                $final_val = $val_excel;
                if($k['kode']=='C1' || $k['kode']=='C2' || $k['kode']=='C3' || $k['kode']=='C5'){
                    $final_val = ($val_excel=='Iya')?100:50;
                } elseif($k['kode']=='C4'){
                    if($val_excel=='SD') $final_val=100;
                    elseif($val_excel=='SMP') $final_val=75;
                    elseif($val_excel=='SMA') $final_val=50;
                    else $final_val=25;
                } elseif($k['kode']=='C8'){
                    if($val_excel=='Non Permanen') $final_val=100;
                    elseif($val_excel=='Semi Permanen') $final_val=50;
                    else $final_val=25;
                }
                $val_safe = mysqli_real_escape_string($koneksi, $final_val);
                mysqli_query($koneksi, "INSERT INTO tbl_nilai_alternatif (id_alternatif,id_kriteria,nilai) VALUES ($id_new,$id_k,'$val_safe')");
                $col++;
            }
        }
        header("Location: alternatif.php"); exit;
    }
}

// ===== Logic Edit & Hapus =====
if(isset($_GET['edit'])){
    $id_e = (int)$_GET['edit'];
    $qe = mysqli_query($koneksi,"SELECT * FROM tbl_alternatif WHERE id_alternatif=$id_e");
    $data_edit = mysqli_fetch_assoc($qe);
    $qne = mysqli_query($koneksi,"SELECT id_kriteria, nilai FROM tbl_nilai_alternatif WHERE id_alternatif=$id_e");
    while($ne = mysqli_fetch_assoc($qne)){ $data_edit['nilai'][$ne['id_kriteria']] = $ne['nilai']; }
}
if(isset($_POST['hapus_alternatif_id'])){
    $id_alt = (int)$_POST['hapus_alternatif_id'];
    mysqli_query($koneksi,"DELETE FROM tbl_alternatif WHERE id_alternatif=$id_alt");
    header("Location: alternatif.php"); exit;
}
if(isset($_POST['hapus_semua'])){
    mysqli_query($koneksi,"DELETE FROM tbl_nilai_alternatif");
    mysqli_query($koneksi,"DELETE FROM tbl_alternatif");
    mysqli_query($koneksi,"ALTER TABLE tbl_alternatif AUTO_INCREMENT = 1");
    header("Location: alternatif.php"); exit;
}

$alternatifs = [];
$qalt = mysqli_query($koneksi,"SELECT * FROM tbl_alternatif ORDER BY id_alternatif ASC");
while($alt = mysqli_fetch_assoc($qalt)){
    $nilai_alt = [];
    $qnilai = mysqli_query($koneksi,"SELECT id_kriteria, nilai FROM tbl_nilai_alternatif WHERE id_alternatif={$alt['id_alternatif']}");
    while($n = mysqli_fetch_assoc($qnilai)){ $nilai_alt[$n['id_kriteria']] = $n['nilai']; }
    $alt['nilai'] = $nilai_alt;
    $alternatifs[] = $alt;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Alternatif Dinamis - SPK SMART</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{background:#eef3f7;font-family:'Segoe UI',sans-serif;}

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
.card{border:none;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.1);}
.table th{text-align:center;}
.table-primary th{background-color:#0d6efd;color:#fff;}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top">
<div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php" style="font-size: 1.4rem; font-family: 'Poppins', sans-serif;">
        <img src="logo-agam.png" alt="Logo" width="70" height="auto" class="d-inline-block align-text-top me-3">
        KECAMATAN BASO
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarMenu">
      <div class="d-flex ms-auto gap-2">
        <a class="btn btn-light btn-sm" href="dashboard.php">Dashboard</a>
        <a class="btn btn-light btn-sm" href="kriteria.php">Kriteria</a>
        <a class="btn btn-light btn-sm active" href="alternatif.php">Alternatif</a>
        <a href="perhitungan.php" class="btn btn-light btn-sm">Perhitungan</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
      </div>
    </div>
</div>
</nav>

<div class="container mt-4">
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-3 mb-3">
            <h5><?= isset($data_edit) ? 'Edit' : 'Tambah' ?> Alternatif</h5>
            <form method="post">
                <input type="hidden" name="id_edit" value="<?= $data_edit['id_alternatif'] ?? '' ?>">
                <div class="mb-2"><label class="form-label">Nama Alternatif</label>
                <input type="text" name="nama" class="form-control" value="<?= $data_edit['nama'] ?? '' ?>" required></div>
                
                <?php foreach($kriterias as $id_k=>$k): 
                    $val = $data_edit['nilai'][$id_k] ?? '';
                    echo '<div class="mb-2"><label class="form-label">'.$k['nama'].' ('.$k['kode'].')</label>';
                    echo '<select class="form-control" name="nilai_'.$id_k.'">';
                    switch($k['kode']){
                        case 'C1': case 'C2': case 'C3': case 'C5':
                            echo '<option '.($val==100?'selected':'').'>Iya</option><option '.($val==50?'selected':'').'>Tidak</option>'; break;
                        case 'C4':
                            echo '<option '.($val==100?'selected':'').'>SD</option><option '.($val==75?'selected':'').'>SMP</option><option '.($val==50?'selected':'').'>SMA</option><option '.($val==25?'selected':'').'>Tidak</option>'; break;
                        case 'C6': // REVISI: Tambahkan pilihan 0
                            $opts = ["0", "500,000", "1,500,000", "2,000,000", "2,500,000", "3,000,000"];
                            foreach($opts as $o){ echo '<option value="'.$o.'" '.($val==$o?'selected':'').'>'.$o.'</option>'; } break;
                        case 'C7':
                            for($i=0; $i<=9; $i++){ echo '<option value="'.$i.'" '.($val==$i?'selected':'').'>'.$i.'</option>'; } break;
                        case 'C8':
                            echo '<option '.($val==100?'selected':'').'>Non Permanen</option><option '.($val==50?'selected':'').'>Semi Permanen</option><option '.($val==25?'selected':'').'>Permanen</option>'; break;
                    }
                    echo '</select></div>';
                endforeach; ?>
                
                <button type="submit" name="tambah_alternatif" class="btn btn-success w-100"><?= isset($data_edit) ? 'Update' : 'Simpan' ?></button>
                <?php if(isset($data_edit)): ?>
                    <a href="alternatif.php" class="btn btn-secondary w-100 mt-2">Batal Edit</a>
                <?php endif; ?>
            </form>
            <form method="post" enctype="multipart/form-data" class="mt-3 border-top pt-3">
                <label class="form-label fw-bold">Import Excel</label>
                <input type="file" name="excel" accept=".xls,.xlsx" class="form-control mb-2" required>
                <button type="submit" name="import" class="btn btn-primary w-100">Import Excel Sekarang</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="m-0">Daftar Alternatif</h5>
                <form method="post" onsubmit="return confirm('Hapus semua data?')">
                    <button type="submit" name="hapus_semua" class="btn btn-danger btn-sm">Hapus Semua</button>
                </form>
            </div>
            <div class="table-responsive" style="max-height:600px; overflow-y:auto;">
                <table class="table table-bordered table-hover table-sm text-center">
                    <tr class="table-primary"><th>No</th><th>Kode</th><th>Nama</th><?php foreach($kriterias as $k) echo "<th>".$k['kode']."</th>"; ?><th>Aksi</th></tr>
                    <?php if(empty($alternatifs)): ?>
                        <tr><td colspan="<?= count($kriterias)+4 ?>">Belum ada data</td></tr>
                    <?php else: $no=1; foreach($alternatifs as $alt): ?>
                        <tr>
                            <td><?= $no ?></td><td><?= 'A'.str_pad($no,3,'0',STR_PAD_LEFT) ?></td><td><?= $alt['nama'] ?></td>
                            <?php foreach($kriterias as $id_k=>$k) echo "<td>".($alt['nilai'][$id_k] ?? '-')."</td>"; ?>
                            <td style="white-space:nowrap;">
                                <a href="?edit=<?= $alt['id_alternatif'] ?>" class="btn btn-xs btn-warning" style="padding:2px 8px;">Edit</a>
                                <form method="post" style="display:inline;" onsubmit="return confirm('Hapus?')">
                                    <input type="hidden" name="hapus_alternatif_id" value="<?= $alt['id_alternatif'] ?>">
                                    <button class="btn btn-xs btn-danger" style="padding:2px 8px;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php $no++; endforeach; endif; ?>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>