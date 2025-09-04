<?php
include 'koneksi.php';
// echo "Koneksi ke database berhasil!";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DADI SEMEN</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="gambar_1.png">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body { 
            margin: 0; 
            font-family: 'Roboto', sans-serif; 
            background-color: #f9f9f9;
            color: #333; 
        }
        a { text-decoration: none; }

        /* PRELOADER */
        #preloader {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: #f9f9f9;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }
        #preloader.hidden {
            opacity: 0;
            visibility: hidden;
        }
        .loader {
            display: flex;
            gap: 8px;
            margin-bottom: 15px;
        }
        .loader div {
            width: 12px;
            height: 12px;
            background: #457b9d;
            border-radius: 50%;
            animation: bounce 0.6s infinite alternate;
        }
        .loader div:nth-child(2) { animation-delay: 0.2s; }
        .loader div:nth-child(3) { animation-delay: 0.4s; }
        @keyframes bounce {
            from { transform: translateY(0); }
            to { transform: translateY(-10px); }
        }
        #landingPage, #loginPage, #dashboardPage {
            opacity: 0;
            transition: opacity 1s ease;
        }
        #landingPage.visible, #loginPage.visible, #dashboardPage.visible {
            opacity: 1;
        }

        /* HEADER */
        header {
            background: #a8dadc;
            color: #1d3557;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        header h1 { margin: 0; font-size: 1.8em; }
        nav a {
            color: #1d3557;
            margin: 0 15px;
            font-weight: bold;
            transition: color 0.3s;
        }
        nav a:hover { color: #ffb703; }

        /* HERO */
        .hero {
            background: url('https://satusehat.kemkes.go.id/assets/images/bg-banner.jpg') no-repeat center/cover;
            color: white;
            text-align: center;
            padding: 100px 20px;
            box-shadow: inset 0 0 10px rgba(0,0,0,0.5);
        }
        .hero h2 {
            font-size: 2.8em;
            margin: 0;
            color: #ffb703;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }
        .hero p {
            color: #ffffff;
            font-size: 1.2em;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.5);
        }
        @media (max-width: 600px) {
            .hero h2 { font-size: 1.8em; }
        }

        /* LAYANAN */
        .services {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 40px 20px;
            background: #ffffff;
        }
        .services a.service-card {
            background: #ffe5d9;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin: 15px;
            padding: 20px;
            flex: 1 1 300px;
            max-width: 300px;
            text-align: center;
            text-decoration: none;
            color: #1d3557;
            display: block;
            transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        .services a.service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }
        .services a.service-card h3 {
            margin-top: 0;
            color: #1d3557;
        }

        /* BERITA */
        .news { padding: 40px 20px; }
        .news h2 { text-align: center; color: #1d3557; }
        .news-item {
            background: white;
            margin: 10px auto;
            padding: 15px;
            border-left: 5px solid #a8dadc;
            max-width: 700px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* FOOTER */
        footer {
            background: #457b9d;
            color: white;
            text-align: center;
            padding: 20px;
            font-size: 14px;
        }

        /* LOGIN */
        .login-container {
            display: none;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f5f5f5;
        }
        .login-box {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            width: 300px;
            text-align: center;
        }
        .login-box h2 { color: #1d3557; margin-bottom: 20px; }
        .login-box input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .login-box button {
            width: 100%;
            padding: 10px;
            background: #a8dadc;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }
        .login-box button:hover { background: #457b9d; }

        /* DASHBOARD */
        .dashboard { display: none; height: 100vh; }
        .sidebar {
            width: 220px;
            background: #457b9d;
            color: white;
            height: 100%;
            padding: 20px 0;
            position: fixed;
        }
        .sidebar h3 { text-align: center; margin-bottom: 20px; }
        .sidebar a {
            display: block;
            padding: 12px 20px;
            color: white;
            font-weight: bold;
            transition: background 0.3s;
        }
        .sidebar a:hover { background: #a8dadc; }
        .content { margin-left: 220px; padding: 20px; }
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .content { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- ========== PRELOADER ========== -->
<div id="preloader">
    <div class="loader">
        <div></div><div></div><div></div>
    </div>
    <p>Memuat DADI SEMEN...</p>
</div>

<!-- ========== LANDING PAGE ========== -->
<div id="landingPage">
    <header>
        <h1>DADI SEMEN</h1>
        <nav>
            <a href="#layanan">Layanan</a>
            <a href="#berita">Berita</a>
            <a href="#" onclick="showLogin()">Login</a>
        </nav>
    </header>

    <section class="hero">
        <h2>Selamat Datang di DADI SEMEN</h2>
        <p>Menyatukan data kesehatan untuk Indonesia Sehat</p>
    </section>

    <section id="layanan" class="services">
        <a href="data-pasien.php" class="service-card">
            <h3>Data Pasien</h3>
            <p>Akses dan pengelolaan data pasien.</p>
        </a>
        <a href="skrining-mental.php" class="service-card">
            <h3>Skrining Mental</h3>
            <p>Pengisian kuesioner dan penilaian otomatis.</p>
        </a>
        <a href="hasil-riwayat.php" class="service-card">
            <h3>Hasil & Riwayat Skrining</h3>
            <p>Menampilkan hasil dan riwayat skrining pengguna.</p>
        </a>
        <a href="laporan-statistik.php" class="service-card">
            <h3>Laporan & Statistik</h3>
            <p>Rekap hasil skrining dalam bentuk laporan dan statistik.</p>
        </a>
        <a href="edukasi-mental.php" class="service-card">
            <h3>Edukasi Mental</h3>
            <p>Tips seputar kesehatan mental.</p>
        </a>
        <a href="konsultasi.php" class="service-card">
            <h3>Konsultasi</h3>
            <p>Informasi tempat rujukan jika skor risiko tinggi.</p>
        </a>
    </section>

    <section id="berita" class="news">
        <h2>Berita Terkini</h2>
        <div class="news-item">
            <h3>Implementasi Sistem Nasional DADI SEMEN</h3>
            <p>Pemerintah resmi meluncurkan integrasi data kesehatan berbasis DADI SEMEN di seluruh Indonesia.</p>
        </div>
        <div class="news-item">
            <h3>Pelatihan Integrasi SIMRS</h3>
            <p>Faskes mengikuti pelatihan integrasi sistem manajemen rumah sakit dengan DADI SEMEN.</p>
        </div>
    </section>

    <footer>
        <p>© 2025 DADI SEMEN. Semua Hak Dilindungi.</p>
    </footer>
</div>

<!-- ========== LOGIN PAGE ========== -->
<div class="login-container" id="loginPage">
    <div class="login-box">
        <h2>Login</h2>
        <input type="text" id="username" placeholder="Username">
        <input type="password" id="password" placeholder="Password">
        <button onclick="login()">Login</button>
    </div>
</div>

<!-- ========== DASHBOARD PAGE ========== -->
<div class="dashboard" id="dashboardPage">
    <div class="sidebar">
        <h3>Dashboard</h3>
        <a href="#">🏥 Data Pasien</a>
        <a href="#">🧠 Skrining Mental</a>
        <a href="#">📊 Laporan & Statistik</a>
        <a href="#" onclick="logout()">🚪 Logout</a>
    </div>
    <div class="content">
        <h1>Selamat Datang di Dashboard Dadi Semen</h1>
        <p>Gunakan menu di sebelah kiri untuk mengakses fitur.</p>
    </div>
</div>

<script>
// Preloader
window.addEventListener("load", () => {
    const preloader = document.getElementById("preloader");
    preloader.classList.add("hidden");
    setTimeout(() => {
        document.getElementById("landingPage").classList.add("visible");
    }, 800);
});

function showLogin() {
    document.getElementById('landingPage').style.display = 'none';
    document.getElementById('loginPage').style.display = 'flex';
    setTimeout(() => {
        document.getElementById("loginPage").classList.add("visible");
    }, 100);
}
function login() {
    let user = document.getElementById('username').value;
    let pass = document.getElementById('password').value;
    if (user === "admin" && pass === "123") {
        document.getElementById('loginPage').style.display = 'none';
        document.getElementById('dashboardPage').style.display = 'flex';
        setTimeout(() => {
            document.getElementById("dashboardPage").classList.add("visible");
        }, 100);
    } else {
        alert("Username atau password salah!");
    }
}
function logout() {
    document.getElementById('dashboardPage').style.display = 'none';
    document.getElementById('landingPage').style.display = 'block';
    setTimeout(() => {
        document.getElementById("landingPage").classList.add("visible");
    }, 100);
}
</script>

</body>
</html>