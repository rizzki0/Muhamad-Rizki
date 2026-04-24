<?php
session_start();

// cek login
if (empty($_SESSION['id_admin'])) {
    header("Location: ../login-admin.php");
    exit;
}

// koneksi database
include "../koneksi.php";

/* =====================
   AMBIL DATA DASHBOARD
===================== */

// total buku
$buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku"));

// tersedia
$tersedia = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku WHERE status='tersedia'"));

// dipinjam
$dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM buku WHERE status='dipinjam'"));

// anggota
$anggota = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM anggota"));

/* =====================
   HALAMAN DINAMIS
===================== */
$halaman = isset($_GET['halaman']) ? $_GET['halaman'] : '';

$allowed = [
    'data_buku',
    'input_buku',
    'edit_buku',
    'reset_stok',

    'data_anggota',
    'input_anggota',
    'edit_anggota',

    'data_peminjaman',
    'input_peminjaman',
    'proses_pengembalian',
    'konfirmasi_kembali'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<link href="../css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<style>
body {
    background: #f1f5f9;
    font-family: 'Segoe UI', sans-serif;
}

/* NAVBAR FIX */
.navbar {
    position: fixed;
    top: 0;
    width: 100%;
    z-index: 1000;
    backdrop-filter: blur(10px);
    background: rgba(255,255,255,0.7) !important;
}

/* SIDEBAR FULL */
.sidebar {
    width: 250px;
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    background: linear-gradient(180deg, #1e293b, #0f172a);
    padding: 80px 10px 20px 10px; /* kasih jarak dari navbar */
    border-right: 2px solid rgba(255,255,255,0.1);
    overflow-y: auto;
}

.sidebar a {
    display: block;
    color: #cbd5f5;
    padding: 12px 15px;
    margin: 6px 10px;
    text-decoration: none;
    border-radius: 10px;
    transition: 0.3s;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.1);
    transform: translateX(5px);
}

.active {
    background: #3b82f6 !important;
    color: white !important;
}

/* CONTENT GESER */
.content-area {
    margin-left: 250px;
    margin-top: 80px;
    padding: 20px;
}

/* CARD */
.card {
    border: none;
    border-radius: 15px;
    padding: 20px;
    color: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

.bg-primary { background: linear-gradient(135deg, #4facfe, #00f2fe); }
.bg-success { background: linear-gradient(135deg, #43e97b, #38f9d7); }
.bg-danger { background: linear-gradient(135deg, #fa709a, #fee140); }
.bg-warning { background: linear-gradient(135deg, #f6d365, #fda085); }

/* CONTENT BOX */
.content-box {
    background: white;
    border-radius: 15px;
    padding: 20px;
    margin-top: 20px;
    border: 1px solid #e5e7eb;
}

/* TABLE */
table th, table td {
    border: 1px solid #e5e7eb;
    padding: 10px;
}

/* DARK MODE */
.dark-mode {
    background: #0f172a;
    color: #e2e8f0;
}

.dark-mode .content-box {
    background: #1e293b;
    border: 1px solid #334155;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar shadow-sm px-3">
    <span class="navbar-brand"><i class="fa fa-book"></i> Perpustakaan</span>

    <div class="ms-auto d-flex align-items-center gap-2">
        <button id="darkToggle" class="btn btn-dark btn-sm">🌙</button>
        <span><i class="fa fa-user"></i> <?= $_SESSION['nama_admin']; ?></span>
        <a href="logout.php" class="btn btn-danger btn-sm ms-2">Logout</a>
    </div>
</nav>

<!-- SIDEBAR -->
<div class="sidebar">
    <h5 class="text-white">ADMIN</h5>
    <hr class="text-secondary">

    <a href="dashboard.php" class="<?= $halaman == '' ? 'active' : '' ?>">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="?halaman=data_buku" class="<?= $halaman == 'data_buku' ? 'active' : '' ?>">
        <i class="fa fa-book"></i> Data Buku
    </a>

    <a href="?halaman=data_anggota" class="<?= $halaman == 'data_anggota' ? 'active' : '' ?>">
        <i class="fa fa-user"></i> Data Anggota
    </a>

    <a href="?halaman=data_peminjaman" class="<?= $halaman == 'data_peminjaman' ? 'active' : '' ?>">
        <i class="fa fa-repeat"></i> Peminjaman
    </a>
</div>

<!-- CONTENT -->
<div class="content-area">

<?php
if (in_array($halaman, $allowed) && file_exists($halaman . ".php")) {
    include $halaman . ".php";
} else {
?>

<h4>Dashboard</h4>

<div class="row">
    <div class="col-md-3"><div class="card bg-primary"><h6>Total Buku</h6><h3><?= $buku['total']; ?></h3></div></div>
    <div class="col-md-3"><div class="card bg-success"><h6>Tersedia</h6><h3><?= $tersedia['total']; ?></h3></div></div>
    <div class="col-md-3"><div class="card bg-danger"><h6>Dipinjam</h6><h3><?= $dipinjam['total']; ?></h3></div></div>
    <div class="col-md-3"><div class="card bg-warning"><h6>Anggota</h6><h3><?= $anggota['total']; ?></h3></div></div>
</div>

<div class="content-box">
    <h5>Selamat Datang 👋</h5>
    <p>Sistem perpustakaan digital.</p>
</div>

<div class="content-box">
    <h5>Visi 🎯</h5>
    <p>Menjadi perpustakaan modern.</p>
</div>

<div class="content-box">
    <h5>Misi 📜</h5>
    <p>1. Meningkatkan literasi<br>2. Digitalisasi perpustakaan</p>
</div>

<?php } ?>

</div>

<script>
const toggle = document.getElementById('darkToggle');

if(localStorage.getItem("darkMode") === "on"){
    document.body.classList.add("dark-mode");
}

toggle.onclick = () => {
    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("darkMode","on");
    } else {
        localStorage.setItem("darkMode","off");
    }
}
</script>

</body>
</html>