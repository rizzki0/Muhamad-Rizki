<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Perpustakaan Digital Sekolah</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom, #87CEEB, #E0F7FF);
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        /* ☁️ AWAN HALUS */
        .cloud {
            position: absolute;
            width: 300px;
            height: 100px;
            background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.9), rgba(255,255,255,0));
            border-radius: 50%;
            filter: blur(20px);
        }

        .cloud::before,
        .cloud::after {
            content: '';
            position: absolute;
            background: inherit;
            width: 200px;
            height: 80px;
            border-radius: 50%;
            filter: blur(15px);
        }

        .cloud::before {
            top: -30px;
            left: 50px;
        }

        .cloud::after {
            top: 20px;
            left: 120px;
        }

        .cloud1 {
            top: 80px;
            left: -300px;
            animation: moveCloud 90s linear infinite;
        }

        .cloud2 {
            top: 160px;
            left: -400px;
            animation: moveCloud 120s linear infinite;
            opacity: 0.5;
        }

        .cloud3 {
            top: 250px;
            left: -350px;
            animation: moveCloud 150s linear infinite;
            opacity: 0.4;
        }

        @keyframes moveCloud {
            from { transform: translateX(0); }
            to { transform: translateX(140vw); }
        }

        /* 🏯 BOX UTAMA */
        .container-box {
            background: rgba(255,255,255,0.9);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            position: relative;
            z-index: 2;
        }

        .card {
            border: none;
            border-radius: 12px;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .title {
            color: #2c3e50;
            font-weight: bold;
        }

        .btn-japan {
            background: #2c3e50;
            color: white;
            border-radius: 20px;
        }

        .btn-japan:hover {
            background: #1a252f;
        }

        .divider {
            width: 50px;
            height: 3px;
            background: #2c3e50;
            margin: 10px auto 30px;
        }
    </style>
</head>

<body>

    <!-- ☁️ AWAN -->
    <div class="cloud cloud1"></div>
    <div class="cloud cloud2"></div>
    <div class="cloud cloud3"></div>

    <div class="container vh-100 d-flex justify-content-center align-items-center">
        <div class="container-box text-center">

            <h2 class="title">📚 Perpustakaan Digital</h2>
            <div class="divider"></div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <div class="card p-4">
                        <h4>💻</h4>
                        <p>Login Admin</p>
                        <a href="login-admin.php" class="btn btn-japan">Masuk</a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-4">
                        <h4>👥</h4>
                        <p>Login Anggota</p>
                        <a href="login-anggota.php" class="btn btn-japan">Masuk</a>
                    </div>
                </div>

            </div>

        </div>
    </div>

</body>

</html>