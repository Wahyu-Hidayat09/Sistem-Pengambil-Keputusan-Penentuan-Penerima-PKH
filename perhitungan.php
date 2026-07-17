<?php
session_start();
include "db.php";

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}

// ===== Ambil kriteria =====
$kriteria=[];
$qk=mysqli_query($koneksi,"SELECT * FROM tbl_kriteria ORDER BY id_kriteria ASC");
while($r=mysqli_fetch_assoc($qk)){
    $kriteria[$r['id_kriteria']]=[
        'nama'=>$r['nama'],
        'kode'=>$r['kode'],
        'jenis'=>$r['jenis'], 
        'bobot'=>$r['bobot']
    ];
}

// ===== Normalisasi bobot =====
$totalBobot=array_sum(array_column($kriteria,'bobot'));
foreach($kriteria as $id=>$k){
    $kriteria[$id]['wj'] = ($totalBobot==0)?0:$k['bobot']/$totalBobot;
}

// ===== Ambil alternatif =====
$alternatif=[];
$qa=mysqli_query($koneksi,"SELECT * FROM tbl_alternatif ORDER BY id_alternatif ASC");
while($alt=mysqli_fetch_assoc($qa)){
    $nilai=[];
    $qnilai=mysqli_query($koneksi,"SELECT n.id_kriteria,n.nilai,k.nama,k.kode
                                   FROM tbl_nilai_alternatif n
                                   JOIN tbl_kriteria k ON n.id_kriteria=k.id_kriteria
                                   WHERE n.id_alternatif={$alt['id_alternatif']}");
    while($n=mysqli_fetch_assoc($qnilai)){
        $nilai[$n['id_kriteria']]=$n['nilai'];
    }
    $alt['nilai']=$nilai;
    $alternatif[]=$alt;
}

// ===== Hitung Cmax & Cmin =====
$cmax=[]; $cmin=[];
foreach($kriteria as $id=>$k){
    if($k['kode'] == 'C6') {
        $cmax[$id] = 3000000;
        $cmin[$id] = 0;
    } else {
        $vals=array_map(function($a) use ($id){ 
            $v=$a['nilai'][$id]??0; 
            return is_numeric($v)?$v:floatval(str_replace(',','',$v));
        }, $alternatif);
        $cmax[$id]=!empty($vals)?max($vals):1;
        $cmin[$id]=!empty($vals)?min($vals):0;
    }
}

// ===== Hitung Utility & Vi =====
$utility=[]; $Vi=[];
foreach($alternatif as $i=>$a){
    $Vi[$i]=0;
    foreach($kriteria as $id=>$k){
        $x=$a['nilai'][$id]??0;
        $x=is_numeric($x)?$x:floatval(str_replace(',','',$x));
        $max=$cmax[$id]; $min=$cmin[$id];

        if($k['kode'] == 'C6') $jenis='cost'; 
        elseif($k['kode'] == 'C8') $jenis='benefit'; 
        else $jenis=strtolower($k['jenis']);

        $u=($max==$min)?0:(($jenis=='benefit')?($x-$min)/($max-$min):($max-$x)/($max-$min));
        $u=round(max(0, min(1, $u)),4);
        $utility[$i][$id]=$u;
        $Vi[$i]+=$u*$k['wj'];
    }
    $Vi[$i]=round($Vi[$i],4);
}

$ranking=$Vi;
arsort($ranking);

// Tanggal Indonesia
$bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tgl_indo = "Baso, " . date('d') . ' ' . $bulan[(int)date('m')] . ' ' . date('Y');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kecamatan Baso</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body{background:#eef3f7;font-family:'Poppins', sans-serif;}

.navbar{background:linear-gradient(90deg, #5a67d8, #6b46c1); padding:0.8rem 1rem;}
.navbar-brand img {width:75px; height:auto; filter:drop-shadow(0px 0px 3px rgba(255,255,255,0.8));}
.navbar .btn-light {background:rgba(255,255,255,0.9); font-weight:600;}
.navbar .btn-light:hover, .navbar .btn-light.active {background:#fff; color:#5a67d8;}
.card{border:none; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); margin-bottom: 20px;}
.table th{text-align:center; vertical-align: middle;}

/* Kop Surat Formal */
.kop-surat-container {
    display: none;
    width: 100%;
    border-bottom: 5px double #000;
    margin-bottom: 25px;
    padding-bottom: 10px;
}

@media print {
    @page { margin: 1cm; size: A4; }
    .navbar, .btn, .no-print { display: none !important; }
    body { background: white; padding: 0; }
    .container { width: 100%; max-width: 100%; margin: 0 !important; }
    .card { box-shadow: none; border: 1px solid #ccc; }
    
    .kop-surat-container { 
        display: table !important; 
    }
    
    .tanda-tangan-container { 
        display: block !important; 
        margin-top: 50px; 
        font-family: 'Times New Roman', Times, serif;
    }
    .ttd-wrapper { 
        margin-left: auto; 
        width: 350px; 
        text-align: center; 
    }
    .space-ttd { height: 80px; }
}
.tanda-tangan-container { display: none; }
</style>
</head>
<body>

<div class="kop-surat-container">
    <table style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="width: 200px; text-align: center; padding: 10px;">
                <img src="logo-agam.png" alt="Logo Agam" style="width: 180px; height: auto; display: block; margin: 0 auto;">
            </td>
            <td style="text-align: center; vertical-align: middle; padding-right: 140px; font-family: 'Times New Roman', Times, serif; color: #000;">
                <h3 style="margin: 0; font-size: 16pt; line-height: 1.1; font-weight: bold; text-transform: uppercase;">PEMERINTAH KABUPATEN AGAM</h3>
                <h2 style="margin: 5px 0; font-size: 22pt; font-weight: bold; line-height: 1.1; text-transform: uppercase;">KECAMATAN BASO</h2>
                <p style="margin: 0; font-size: 11pt; line-height: 1.4; font-weight: normal;">Jl. Raya Bukittinggi Payakumbuh KM.13, Jorong Baso, Nagari Tabek Panjang,</p>
                <p style="margin: 0; font-size: 11pt; line-height: 1.4; font-weight: normal;">Kec. Baso, Kab. Agam, Sumatera Barat.</p>
            </td>
        </tr>
    </table>
</div>

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top no-print">
<div class="container-fluid">
    <a class="navbar-brand fw-bold d-flex align-items-center" href="dashboard.php">
        <img src="logo-agam.png" alt="Logo Agam" class="me-3"> KECAMATAN BASO
    </a>
    <div class="d-flex ms-auto gap-2">
        <a class="btn btn-light btn-sm" href="dashboard.php">Dashboard</a>
        <a class="btn btn-light btn-sm" href="kriteria.php">Kriteria</a>
        <a class="btn btn-light btn-sm" href="alternatif.php">Alternatif</a>
        <a href="perhitungan.php" class="btn btn-light btn-sm active">Perhitungan</a>
        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</div>
</nav>

<div class="container mt-4">
    <div class="card p-3 no-print">
    <h5>Normalisasi Bobot Kriteria</h5>
    <table class="table table-bordered table-hover text-center">
    <tr class="table-light"><th>Kode</th><th>Nama Kriteria</th><th>Bobot</th><th>wj</th></tr>
    <?php foreach($kriteria as $k): ?>
    <tr><td><?= $k['kode'] ?></td><td><?= $k['nama'] ?></td><td><?= $k['bobot'] ?></td><td><?= round($k['wj'],4) ?></td></tr>
    <?php endforeach; ?>
    </table>
    </div>

    <div class="card p-3 no-print">
    <h5>Nilai Alternatif</h5>
    <table class="table table-bordered table-hover text-center">
    <tr class="table-light"><th>Kode</th><th>Nama</th><?php foreach($kriteria as $k): ?><th><?= $k['kode'] ?></th><?php endforeach; ?></tr>
    <?php foreach($alternatif as $i=>$a): ?>
    <tr>
    <td><?= 'A'.str_pad($i+1,3,'0',STR_PAD_LEFT) ?></td><td><?= $a['nama'] ?></td>
    <?php foreach($kriteria as $id=>$k): ?><td><?= $a['nilai'][$id] ?></td><?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
    </table>
    </div>

    <div class="card p-3 no-print">
    <h5>Utility per Kriteria</h5>
    <table class="table table-bordered table-hover text-center">
    <tr class="table-light"><th>Kode</th><?php foreach($kriteria as $k): ?><th><?= $k['kode'] ?></th><?php endforeach; ?></tr>
    <?php foreach($alternatif as $i=>$a): ?>
    <tr>
    <td><?= 'A'.str_pad($i+1,3,'0',STR_PAD_LEFT) ?></td>
    <?php foreach($kriteria as $id=>$k): ?><td><?= $utility[$i][$id] ?></td><?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
    </table>
    </div>

    <div class="card p-3 no-print">
    <h5>Detail Perhitungan Nilai Akhir</h5>
    <table class="table table-bordered table-hover">
    <tr class="table-light text-center"><th>Kode</th><th>Nama</th><th>Proses Perkalian</th><th>Vi</th></tr>
    <?php foreach($alternatif as $i=>$a): ?>
    <tr>
    <td class="text-center"><?= 'A'.str_pad($i+1,3,'0',STR_PAD_LEFT) ?></td><td><?= $a['nama'] ?></td>
    <td style="font-size: 0.8rem;">
    <?php $vi_detail=[]; foreach($kriteria as $id=>$k){ $vi_detail[]= $utility[$i][$id].'x'.round($k['wj'],4); } echo implode(' + ', $vi_detail); ?>
    </td>
    <td class="text-center fw-bold"><?= $Vi[$i] ?></td>
    </tr>
    <?php endforeach; ?>
    </table>
    </div>

    <div class="card p-3 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="m-0 fw-bold">Hasil Seleksi Penerima Bantuan PKH</h5>
            <button onclick="window.print()" class="btn btn-success btn-sm no-print">
                <i class="fas fa-print"></i> Cetak Laporan
            </button>
        </div>
        <table class="table table-bordered table-hover text-center align-middle">
        <tr class="table-light"> <th>Rank</th><th>Kode</th><th>Nama</th><th>Nilai</th><th>Status</th></tr>
        <?php $rank=1; foreach($ranking as $i=>$v): ?>
        <tr>
            <td><?= $rank ?></td><td><?= 'A'.str_pad($i+1,3,'0',STR_PAD_LEFT) ?></td><td class="text-start"><?= $alternatif[$i]['nama'] ?></td><td><?= $v ?></td>
            <td><?= ($rank <= 30) ? '<span class="badge bg-success">LAYAK</span>' : '<span class="badge bg-danger">TIDAK LAYAK</span>'; ?></td>
        </tr>
        <?php $rank++; endforeach; ?>
        </table>

        <div class="tanda-tangan-container">
            <div class="ttd-wrapper">
                <p><?= $tgl_indo; ?></p>
                <p>Camat Baso,</p>
                <div class="space-ttd"></div>
                <p><strong>( IMRAM PANGADUAN S.Sos )</strong></p>
                <p> NIP: 19680620 198903 1 002 </p>
            </div>
        </div>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>