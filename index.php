<?php
session_start();  // Mulai session untuk cek login admin

// Cek jika user sudah login sebagai admin (asumsi session 'admin_logged_in' diset di halaman login admin)
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    // Redirect otomatis ke dashboard admin
    header('Location: admin/dashboard.php');
    exit;
}

// Jika tidak login, tampilkan landing page
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data Warga Desa Maju</title>
    <meta name="description" content="Sistem data warga desa dengan halaman admin dan public.">
    <meta name="keywords" content="desa maju, sistem data warga, admin, public">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Google Fonts (Poppins untuk tampilan modern) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); /* Gradient biru-hijau untuk tema desa */
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .landing-container {
            text-align: center;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 50px 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
            animation: fadeIn 1s ease-in-out;
        }
        .landing-container h1 {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .landing-container p {
            font-size: 1.1rem;
            color: #7f8c8d;
            margin-bottom: 40px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #27ae60 0%, #2ecc71 100%); /* Hijau untuk tema desa */
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            margin: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-custom:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            color: white;
        }
        .btn-admin {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); /* Merah untuk admin */
        }
        .icon-large {
            font-size: 4rem;
            color: #27ae60;
            margin-bottom: 20px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 768px) {
            .landing-container {
                padding: 30px 20px;
            }
            .landing-container h1 {
                font-size: 2rem;
            }
            .btn-custom {
                padding: 12px 25px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <div class="icon-large">
            <i class="bi bi-tree-fill"></i> <!-- Ikon pohon untuk tema desa -->
        </div>
        <h1>Selamat Datang di Sistem Data Warga Desa Maju</h1>
        <p>Sistem terintegrasi untuk mengelola data warga, statistik, dan informasi desa. Pilih akses sesuai kebutuhan Anda.</p>
        <div>
            <a href="admin/login.php" class="btn-custom btn-admin">
                <i class="bi bi-shield-lock-fill"></i> Masuk sebagai Admin
            </a>
            <a href="public/index.php" class="btn-custom">
                <i class="bi bi-house-door-fill"></i> Lihat Halaman Publik
            </a>
        </div>
        <p class="mt-4" style="font-size: 0.9rem; color: #95a5a6;">
            &copy; 2024 Desa Maju. Dibuat untuk kesejahteraan masyarakat.
        </p>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>