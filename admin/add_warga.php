<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db.php';
include '../includes/function.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nik = validateInput($_POST['nik']);
    $nama = validateInput($_POST['nama']);
    $tempat_lahir = validateInput($_POST['tempat_lahir']);
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat = validateInput($_POST['alamat']);
    $status_perkawinan = $_POST['status_perkawinan'];
    $pekerjaan = validateInput($_POST['pekerjaan']);
    $agama = validateInput($_POST['agama']);

    // Validasi
    if (!validateNIK($nik)) {
        $error = "NIK harus 16 digit angka.";
    } elseif (!validateDate($tanggal_lahir)) {
        $error = "Format tanggal lahir salah.";
    } else {
        $stmt = $conn->prepare("INSERT INTO warga (nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, status_perkawinan, pekerjaan, agama) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $alamat, $status_perkawinan, $pekerjaan, $agama);
        if ($stmt->execute()) {
            header('Location: manage_warga.php');
            exit;
        } else {
            $error = "Gagal menambah data.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Warga - Sistem Warga Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --navbar-height: 56px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1030;
            padding: 0.5rem 1rem;
        }
        
        .navbar-brand {
            font-weight: bold;
            color: white !important;
            font-size: 1.1rem;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: #343a40;
            color: white;
            padding-top: var(--navbar-height);
            z-index: 1040;
            transition: transform 0.3s ease-in-out;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: all 0.3s;
            border-left: 4px solid transparent;
            font-size: 0.95rem;
        }

        .sidebar a:hover, .sidebar a.active {
            background: #495057;
            color: white;
            border-left-color: var(--primary-color);
        }

        .sidebar a i {
            width: 25px;
            text-align: center;
            margin-right: 8px;
        }

        /* Main Content */
        .main-content {
            margin-top: var(--navbar-height);
            padding: 20px;
            transition: margin-left 0.3s ease-in-out;
            min-height: calc(100vh - var(--navbar-height));
        }

        /* Form Container */
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 40px;
            max-width: 800px;
            margin: auto;
        }

        .form-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-weight: bold;
            font-size: 1.5rem;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 12px 15px;
            font-size: 16px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .form-label i {
            margin-right: 5px;
            color: var(--primary-color);
        }

        .mb-3 {
            margin-bottom: 1.5rem !important;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 500;
            transition: transform 0.2s, box-shadow 0.2s;
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-size: 16px;
            font-weight: 500;
            transition: transform 0.2s, box-shadow 0.2s;
            color: white;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
            background: #5a6268;
            color: white;
        }

        .alert {
            border-radius: 10px;
            padding: 15px 20px;
        }

        /* Welcome Message */
        .welcome-message {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 20px 25px;
            border-radius: 15px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .welcome-message h4 {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 1.3rem;
        }

        .welcome-message p {
            margin: 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }

        /* Mobile Toggle Button */
        .mobile-toggle-btn {
            display: none;
            align-items: center;
            justify-content: center;
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            width: 55px;
            height: 55px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            cursor: pointer;
            font-size: 1.2rem;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .mobile-toggle-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        /* Overlay */
        .overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1035;
        }

        /* Responsive Styles */

        /* Desktop (Medium devices & up) */
        @media (min-width: 768px) {
            .main-content {
                margin-left: var(--sidebar-width);
            }
            .mobile-toggle-btn {
                display: none;
            }
            .overlay {
                display: none !important;
            }
        }

        /* Mobile (Small devices) */
        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
                box-shadow: 5px 0 15px rgba(0,0,0,0.5);
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .mobile-toggle-btn {
                display: flex;
            }

            .overlay.show {
                display: block;
            }

            .welcome-message {
                padding: 15px;
            }

            .welcome-message h4 {
                font-size: 1.1rem;
            }

            .welcome-message p {
                font-size: 0.85rem;
            }

            .form-container {
                padding: 20px;
                border-radius: 10px;
                margin: 0;
            }

            .form-container h2 {
                font-size: 1.25rem;
                margin-bottom: 20px;
            }

            .form-control {
                font-size: 16px;
                padding: 10px 12px;
            }

            .btn-primary, .btn-secondary {
                width: 100%;
                margin-bottom: 10px;
            }
        }

        /* Extra small devices */
        @media (max-width: 575.98px) {
            .navbar-brand {
                font-size: 1rem;
            }

            .welcome-message h4 {
                font-size: 1rem;
            }

            .form-container {
                padding: 15px;
            }

            .form-container h2 {
                font-size: 1.1rem;
            }

            .form-label {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-home me-2"></i> Sistem Warga Desa
            </a>
        </div>
    </nav>

    <!-- Overlay Background (For Mobile) -->
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="manage_warga.php">
            <i class="fas fa-users"></i> Kelola Data Warga
        </a>
        <a href="add_warga.php" class="active">
            <i class="fas fa-user-plus"></i> Tambah Warga
        </a>
        
        <a href="logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>

    <!-- Mobile Toggle Button (Floating) -->
    <button class="mobile-toggle-btn" onclick="toggleSidebar()" title="Menu">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Main Content -->
    <div class="main-content">
        <div class="welcome-message">
            <h4>
                <i class="fas fa-user-plus me-2"></i>
                Tambah Data Warga
            </h4>
            <p>Masukkan informasi warga baru dengan lengkap dan akurat.</p>
        </div>

        <div class="form-container">
            <h2>Tambah Data Warga</h2>
            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nik" class="form-label"><i class="fas fa-id-card"></i> NIK</label>
                            <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan NIK 16 digit" required maxlength="16" pattern="\d{16}" title="NIK harus 16 digit angka">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama" class="form-label"><i class="fas fa-user"></i> Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tempat_lahir" class="form-label"><i class="fas fa-map-marker-alt"></i> Tempat Lahir</label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control" placeholder="Masukkan tempat lahir" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label"><i class="fas fa-calendar-alt"></i> Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label"><i class="fas fa-venus-mars"></i> Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status_perkawinan" class="form-label"><i class="fas fa-heart"></i> Status Perkawinan</label>
                            <select id="status_perkawinan" name="status_perkawinan" class="form-control" required>
                                <option value="">Pilih status</option>
                                <option value="Menikah">Menikah</option>
                                <option value="Belum Menikah">Belum Menikah</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label"><i class="fas fa-home"></i> Alamat</label>
                    <textarea id="alamat" name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="pekerjaan" class="form-label"><i class="fas fa-briefcase"></i> Pekerjaan</label>
                            <input type="text" id="pekerjaan" name="pekerjaan" class="form-control" placeholder="Masukkan pekerjaan" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="agama" class="form-label"><i class="fas fa-pray"></i> Agama</label>
                            <select id="agama" name="agama" class="form-control" required>
                                <option value="">Pilih agama</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen Protestan">Kristen Protestan</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i>Simpan
                        </button>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="manage_warga.php" class="btn btn-secondary w-100">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Sidebar Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.querySelector('.mobile-toggle-btn');
            const overlay = document.getElementById('overlay');
            
            if (window.innerWidth < 768) {
                if (!sidebar.contains(event.target) && 
                    !toggleBtn.contains(event.target) && 
                    sidebar.classList.contains('show')) {
                    sidebar.classList.remove('show');
                    overlay.classList.remove('show');
                }
            }
        });
    </script>
</body>
</html>