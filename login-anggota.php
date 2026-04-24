<?php
session_start();
include 'koneksi.php';

if(isset($_POST['username'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM anggota WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_assoc($query);

    if($data){
        $_SESSION['id_anggota']   = $data['id_anggota'];
        $_SESSION['nama_anggota'] = $data['username'];

        header("Location: anggota/dashboard.php");
        exit;
    } else {
        echo "<script>alert('Login gagal!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Anggota</title>

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}

/* BACKGROUND */
body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #667eea, #00aeff);
    overflow: hidden;
}

/* ANIMASI BULATAN */
body::before, body::after {
    content: '';
    position: absolute;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

body::before {
    top: -100px;
    left: -100px;
}

body::after {
    bottom: -100px;
    right: -100px;
}

/* CARD GLASS */
.login-box {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(12px);
    padding: 35px;
    width: 350px;
    border-radius: 20px;
    text-align: center;
    color: white;
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    animation: fadeIn 0.8s ease;
}

/* ANIMASI */
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(30px);}
    to {opacity: 1;}
}

.login-box h2 {
    margin-bottom: 10px;
}

.login-box p {
    font-size: 14px;
    margin-bottom: 20px;
    opacity: 0.8;
}

/* INPUT */
.input-group {
    margin-bottom: 15px;
}

.input-group input {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    outline: none;
    background: rgba(255,255,255,0.2);
    color: white;
}

.input-group input::placeholder {
    color: #eee;
}

/* BUTTON */
.btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(45deg, #00f2fe, #4facfe);
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    transform: scale(1.05);
    box-shadow: 0 0 20px #00f2fe;
}

/* LINK */
.links {
    margin-top: 15px;
}

.links a {
    color: #fff;
    font-size: 14px;
    text-decoration: none;
    opacity: 0.8;
}

.links a:hover {
    opacity: 1;
}
</style>
</head>

<body>

<div class="login-box">
    <h2>📚 Login Anggota</h2>
    <p>Perpustakaan Digital</p>

    <form method="POST">
        <div class="input-group">
            <input type="text" name="username" placeholder="👤 Username" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="🔒 Password" required>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>

    <div class="links">
        <a href="pendaftaran-anggota.php">Belum punya akun? Daftar</a>
    </div>
</div>

</body>
</html>