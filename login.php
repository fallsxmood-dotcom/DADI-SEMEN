<?php
session_start();
include 'koneksi.php'; // pastikan menghasilkan $conn (mysqli)

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password']; // jangan trim password

    // Ambil data user
    $sql = "SELECT id_user, username, nama, password FROM tb_user WHERE username = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Query error: " . $conn->error);
    }
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $stored = $user['password'];

        // Deteksi apakah password tersimpan sebagai hash (bcrypt/argon2) atau plaintext
        $isHashed = preg_match('/^\$(2[aby]|argon2(id|i))\$/', $stored) === 1;

        $valid = false;

        if ($isHashed) {
            // Verifikasi hash
            if (password_verify($password, $stored)) {
                $valid = true;

                // Optional: rehash jika algoritma/opsi berubah
                if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $upd = $conn->prepare("UPDATE tb_user SET password=? WHERE id=?");
                    if ($upd) {
                        $upd->bind_param("si", $newHash, $user['id_user']);
                        $upd->execute();
                        $upd->close();
                    }
                }
            }
        } else {
            // Password di DB masih plaintext
            if (hash_equals($stored, $password)) {
                $valid = true;

                // AUTO-MIGRATION: langsung ganti ke hash yang aman
                $newHash = password_hash($password, PASSWORD_DEFAULT);
                $upd = $conn->prepare("UPDATE tb_user SET password=? WHERE id_user=?");
                if ($upd) {
                    $upd->bind_param("si", $newHash, $user['id_user']);
                    $upd->execute();
                    $upd->close();
                }
            }
        }

        if ($valid) {
            // Set session & masuk
            $_SESSION['id_user'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama'] = $user['nama'];

            header("Location: index.php");
            exit;
        } else {
            echo "<script>alert('Password salah!'); window.location='login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!'); window.location='login.php';</script>";
        exit;
    }
  }
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login DADI SEMEN</title>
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

    /* Overlay transparan */
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.3);
      z-index: -1;
    }

    /* Container login */
    .login-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-box {
      background: rgba(0, 0, 0, 0.7);
      padding: 40px;
      border-radius: 15px;
      width: 350px;
      text-align: center;
      color: #fff;
      box-shadow: 0 0 20px rgba(0,0,0,0.5);
      animation: fadeSlideUp 1.2s ease forwards;
    }

    .login-box h1 {
      font-size: 26px;
      margin-bottom: 10px;
      color: #ffcc00;
      text-shadow: 0 0 15px #ffcc00;
    }

    .login-box h2 {
      font-size: 18px;
      margin-bottom: 25px;
      color: #ddd;
    }

    /* Input field dengan ikon */
    .input-group {
      position: relative;
      margin: 15px 0;
    }

    .input-group input {
      width: 100%;
      padding: 12px 40px 12px 15px;
      border: none;
      border-radius: 8px;
      font-size: 15px;
      background: rgba(255,255,255,0.15);
      color: #fff;
      transition: 0.3s;
    }

    .input-group input::placeholder {
      color: #bbb;
    }

    .input-group input:focus {
      outline: none;
      background: rgba(255,255,255,0.25);
      box-shadow: 0 0 12px #00c3ff;
    }

    .input-group i {
      position: absolute;
      right: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #aaa;
      font-size: 18px;
    }

    /* Tombol login */
    .login-box button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: linear-gradient(45deg, #28a745, #218838);
      color: white;
      font-size: 16px;
      cursor: pointer;
      transition: 0.4s;
      margin-top: 10px;
    }

    .login-box button:hover {
      background: linear-gradient(45deg, #218838, #1e7e34);
      box-shadow: 0 0 15px #28a745;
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
      from { opacity: 0; transform: translateY(50px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Media Query desktop besar */
    @media screen and (min-width: 1920px) {
      .login-box {
        width: 420px;
        padding: 50px;
      }

      .login-box h1 {
        font-size: 30px;
      }

      .login-box h2 {
        font-size: 20px;
      }
    }
  </style>
  <!-- Font Awesome untuk ikon -->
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

  <!-- Form Login -->
  <div class="login-container">
    <div class="login-box">
      <h1>Selamat Datang di DADI SEMEN</h1>
      <h2>Silahkan masukan akun anda</h2>
      <form action="login.php" method="post">
        <div class="input-group">
          <input type="text" name="username" placeholder="Username" required>
          <i class="fas fa-user"></i>
        </div>
        <div class="input-group">
          <input type="password" name="password" placeholder="Password" required>
          <i class="fas fa-lock"></i>
        </div>
        <button type="submit">Masuk</button>
      </form>
      <p>Belum punya akun? <a href="registrasi.php">Daftar</a></p>
    </div>
  </div>

</body>
</html>
