<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM tbl_daftar WHERE username='$username' AND password='$password'");
    if (mysqli_num_rows($query) > 0) {
        $_SESSION['username'] = $username;
        header("location:dashboard.php");
        exit;
    } else {
        echo "<script>alert('Login gagal! Username atau Password salah.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SPK SMART - Kecamatan Baso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            /* Background tetap utuh dan tidak terpotong */
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), 
                        url('WhatsApp Image 2026-02-01 at 13.52.14.jpeg');
            background-size: 100% 100%; 
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        @media (max-width: 768px) {
            body { background-size: cover; }
            .card-login { width: 95%; padding: 2rem 1rem; }
            .header-login { flex-direction: column; text-align: center; }
            .logo-pemerintah { margin-right: 0 !important; margin-bottom: 15px; width: 100px !important; }
        }

        .card-login {
            width: 35rem; /* Diperlebar sedikit lagi agar lebih lega */
            padding: 3rem;
            border-radius: 20px;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(12px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.6);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* HEADER SEJAJAR (LOGO & TEKS) */
        .header-login {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 3rem;
        }

        .logo-pemerintah {
            width: 130px; /* Ukuran diperbesar agar sesuai dengan teks */
            height: auto;
            margin-right: 25px;
            filter: drop-shadow(0 0 10px rgba(0,0,0,0.5));
        }

        .header-text {
            border-left: 2px solid rgba(255, 255, 255, 0.3); /* Garis pembatas vertikal */
            padding-left: 25px;
            text-align: left;
        }

        .header-text h4 {
            font-weight: 800;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 1.6rem; /* Ukuran font judul diperbesar */
            line-height: 1.2;
        }

        .header-text p {
            font-size: 1rem;
            margin: 8px 0 0 0;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.4;
        }

        /* INPUT & BUTTON */
        .input-group-text {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: #fff;
            width: 50px;
            justify-content: center;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 12px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.2);
            box-shadow: none;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .btn-login {
            background: linear-gradient(90deg, #0d6efd, #dc3545);
            border: none;
            font-weight: 700;
            padding: 14px;
            border-radius: 12px;
            transition: 0.3s;
            margin-top: 10px;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
        }

        .footer-brand {
            position: fixed;
            bottom: 25px;
            color: #fff;
            font-weight: 800;
            letter-spacing: 2px;
            text-shadow: 2px 2px 8px rgba(0,0,0,1);
            text-align: center;
            width: 100%;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="card card-login">
    <div class="header-login">
        <img src="logo-agam.png" alt="Logo Agam" class="logo-pemerintah">
        <div class="header-text">
            <h4>Sistem SMART</h4>
            <p>Penentuan Penerima Bantuan PKH <br> <strong>Kecamatan Baso</strong></p>
        </div>
    </div>

    <form method="post">
        <div class="mb-3 input-group">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
            <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
        <div class="mb-4 input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <button type="submit" name="login" class="btn btn-login w-100">Masuk Ke Sistem</button>
    </form>
</div>

<div class="footer-brand">PKH KECAMATAN BASO</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>