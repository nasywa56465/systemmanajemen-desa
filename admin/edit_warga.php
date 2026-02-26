<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db.php';
include '../includes/function.php';

$id = intval($_GET['id']);
$result = $conn->prepare("SELECT * FROM warga WHERE id = ?");
$result->bind_param("i", $id);
$result->execute();
$warga = $result->get_result()->fetch_assoc();
$result->close();

if (!$warga) {
    header('Location: manage_warga.php');
    exit;
}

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

    if (!validateNIK($nik)) {
        $error = "NIK harus 16 digit angka.";
    } elseif (!validateDate($tanggal_lahir)) {
        $error = "Format tanggal lahir salah.";
    } else {
        $stmt = $conn->prepare("UPDATE warga SET nik=?, nama=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?, alamat=?, status_perkawinan=?, pekerjaan=?, agama=? WHERE id=?");
        $stmt->bind_param("sssssssssi", $nik, $nama, $tempat_lahir, $tanggal_lahir, $jenis_kelamin, $alamat, $status_perkawinan, $pekerjaan, $agama, $id);
        if ($stmt->execute()) {
            header('Location: manage_warga.php');
            exit;
        } else {
            $error = "Gagal mengupdate data.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Warga - Sistem Warga Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-width: 250px;
            --primary: #667eea;
            --secondary: #764ba2;
        }
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: bold;
            color: white !important;
        }
        .sidebar {
            background: #343a40;
            color: white;
            min-height: 100vh;
            position: fixed;
            width: var(--sidebar-width);
            top: 0;
            left: 0;
            padding-top: 70px;
            z-index: 1001;
            transition: transform 0.3s ease-in-out;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            transition: all 0.3s;
        }
        .sidebar a:hover {
            background: #495057;
            color: white;
        }
        .sidebar a.active {
            background: #667eea;
            color: white;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: margin-left 0.3s;
        }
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
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #ddd;
            padding: 15px;
            font-size: 16px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 15px 30px;
            font-size: 16px;
            width: 100%;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 10px;
            padding: 15px 30px;
            font-size: 16px;
            width: 100%;
            transition: transform 0.2s;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            background: #5a6268;
        }
        .alert {
            border-radius: 10px;
        }
        .welcome-message {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .row .col-md-6 {
            margin-bottom: 20px;
        }

        /* Responsive Styles */
        .mobile-toggle {
            display: none;
        }
        .overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: 5px 0 15px rgba(0, 0, 0, 0.4);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
            }
            .mobile-toggle {
                display: flex;
                position: fixed;
                bottom: 20px;
                right: 20px;
                width: 55px;
                height: 55px;
                border-radius: 50%;
                border: none;
                background: var(--primary);
                color: white;
                font-size: 1.2rem;
                z-index: 1000;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
                align-items: center;
                justify-content: center;
                cursor: pointer;
            }
            .mobile-toggle:hover {
                opacity: 0.9;
            }
            .overlay.show {
                display: block;
            }
            .form-container {
                padding: 20px;
                margin: 10px;
            }
            .welcome-message {
                padding: 15px;
            }
            .welcome-message h4 {
                font-size: 1.25rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#"><i class="fas fa-home"></i> Sistem Warga Desa</a>
          
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Overlay -->
    <div class="overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="manage_warga.php"><i class="fas fa-users"></i> Kelola Data Warga</a>
        <a href="add_warga.php"><i class="fas fa-user-plus"></i> Tambah Warga</a>
        
        <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <!-- Mobile Toggle Button -->
    <button class="mobile-toggle" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Main Content -->
    <div class="main-content">
        <div class="welcome-message">
            <h4><i class="fas fa-edit"></i> Edit Data Warga</h4>
            <p>Perbarui informasi warga dengan lengkap dan akurat.</p>
        </div>

        <div class="form-container">
            <h2>Edit Data Warga</h2>
            <?php if (isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            <form method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nik" class="form-label"><i class="fas fa-id-card"></i> NIK</label>
                            <input type="text" id="nik" name="nik" class="form-control" placeholder="Masukkan NIK 16 digit" required maxlength="16" pattern="\d{16}" title="NIK harus 16 digit angka" value="<?php echo htmlspecialchars($warga['nik']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nama" class="form-label"><i class="fas fa-user"></i> Nama Lengkap</label>
                            <input type="text" id="nama" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required value="<?php echo htmlspecialchars($warga['nama']); ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tempat_lahir" class="form-label"><i class="fas fa-map-marker-alt"></i> Tempat Lahir</label>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control" placeholder="Masukkan tempat lahir" required value="<?php echo htmlspecialchars($warga['tempat_lahir']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label"><i class="fas fa-calendar-alt"></i> Tanggal Lahir</label>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" required value="<?php echo htmlspecialchars($warga['tanggal_lahir']); ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label"><i class="fas fa-venus-mars"></i> Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                                <option value="">Pilih jenis kelamin</option>
                                <option value="Laki-laki" <?php if ($warga['jenis_kelamin'] == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                                <option value="Perempuan" <?php if ($warga['jenis_kelamin'] == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status_perkawinan" class="form-label"><i class="fas fa-heart"></i> Status Perkawinan</label>
                            <select id="status_perkawinan" name="status_perkawinan" class="form-control" required>
                                <option value="">Pilih status</option>
                                <option value="Menikah" <?php if ($warga['status_perkawinan'] == 'Menikah') echo 'selected'; ?>>Menikah</option>
                                <option value="Belum Menikah" <?php if ($warga['status_perkawinan'] == 'Belum Menikah') echo 'selected'; ?>>Belum Menikah</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label"><i class="fas fa-home"></i> Alamat</label>
                    <textarea id="alamat" name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required><?php echo htmlspecialchars($warga['alamat']); ?></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="pekerjaan" class="form-label"><i class="fas fa-briefcase"></i> Pekerjaan</label>
                            <input type="text" id="pekerjaan" name="pekerjaan" class="form-control" placeholder="Masukkan pekerjaan" required value="<?php echo htmlspecialchars($warga['pekerjaan']); ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="agama" class="form-label"><i class="fas fa-pray"></i> Agama</label>
                            <select id="agama" name="agama" class="form-control" required>
                                <option value="">Pilih agama</option>
                                <option value="Islam" <?php if ($warga['agama'] == 'Islam') echo 'selected'; ?>>Islam</option>
                                <option value="Kristen Protestan" <?php if ($warga['agama'] == 'Kristen Protestan') echo 'selected'; ?>>Kristen Protestan</option>
                                <option value="Katolik" <?php if ($warga['agama'] == 'Katolik') echo 'selected'; ?>>Katolik</option>
                                <option value="Hindu" <?php if ($warga['agama'] == 'Hindu') echo 'selected'; ?>>Hindu</option>
                                <option value="Buddha" <?php if ($warga['agama'] == 'Buddha') echo 'selected'; ?>>Buddha</option>
                                <option value="Konghucu" <?php if ($warga['agama'] == 'Konghucu') echo 'selected'; ?>>Konghucu</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                    </div>
                    <div class="col-md-6">
                        <a href="manage_warga.php" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.querySelector('.overlay').classList.toggle('show');
    }
    </script>
</body>
</html>
</html>