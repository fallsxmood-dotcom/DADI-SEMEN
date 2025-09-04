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
        header("Location: data-pasien.php");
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
    <title>Tambah Pasien Baru | DADI SEMEN</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 400px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #1d3557;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #1d3557;
            border: none;
            border-radius: 8px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        button:hover {
            background: #004a99;
        }
        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Tambah Pasien Baru</h2>
        <form method="POST" action="">
            <input type="text" name="nama" placeholder="Nama Lengkap" required>
            <input type="text" name="nik" placeholder="NIK" required>
            <input type="date" name="tanggal_lahir" required>
            <textarea name="alamat" placeholder="Alamat Lengkap" rows="3" required></textarea>
            <input type="text" name="kontak" placeholder="Nomor Kontak" required>
            <input type="text" name="username" placeholder="username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Simpan</button>
        </form>
        <a href="data-pasien.php" class="back">Kembali ke Data Pasien</a>
    </div>
</body>
</html>
