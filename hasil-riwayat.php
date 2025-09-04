<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil & Riwayat Skrining - DADI SEMEN</title>
    <style>
        body { 
            font-family: 'Roboto', sans-serif; 
            margin: 20px; 
            background-color: #f9f9f9; /* Latar belakang pastel */
        }
        h1 { 
            color: #1d3557; /* Biru tua */
            text-align: center; 
            margin-bottom: 30px; 
        }
        .container {
            background: #ffffff; /* Putih */
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: auto;
        }
        h2 { 
            color: #1d3557; /* Biru tua */
            margin-top: 25px; 
            border-bottom: 2px solid #a8dadc; /* Garis bawah biru pastel */
            padding-bottom: 10px; 
        }
        p { 
            line-height: 1.6; 
            color: #333; 
            margin-bottom: 15px; 
        }
        .result-card {
            background-color: #e6f2ff; /* Biru pastel */
            border-left: 5px solid #1d3557; /* Biru tua */
            padding: 15px 20px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .result-card p strong { color: #004a99; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd; /* Garis border */
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #1d3557; /* Biru tua */
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2; /* Warna abu-abu muda */
        }
        .detail-link {
            color: #1d3557; /* Biru tua */
            text-decoration: none;
            font-weight: bold;
        }
        .detail-link:hover {
            text-decoration: underline;
        }
        .risk-low { color: green; font-weight: bold; }
        .risk-medium { color: orange; font-weight: bold; }
        .risk-high { color: red; font-weight: bold; }
        .back-button {
            display: inline-block;
            padding: 10px 15px;
            background-color: #6c757d; /* Abu-abu */
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 30px;
        }
        .back-button:hover {
            background-color: #5a6268; /* Abu-abu lebih gelap saat hover */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Hasil & Riwayat Skrining</h1>
        <p>Halaman ini menampilkan hasil dan riwayat skrining mental Anda. Anda dapat meninjau skor, interpretasi, dan rekomendasi dari setiap skrining yang telah Anda lakukan.</p>

        <h2>Hasil Skrining Terakhir Anda</h2>
        <div class="result-card">
            <p><strong>Tanggal Skrining:</strong> 2024-07-25</p>
            <p><strong>Jenis Skrining:</strong> Skrining Depresi (PHQ-9)</p>
            <p><strong>Skor Anda:</strong> 8</p>
            <p><strong>Kategori Risiko:</strong> <span class="risk-medium">Risiko Sedang</span></p>
            <p><strong>Rekomendasi Awal:</strong> Disarankan untuk memantau kondisi dan mempertimbangkan konsultasi lebih lanjut jika gejala berlanjut.</p>
        </div>

        <h2>Riwayat Skrining</h2>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Jenis Skrining</th>
                    <th>Skor</th>
                    <th>Kategori Risiko</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>2024-07-25</td>
                    <td>Skrining Depresi (PHQ-9)</td>
                    <td>8</td>
                    <td class="risk-medium">Sedang</td>
                    <td><a href="#" class="detail-link">Lihat Detail</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>2024-06-10</td>
                    <td>Skrining Kecemasan (GAD-7)</td>
                    <td>3</td>
                    <td class="risk-low">Rendah</td>
                    <td><a href="#" class="detail-link">Lihat Detail</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>2024-04-01</td>
                    <td>Skrining Depresi (PHQ-9)</td>
                    <td>15</td>
                    <td class="risk-high">Tinggi</td>
                    <td><a href="#" class="detail-link">Lihat Detail</a></td>
                </tr>
                <!-- Riwayat skrining lainnya akan ditambahkan secara dinamis dari database -->
            </tbody>
        </table>

        <h2>Interpretasi Kategori Risiko</h2>
        <ul>
            <li><strong class="risk-low">Risiko Rendah:</strong> Gejala minimal atau tidak ada. Kondisi mental umumnya baik.</li>
            <li><strong class="risk-medium">Risiko Sedang:</strong> Gejala ringan hingga sedang. Disarankan untuk memantau diri dan mempertimbangkan langkah-langkah pencegahan atau konsultasi awal.</li>
            <li><strong class="risk-high">Risiko Tinggi:</strong> Gejala signifikan. Sangat disarankan untuk segera mencari bantuan profesional.</li>
        </ul>

        <a href="index.php" class="back-button">Kembali ke Beranda</a>
    </div>
</body>
</html>
