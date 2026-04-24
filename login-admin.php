<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query($koneksi, 
        "SELECT * FROM admin WHERE username='$username' AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0){
        $data = mysqli_fetch_assoc($query);

        // ✅ SESSION LENGKAP (FIX ERROR)
        $_SESSION['id_admin']   = $data['id_admin'];
        $_SESSION['username']   = $data['username'];
        $_SESSION['nama_admin'] = $data['nama_admin']; 

        header("Location: admin/dashboard.php");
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
<title>Login Admin</title>

<link href="css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    overflow: hidden;
}

/* 🌤 MODE SIANG */
.bg-sky {
    position: fixed;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, #a1c4fd, #c2e9fb);
    z-index: -2;
}

/* 🌙 MODE MALAM */
.bg-night {
    position: fixed;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, #020617, #0f172a);
    z-index: -2;
    display: none;
}

/* ⭐ BINTANG */
.star {
    position: absolute;
    width: 2px;
    height: 2px;
    background: white;
    animation: twinkle 2s infinite alternate;
}

@keyframes twinkle {
    from { opacity: 0.3; }
    to { opacity: 1; }
}

/* ☁️ AWAN */
.cloud {
    position: absolute;
    background: rgba(255,255,255,0.8);
    border-radius: 50%;
    filter: blur(25px);
    opacity: 0.7;
}

.cloud.small { width: 120px; height: 60px; }
.cloud.medium { width: 200px; height: 100px; }
.cloud.large { width: 300px; height: 150px; }

@keyframes cloudMove {
    0% { transform: translateX(-300px); }
    100% { transform: translateX(120vw); }
}

/* FORM */
.form-box {
    width: 330px;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.25);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 40px rgba(0,0,0,0.2);
}

/* INPUT */
.form-control {
    border-radius: 10px;
    border: none;
    padding: 10px;
}

/* BUTTON */
.btn-login {
    background: linear-gradient(135deg, #00c9a7, #00b894);
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: bold;
    position: relative;
    overflow: hidden;
}

/* animasi klik */
.btn-login:active {
    transform: scale(0.95);
}

/* ripple */
.btn-login::after {
    content: "";
    position: absolute;
    width: 120px;
    height: 120px;
    background: rgba(255,255,255,0.4);
    border-radius: 50%;
    transform: scale(0);
    opacity: 0;
}

.btn-login:active::after {
    transform: scale(3);
    opacity: 1;
    transition: 0.5s;
}

/* toggle */
.mode-btn {
    position: absolute;
    top: 20px;
    right: 20px;
}
</style>
</head>

<body>

<!-- BACKGROUND -->
<div class="bg-sky" id="sky"></div>
<div class="bg-night" id="night"></div>

<button onclick="toggleMode()" class="btn btn-dark mode-btn">🌙</button>

<!-- FORM -->
<div class="vh-100 d-flex justify-content-center align-items-center">

<form method="post" class="form-box text-center">

    <h4>Login Admin</h4>
    <p>Aplikasi Perpustakaan Digital</p>

    <input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

    <div class="input-group mb-3">
        <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
        <button type="button" class="btn btn-secondary" onclick="togglePassword()">👁️</button>
    </div>

    <button type="submit" name="login" class="btn btn-login w-100 mb-2">Login</button>

    <a href="login-anggota.php">Login sebagai Anggota?</a>

</form>

</div>

<script>
// 👁️ show password
function togglePassword(){
    let pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}

// 🌙 mode malam
function toggleMode(){
    let sky = document.getElementById("sky");
    let night = document.getElementById("night");

    if(night.style.display === "none"){
        night.style.display = "block";
        sky.style.display = "none";
        createStars();
    } else {
        night.style.display = "none";
        sky.style.display = "block";
    }
}

// ⭐ bintang
function createStars(){
    let night = document.getElementById("night");
    night.innerHTML = "";

    for(let i=0;i<120;i++){
        let star = document.createElement("div");
        star.className = "star";
        star.style.top = Math.random()*100+"%";
        star.style.left = Math.random()*100+"%";
        night.appendChild(star);
    }
}

// ☁️ awan
function createCloud(size, top, speed){
    let cloud = document.createElement("div");
    cloud.className = "cloud " + size;
    cloud.style.top = top+"px";
    cloud.style.animation = `cloudMove ${speed}s linear infinite`;
    document.getElementById("sky").appendChild(cloud);
}

createCloud("small", 40, 60);
createCloud("medium", 120, 80);
createCloud("large", 200, 100);
createCloud("medium", 300, 70);
createCloud("small", 400, 90);
</script>

</body>
</html>