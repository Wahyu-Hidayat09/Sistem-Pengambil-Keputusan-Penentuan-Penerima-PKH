<?php
session_start();
include "db.php";
require 'vendor/autoload.php'; // PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\IOFactory;

if(!isset($_SESSION['username'])){
    header("Location:index.php"); exit;
}

// Ambil semua kriteria
$kriterias = [];
$qk = mysqli_query($koneksi,"SELECT * FROM tbl_kriteria ORDER BY id_kriteria ASC");
while($r = mysqli_fetch_assoc($qk)){
    $kriterias[$r['id_kriteria']] = $r;
}

// ===== Tambah Alternatif =====
if(isset($_POST['tambah_alternatif'])){
    $nama = mysqli_real_escape_string($koneksi,$_POST['nama']);
    mysqli_query($koneksi,"INSERT INTO tbl_alternatif (nama) VALUES ('$nama')");
    $id_alternatif = mysqli_insert_id($koneksi);

    foreach($kriterias as $id_k => $k){
        $nilai = isset($_POST['nilai_'.$id_k]) ? $_POST['nilai_'.$id_k] : '';
        mysqli_query($koneksi,"INSERT INTO tbl_nilai_alternatif (id_alternatif,id_kriteria,nilai)
            VALUES ($id_alternatif,$id_k,'$nilai')");
    }

    header("Location:alternatif.php");
    exit;
}

// ===== Hapus satu alternatif =====
if(isset($_POST['hapus_alternatif_id'])){
    $id_alt = (int)$_POST['hapus_alternatif_id'];
    mysqli_query($koneksi,"DELETE FROM tbl_nilai_alternatif WHERE id_alternatif=$id_alt");
    mysqli_query($koneksi,"DELETE FROM tbl_alternatif WHERE id_alternatif=$id_alt");
    header("Location:alternatif.php");
    exit;
}

// ===== Hapus semua alternatif =====
if(isset($_POST['hapus_semua'])){
    mysqli_query($koneksi,"DELETE FROM tbl_nilai_alternatif");
    mysqli_query($koneksi,"DELETE FROM tbl_alternatif");
    mysqli_query($koneksi,"ALTER TABLE tbl_alternatif AUTO_INCREMENT=1");
    mysqli_query($koneksi,"ALTER TABLE tbl_nilai_alternatif AUTO_INCREMENT=1");
    header("Location:alternatif.php");
    exit;
}

// ===== Import Excel Dinamis =====
if(isset($_POST['import'])){
    $file = $_FILES['excel']['tmp_name'];
    if($file){
        // Bersihkan tabel
        mysqli_query($koneksi,"DELETE FROM tbl_nilai_alternatif");
        mysqli_query($koneksi,"DELETE FROM tbl_alternatif");
        mysqli_query($koneksi,"ALTER TABLE tbl_alternatif AUTO_INCREMENT=1");
        mysqli_query($koneksi,"ALTER TABLE tbl_nilai_alternatif AUTO_INCREMENT=1");

        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        // Map header ke id_kriteria
        $headers = $rows[0];
        $kode_kriteria_map = [];
        foreach($headers as $i=>$h){
            $h = trim($h);
            if(strtoupper($h) != 'NAMA'){
                foreach($kriterias as $id_k => $k){
                    if(strtoupper($k['kode'])==strtoupper($h)){
                        $kode_kriteria_map[$i] = $id_k;
                        break;
                    }
                }
            }
        }

        // Insert data alternatif + nilai
        for($i=1;$i<count($rows);$i++){
            $row = $rows[$i];
            $nama = mysqli_real_escape_string($koneksi,$row[0]);
            if(empty($nama)) continue;

            mysqli_query($koneksi,"INSERT INTO tbl_alternatif (nama) VALUES ('$nama')");
            $id_alternatif = mysqli_insert_id($koneksi);

            foreach($kode_kriteria_map as $col=>$id_k){
                $nilai = isset($row[$col]) ? $row[$col] : '';
                mysqli_query($koneksi,"INSERT INTO tbl_nilai_alternatif (id_alternatif,id_kriteria,nilai)
                    VALUES ($id_alternatif,$id_k,'$nilai')");
            }
        }
    }

    header("Location:alternatif.php");
    exit;
}
