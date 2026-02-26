<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db.php';

// Query statistik
$total_warga = $conn->query("SELECT COUNT(*) AS total FROM warga")->fetch_assoc()['total'];
$laki_laki = $conn->query("SELECT COUNT(*) AS count FROM warga WHERE jenis_kelamin='Laki-laki'")->fetch_assoc()['count'];
$perempuan = $conn->query("SELECT COUNT(*) AS count FROM warga WHERE jenis_kelamin='Perempuan'")->fetch_assoc()['count'];
$menikah = $conn->query("SELECT COUNT(*) AS count FROM warga WHERE status_perkawinan='Menikah'")->fetch_assoc()['count'];
$belum_menikah = $conn->query("SELECT COUNT(*) AS count FROM warga WHERE status_perkawinan='Belum Menikah'")->fetch_assoc()['count'];

// Query untuk grafik
$grafik_data = $conn->query("SELECT YEAR(tanggal_lahir) AS tahun, COUNT(*) AS jumlah FROM warga GROUP BY YEAR(tanggal_lahir) ORDER BY tahun");
$tahun_labels = [];
$jumlah_data = [];
while ($row = $grafik_data->fetch_assoc()) {
    $tahun_labels[] = $row['tahun'];
    $jumlah_data[] = $row['jumlah'];
}
$tahun_labels_json = json_encode($tahun_labels);
$jumlah_data_json = json_encode($jumlah_data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Warga Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-color: #667eea;
            --secondary-color: #764ba2;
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
        }
        
        .navbar-brand {
            font-weight: bold;
            color: white !important;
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
            padding-top: 60px;
            z-index: 1040;
            transition: transform 0.3s ease-in-out;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            padding: 15px 20px;
            display: block;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover, .sidebar a.active {
            background: #495057;
            color: white;
            border-left-color: var(--primary-color);
        }

        /* Main Content */
        .main-content {
            margin-top: 60px;
            padding: 20px;
            transition: margin-left 0.3s ease-in-out;
            min-height: 100vh;
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            height: 100%;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .card h5 {
            color: #495057;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .card p {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--primary-color);
            margin: 0;
        }

        /* Welcome Message */
        .welcome-message {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .welcome-message h4 {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .welcome-message p {
            margin: 0;
            opacity: 0.9;
        }

        /* Chart Container */
        .chart-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 20px;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .chart-container h5 {
            color: #495057;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Buttons */
        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
            color: white;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            background: linear-gradient(135deg, var(--secondary-color) 0%, var(--primary-color) 100%);
            color: white;
        }

        .btn-outline-custom {
            background: transparent;
            border: 2px solid #6c757d;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            color: #6c757d;
            transition: all 0.3s;
        }

        .btn-outline-custom:hover {
            background: #6c757d;
            color: white;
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
            }

            .mobile-toggle-btn {
                display: flex;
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
            }

            .mobile-toggle-btn:hover {
                transform: scale(1.1);
            }

            /* Overlay background when sidebar is open on mobile */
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
            .overlay.show {
                display: block;
            }

            .card p {
                font-size: 1.5rem;
            }
            
            .card-icon {
                font-size: 2rem;
            }
        }

        /* Extra small devices */
        @media (max-width: 575.98px) {
            .welcome-message {
                padding: 15px;
            }
            
            .welcome-message h4 {
                font-size: 1.1rem;
            }
            
            .welcome-message p {
                font-size: 0.85rem;
            }
            
            .card p {
                font-size: 1.3rem;
            }
            
            .chart-container {
                padding: 10px;
            }
            
            .action-buttons .btn {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-home"></i> Sistem Warga Desa
            </a>
        </div>
    </nav>

    <!-- Overlay Background (For Mobile) -->
    <div class="overlay" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="dashboard.php" class="active">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </a>
        <a href="manage_warga.php">
            <i class="fas fa-users me-2"></i> Kelola Data Warga
        </a>
        <a href="add_warga.php" class="">
            <i class="fas fa-user-plus"></i> Tambah Warga
        </a>
        <a href="logout.php">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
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
                <i class="fas fa-user-shield me-2"></i> 
                Halo, <?php echo htmlspecialchars($_SESSION['admin']); ?>!
            </h4>
            <p>Kelola data warga desa dengan mudah dan efisien.</p>
        </div>

        <!-- Statistics Cards -->
        <div class="row g-3">
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <i class="fas fa-users card-icon text-primary"></i>
                        <h5>Total Warga</h5>
                        <p><?php echo $total_warga; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <i class="fas fa-male card-icon text-info"></i>
                        <h5>Laki-laki</h5>
                        <p><?php echo $laki_laki; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <i class="fas fa-female card-icon text-danger"></i>
                        <h5>Perempuan</h5>
                        <p><?php echo $perempuan; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <i class="fas fa-heart card-icon text-success"></i>
                        <h5>Menikah</h5>
                        <p><?php echo $menikah; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body">
                        <i class="fas fa-user card-icon text-warning"></i>
                        <h5>Belum Menikah</h5>
                        <p><?php echo $belum_menikah; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="chart-container">
            <h5>
                <i class="fas fa-chart-bar me-2"></i>
                Jumlah Warga Berdasarkan Tahun Kelahiran
            </h5>
            <div style="position: relative; height: 300px; width: 100%;">
                <canvas id="wargaChart"></canvas>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="row action-buttons justify-content-center">
            <div class="col-auto">
                <a href="manage_warga.php" class="btn btn-primary-custom text-white">
                    <i class="fas fa-cogs me-2"></i>
                    Kelola Data Warga
                </a>
            </div>
            <div class="col-auto">
                <a href="../index.php" class="btn btn-outline-custom">
                    <i class="fas fa-home me-2"></i>
                    Ke Halaman Utama
                </a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Sidebar Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.querySelector('.overlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.querySelector('.mobile-toggle-btn');
            const overlay = document.querySelector('.overlay');
            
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

    <!-- Chart.js Configuration -->
    <script>
        const ctx = document.getElementById('wargaChart').getContext('2d');
        
        // Data dari PHP
        const tahunLabels = <?php echo $tahun_labels_json; ?>;
        const jumlahData = <?php echo $jumlah_data_json; ?>;

        // Gradient untuk chart
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(102, 126, 234, 0.8)');
        gradient.addColorStop(1, 'rgba(118, 75, 162, 0.1)');

        const wargaChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: tahunLabels,
                datasets: [{
                    label: 'Jumlah Warga',
                    data: jumlahData,
                    backgroundColor: gradient,
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 2,
                    borderRadius: 5,
                    borderSkipped: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        titleFont: {
                            size: 14
                        },
                        bodyFont: {
                            size: 13
                        },
                        padding: 10,
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            font: {
                                size: 11
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 11
                            }
                        }
                    }
                },
                animation: {
                    duration: 1500,
                    easing: 'easeOutQuart'
                }
            }
        });
    </script>
</body>
</html>