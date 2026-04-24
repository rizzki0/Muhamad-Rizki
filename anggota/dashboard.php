<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id_anggota'])) {
    header("Location: ../login-anggota.php");
    exit;
}

$id = (int) $_SESSION['id_anggota'];
$halaman = $_GET['halaman'] ?? '';

// ======================
// SEARCH KEYWORD
// ======================
$keyword = isset($_GET['keyword']) 
    ? mysqli_real_escape_string($koneksi, $_GET['keyword']) 
    : '';

// ambil foto user
$foto = mysqli_query($koneksi, "SELECT foto FROM anggota WHERE id_anggota=$id");
$dataFoto = mysqli_fetch_assoc($foto);

// hitung pinjaman
$countPinjam = mysqli_query($koneksi,
    "SELECT COUNT(*) as total 
     FROM transaksi 
     WHERE id_anggota=$id AND status_transaksi='peminjaman'"
);
$totalPinjam = mysqli_fetch_assoc($countPinjam)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Anggota</title>

<link href="../css/bootstrap.min.css" rel="stylesheet">

<style>
* { transition: 0.3s ease; }
body { font-family: 'Segoe UI'; margin: 0; }

#sky, #night {
    position: fixed;
    width: 100%;
    height: 100%;
    z-index: -1;
}
#sky { background: linear-gradient(to top, #a1c4fd, #c2e9fb); }
#night { background: linear-gradient(to top, #020617, #0f172a); display: none; }

.sidebar {
    width: 230px;
    height: 100vh;
    position: fixed;
    background: rgba(44,62,80,0.9);
    padding-top: 20px;
    color: white;
}
.sidebar a {
    display: block;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    border-radius: 8px;
    margin: 5px;
}
.sidebar a:hover { background: rgba(255,255,255,0.1); }

.content { margin-left: 240px; padding: 20px; }

.card-box {
    border-radius: 15px;
    padding: 20px;
    color: white;
}
.bg-blue { background: #3498db; }
.bg-green { background: #2ecc71; }
.bg-orange { background: #f39c12; }

.komiku-grid{
    display:grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap:12px;
}

.book-card{
    background:#fff;
    border-radius:12px;
    overflow:hidden;
    padding:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.08);
    display:flex;
    flex-direction:column;
    height:100%;
}

body.dark .book-card{ background:#1e293b; }

.book-img{
    width:100%;
    height:190px;
    object-fit:cover;
    border-radius:10px;
}

.book-card h6{
    font-size:13px;
    font-weight:600;
    margin-top:8px;
    min-height:32px;
}

.book-card small{ font-size:11px; }

body.dark {
    background: #020617;
    color: #e5e7eb;
}
body.dark .sidebar {
    background: rgba(15,23,42,0.95);
}

.dark-toggle {
    position: absolute;
    bottom: 20px;
    left: 20px;
}

.foto-profil {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid white;
    cursor: pointer;
}

.profil-wrapper{
    position: relative;
}

.dropdown-profil{
    display: none;
    position: absolute;
    right: 0;
    top: 55px;
    background: white;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    width: 130px;
    z-index: 999;
}

.dropdown-profil a{
    text-decoration: none;
    color: black;
    font-size: 14px;
    display: block;
}
</style>
</head>

<body>

<div id="sky"></div>
<div id="night"></div>

<div class="sidebar">
    <h4 class="text-center">📚 Perpustakaan</h4>
    <hr>

    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="?halaman=peminjaman">📚 Peminjaman</a>
    <a href="?halaman=history">🕘 History</a>
    <a href="logout.php">🚪 Logout</a>

    <button onclick="toggleDark()" class="btn btn-light btn-sm dark-toggle" id="darkBtn">
        🌙 Dark Mode
    </button>
</div>

<div class="content">

<div style="position:absolute; top:20px; right:20px;">
    <div class="profil-wrapper">
        <img class="foto-profil"
             src="../upload/<?php echo $dataFoto['foto']; ?>"
             onclick="toggleDropdown()">

        <div class="dropdown-profil" id="dropdownProfil">
            <a href="edit-foto.php">📸 Edit Foto</a>
        </div>
    </div>
</div>

<h3>👋 Selamat datang, <?= $_SESSION['nama_anggota'] ?></h3>

<?php
if ($halaman == 'history') {
    include 'history.php';
} elseif ($halaman == 'peminjaman') {
    include 'peminjaman.php';
} elseif ($halaman == 'cari') {
    include 'cari.php';
} else {
?>

<div class="row mt-4">
    <div class="col-md-4">
        <div class="card-box bg-blue">
            <h5>Total Pinjam</h5>
            <h3><?= $totalPinjam ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box bg-green">
            <h5>Sisa Kuota</h5>
            <h3><?= 3 - $totalPinjam ?></h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card-box bg-orange">
            <h5>Status</h5>
            <h3><?= ($totalPinjam >= 3) ? "Limit" : "Aman" ?></h3>
        </div>
    </div>
</div>

<hr>

<h5>📖 Buku dipinjam</h5>

<table class="table table-bordered">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Judul</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php
$no = 1;
$data = mysqli_query($koneksi,
    "SELECT 
        t.id_transaksi, 
        b.judul_buku, 
        t.tgl_pinjam, 
        t.status_transaksi,
        t.status_konfirmasi
     FROM transaksi t
     JOIN buku b ON b.id_buku = t.id_buku
     WHERE t.id_anggota=$id 
     AND (
        t.status_transaksi='peminjaman'
        OR t.status_konfirmasi='pending'
     )"
);

while ($row = mysqli_fetch_assoc($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $row['judul_buku'] ?></td>
    <td><?= $row['tgl_pinjam'] ?></td>
    <td>
        <?= ($row['status_transaksi'] == 'peminjaman') 
            ? '<span class="badge bg-success">Dipinjam</span>' 
            : '<span class="badge bg-warning text-dark">Pending</span>' ?>
    </td>
    <td>
        <?php if ($row['status_transaksi'] == 'peminjaman') { ?>
            <a href="pengembalian.php?id=<?= $row['id_transaksi'] ?>"
               class="btn btn-danger btn-sm">🔄 Kembalikan</a>
        <?php } else { ?>
            <button class="btn btn-warning btn-sm" disabled>⏳ Pending</button>
        <?php } ?>
    </td>
</tr>
<?php } ?>

</tbody>
</table>

<hr>

<h5>📚 Daftar Buku</h5>

<!-- SEARCH -->
<form method="GET" class="mb-3">
    <input type="hidden" name="halaman" value="<?= $halaman ?>">
    <div style="display:flex; gap:10px;">
        <input type="text" name="keyword" class="form-control"
               placeholder="Cari judul / penerbit..."
               value="<?= $keyword ?>">
        <button type="submit" class="btn btn-primary">Cari</button>
    </div>
</form>

<?php if (!empty($keyword)) { ?>
    <p>Hasil pencarian: <b><?= $keyword ?></b></p>
<?php } ?>

<div class="komiku-grid">

<?php
if (!empty($keyword)) {
    $buku = mysqli_query($koneksi, "
        SELECT * FROM buku 
        WHERE judul_buku LIKE '%$keyword%' 
        OR penerbit LIKE '%$keyword%'
    ");
} else {
    $buku = mysqli_query($koneksi, "SELECT * FROM buku");
}

if (mysqli_num_rows($buku) == 0) {
    echo "<p style='color:red;'>Buku tidak ditemukan 😢</p>";
}

while ($row = mysqli_fetch_assoc($buku)) {
?>

<div class="book-card">
    <img class="book-img"
         src="../img/buku/<?= $row['gambar'] ? $row['gambar'] : 'default-book.jpg' ?>">

    <h6><?= $row['judul_buku'] ?></h6>
    <small><?= $row['penerbit'] ?></small><br>

    <small class="<?= $row['stok_tersedia'] < 3 ? 'text-danger' : 'text-success' ?>">
        Stok: <?= $row['stok_tersedia']; ?>
    </small>

    <div style="flex-grow:1;"></div>

    <?php if ($halaman == 'peminjaman') { ?>
        <?php if ($row['stok_tersedia'] > 0) { ?>
            <a href="?halaman=peminjaman&id=<?= $row['id_buku'] ?>"
               class="btn btn-primary btn-sm mt-2 w-100">Pinjam</a>
        <?php } else { ?>
            <button class="btn btn-secondary btn-sm mt-2 w-100" disabled>
                Habis
            </button>
        <?php } ?>
    <?php } ?>

</div>

<?php } ?>

</div>

<?php } ?>

</div>

<script>
function toggleDropdown(){
    let d = document.getElementById("dropdownProfil");
    d.style.display = (d.style.display === "block") ? "none" : "block";
}

document.addEventListener("click", function(e){
    let profil = document.querySelector(".profil-wrapper");
    if(profil && !profil.contains(e.target)){
        document.getElementById("dropdownProfil").style.display = "none";
    }
});

function toggleDark(){
    let body = document.body;
    let btn = document.getElementById("darkBtn");
    let sky = document.getElementById("sky");
    let night = document.getElementById("night");

    body.classList.toggle("dark");

    if(body.classList.contains("dark")){
        localStorage.setItem("dark","true");
        btn.innerHTML = "☀️ Light Mode";
        sky.style.display = "none";
        night.style.display = "block";
    } else {
        localStorage.setItem("dark","false");
        btn.innerHTML = "🌙 Dark Mode";
        sky.style.display = "block";
        night.style.display = "none";
    }
}
</script>

</body>
</html>