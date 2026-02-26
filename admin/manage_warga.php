<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db.php';

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Query untuk melihat semua warga, dengan filter search jika ada
$query = "SELECT * FROM warga";
if (!empty($search)) {
    $query .= " WHERE nik LIKE ? OR nama LIKE ? OR tempat_lahir LIKE ? OR jenis_kelamin LIKE ? OR alamat LIKE ? OR status_perkawinan LIKE ? OR pekerjaan LIKE ? OR agama LIKE ?";
    $stmt = $conn->prepare($query);
    $search_param = "%$search%";
    $stmt->bind_param("ssssssss", $search_param, $search_param, $search_param, $search_param, $search_param, $search_param, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($query);
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM warga WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_warga.php' . (!empty($search) ? '?search=' . urlencode($search) : ''));
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kelola Data Warga</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">

<style>
:root {
    --sidebar-width: 250px;
    --primary: #667eea;
    --secondary: #764ba2;
}

body {
    background:#f8f9fa;
    font-family:'Segoe UI', sans-serif;
    overflow-x:hidden;
}

/* Navbar */
.navbar {
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    z-index:1030;
}
.navbar-brand { font-weight:bold; }

/* Sidebar */
.sidebar {
    position:fixed;
    top:0;
    left:0;
    bottom:0;
    width:var(--sidebar-width);
    background:#343a40;
    padding-top:70px;
    transition:transform .3s ease-in-out;
    z-index:1040;
}
.sidebar a {
    display:block;
    padding:15px 20px;
    color:#adb5bd;
    text-decoration:none;
    transition:.3s;
}
.sidebar a:hover,
.sidebar a.active {
    background:#495057;
    color:white;
    border-left:4px solid var(--primary);
}

/* Main */
.main-content {
    margin-top:70px;
    padding:20px;
    min-height:100vh;
    transition:margin-left .3s;
}

/* Desktop */
@media(min-width:768px){
    .main-content { margin-left:var(--sidebar-width); }
    .mobile-toggle { display:none; }
}

/* Mobile */
@media(max-width:767.98px){
    .sidebar { transform:translateX(-100%); }
    .sidebar.show { transform:translateX(0); box-shadow:5px 0 15px rgba(0,0,0,.4); }
    .main-content { margin-left:0; }
    .mobile-toggle {
        position:fixed;
        bottom:20px;
        right:20px;
        width:55px;
        height:55px;
        border-radius:50%;
        border:none;
        background:var(--primary);
        color:white;
        font-size:1.2rem;
        z-index:1050;
        box-shadow:0 4px 15px rgba(0,0,0,.3);
    }
    .overlay {
        display:none;
        position:fixed;
        inset:0;
        background:rgba(0,0,0,.5);
        z-index:1035;
    }
    .overlay.show { display:block; }
}

/* Cards & Table */
.search-box,
.table-container {
    background:white;
    border-radius:15px;
    box-shadow:0 4px 20px rgba(0,0,0,.08);
    padding:20px;
}

.table-container {
    overflow:auto;
    max-height:600px;
}

.table thead th {
     position: sticky;
    top: 0;
    background: var(--primary);
    color: white;
    white-space: nowrap;
    z-index: 2;
}

.table td { white-space:nowrap; }

.btn-custom {
    background:linear-gradient(135deg,var(--primary),var(--secondary));
    border:none;
    color:white;
    border-radius:10px;
}
.btn-custom:hover {
    opacity:.9;
}
</style>
</head>
<body>

<nav class="navbar navbar-dark fixed-top">
<div class="container-fluid">
    <a class="navbar-brand"><i class="fas fa-users"></i> Sistem Warga Desa</a>
</div>
</nav>

<div class="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">
    <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a>
    <a href="manage_warga.php" class="active"><i class="fas fa-users me-2"></i>Kelola Warga</a>
    <a href="add_warga.php" class="">
            <i class="fas fa-user-plus"></i> Tambah Warga
        </a>
    <a href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
</div>

<button class="mobile-toggle" onclick="toggleSidebar()">
<i class="fas fa-bars"></i>
</button>

<div class="main-content">

<h4 class="mb-4 fw-bold">Kelola Data Warga</h4>

<div class="search-box mb-4">
<form method="GET" class="row g-2">
    <div class="col-md-10">
        <input type="text" name="search" class="form-control"
        placeholder="Cari data warga..."
        value="<?php echo htmlspecialchars($search); ?>">
    </div>
    <div class="col-md-2 d-grid">
        <button class="btn btn-custom"><i class="fas fa-search"></i> Cari</button>
    </div>
</form>
</div>

<div class="mb-3 d-flex gap-2 flex-wrap">
    <a href="add_warga.php" class="btn btn-success"><i class="fas fa-plus"></i> Tambah</a>
    <a href="dashboard.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Dashboard</a>
</div>

<div class="table-container">
<table class="table table-striped">
<thead>
<tr>
<th>NIK</th>
<th>Nama</th>
<th>Tempat Lahir</th>
<th>Tanggal Lahir</th>
<th>JK</th>
<th>Alamat</th>
<th>Status</th>
<th>Pekerjaan</th>
<th>Agama</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row['nik']); ?></td>
<td><?php echo htmlspecialchars($row['nama']); ?></td>
<td><?php echo htmlspecialchars($row['tempat_lahir']); ?></td>
<td><?php echo htmlspecialchars($row['tanggal_lahir']); ?></td>
<td><?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
<td><?php echo htmlspecialchars($row['alamat']); ?></td>
<td><?php echo htmlspecialchars($row['status_perkawinan']); ?></td>
<td><?php echo htmlspecialchars($row['pekerjaan']); ?></td>
<td><?php echo htmlspecialchars($row['agama']); ?></td>
<td>
<a href="edit_warga.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="?delete=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus?')">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
    document.querySelector('.overlay').classList.toggle('show');
}
</script>

</body>
</html>