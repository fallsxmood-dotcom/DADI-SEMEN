<?php
include 'koneksi.php'; 
// echo koneksi ke database berhasil";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $nik = $_POST['nik'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $kontak = $_POST['kontak'];
    $username = $_POST['username'];
    $password = $_POST['password']; // ambil password langsung

    // Query insert (pakai $password, bukan $passwordHash)
    $query = "INSERT INTO tb_user (nik, nama, tanggal_lahir, alamat, kontak, username, password) 
              VALUES ('$nik', '$nama', '$tanggal_lahir', '$alamat', '$kontak','$username','$password')";

    if ($koneksi->query($query) === TRUE) {
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . $query . "<br>" . $koneksi->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrasi DADI SEMEN</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    /* Video background */
    #bg-video {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -2;
    }

    /* Overlay */
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.4);
      z-index: -1;
    }

    /* Container */
    .login-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-box {
      background: rgba(0,0,0,0.75);
      padding: 35px;
      border-radius: 15px;
      width: 380px;
      text-align: center;
      color: #fff;
      box-shadow: 0 0 20px rgba(0,0,0,0.5);
      animation: fadeSlideUp 1s ease forwards;
    }

    .login-box h1 {
      font-size: 24px;
      margin-bottom: 8px;
      color: #ffcc00;
      text-shadow: 0 0 15px #ffcc00;
    }

    .login-box h2 {
      font-size: 16px;
      margin-bottom: 20px;
      color: #ccc;
    }

    /* Input group */
    .input-group {
      position: relative;
      margin: 12px 0;
    }

    .input-group input, 
    .input-group textarea {
      width: 100%;
      padding: 12px 40px 12px 15px;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      background: rgba(255,255,255,0.15);
      color: #fff;
      transition: 0.3s;
      resize: none;
    }

    .input-group input::placeholder,
    .input-group textarea::placeholder {
      color: #bbb;
    }

    .input-group input:focus,
    .input-group textarea:focus {
      outline: none;
      background: rgba(255,255,255,0.25);
      box-shadow: 0 0 10px #00c3ff;
    }

    .input-group i {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #aaa;
      font-size: 18px;
    }

    /* Button */
    .login-box button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(45deg, #28a745, #218838);
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s;
      margin-top: 10px;
    }

    .login-box button:hover {
      background: linear-gradient(45deg, #218838, #1e7e34);
      box-shadow: 0 0 12px #28a745;
      transform: scale(1.05);
    }

    .login-box p {
      margin-top: 15px;
      font-size: 14px;
    }

    .login-box a {
      color: #00c3ff;
      text-decoration: none;
      transition: 0.3s;
    }

    .login-box a:hover {
      color: #ffcc00;
    }

    /* Animasi */
    @keyframes fadeSlideUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/yourcode.js" crossorigin="anonymous"></script>
</head>
<body>

  <!-- Video Background -->
  <video autoplay muted loop id="bg-video">
    <source src="video.mp4" type="video/mp4">
    Browser anda tidak mendukung video HTML5.
  </video>

  <!-- Overlay -->
  <div class="overlay"></div>

  <!-- Form Registrasi -->
  <div class="login-container">
    <div class="login-box">
      <h1>Registrasi Akun</h1>
      <h2>DADI SEMEN</h2>
      <form method="POST" action="">
        
        <div class="input-group">
          <input type="text" name="nama" placeholder="Nama Lengkap" required>
          <i class="fas fa-user"></i>
        </div>
        
        <div class="input-group">
          <input type="text" name="nik" placeholder="NIK" 
         pattern="\d{16}" maxlength="16" minlength="16" 
         title="Masukkan 16 digit angka NIK" required>
  <i class="fas fa-id-card"></i>
        </div>
        
        <div class="input-group">
          <input type="date" name="tanggal_lahir" required>
          <i class="fas fa-calendar"></i>
        </div>
        
        <div class="input-group">
          <textarea name="alamat" placeholder="Alamat Lengkap" rows="3" required></textarea>
          <i class="fas fa-map-marker-alt"></i>
        </div>
        
        <div class="input-group">
          <input type="text" name="kontak" placeholder="Nomor Kontak" required>
          <i class="fas fa-phone"></i>
        </div>
        
        <div class="input-group">
          <input type="text" name="username" placeholder="Username" required>
          <i class="fas fa-user-circle"></i>
        </div>
        
        <div class="input-group">
          <input type="password" name="password" placeholder="Password" required>
          <i class="fas fa-lock"></i>
        </div>
        
        <button type="submit">Daftar</button>
      </form>
      <p>Sudah punya akun? <a href="login.php">Login</a></p>
    </div>
  </div>

</body>
</html>
