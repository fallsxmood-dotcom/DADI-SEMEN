<?php
include 'koneksi.php';
// echo "Koneksi ke database berhasil!";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien - DADI SEMEN</title>
    <style>
        body { 
            font-family: 'Roboto', sans-serif; 
            margin: 20px; 
            background-color: #f9f9f9; 
        }
        h1 { 
            color: #1d3557; 
            text-align: center; 
            margin-bottom: 30px; 
        }
        .container {
            background: #ffffff; 
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: auto;
        }
        p { 
            line-height: 1.6; 
            color: #333; 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #a8dadc; 
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2; 
        }
        .action-buttons button {
            background-color: #28a745; 
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
        }
        .action-buttons button.delete {
            background-color: #dc3545; 
        }
        .action-buttons button:hover {
            opacity: 0.9;
        }
        .add-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #1d3557; 
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .add-button:hover {
            background-color: #004a99; 
        }
        .back-button {
            display: inline-block;
            padding: 10px 15px;
            background-color: #6c757d; 
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 30px;
        }
        .back-button:hover {
            background-color: #5a6268; 
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Data Pasien</h1>
        <p>Selamat datang di halaman pengelolaan Data Pasien DADI SEMEN. Di sini Anda dapat mengakses, menambah, mengedit, dan menghapus informasi pasien untuk memastikan data yang akurat dan terkini.</p>

        <a href="tambah-pasien-baru.php" class="add-button">Tambah Data Pasien Baru</a>

        <h2>Daftar Pasien</h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>NIK</th>
                    <th>Tanggal Lahir</th>
                    <th>Alamat</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $result = $conn->query("SELECT * FROM tb_user"); // ganti $koneksi -> $conn

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                                <td>{$no}</td>
                                <td>{$row['nama']}</td>
                                <td>{$row['nik']}</td>
                                <td>" . date('d-m-Y', strtotime($row['tanggal_lahir'])) . "</td>
                                <td>{$row['alamat']}</td>
                                <td>{$row['kontak']}</td>
                                <td class='action-buttons'>
                                    <button>Edit</button>
                                    <button class='delete'>Hapus</button>
                                </td>
                            </tr>";
                        $no++;
                    }
                } else {
                    echo "<tr><td colspan='7' style='text-align:center;'>Tidak ada data</td></tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="index.php" class="back-button">Kembali ke Beranda</a>
    </div>
</body>
</html>
