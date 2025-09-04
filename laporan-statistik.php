<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan & Statistik - DADI SEMEN</title>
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
        h3 { 
            color: #004a99; /* Biru lebih gelap */
            margin-top: 20px; 
        }
        p { 
            line-height: 1.6; 
            color: #333; 
            margin-bottom: 15px; 
        }
        .stats-card {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .stat-item {
            background-color: #e6f2ff; /* Biru pastel */
            border-left: 5px solid #1d3557; /* Biru tua */
            padding: 15px 20px;
            margin: 10px;
            border-radius: 5px;
            flex: 1 1 250px;
            text-align: center;
        }
        .stat-item .value {
            font-size: 2.5em;
            font-weight: bold;
            color: #1d3557; /* Biru tua */
            margin-bottom: 5px;
        }
        .stat-item .label {
            font-size: 0.9em;
            color: #555;
        }
        .chart-placeholder {
            background-color: #f9f9f9; /* Latar belakang pastel */
            border: 1px dashed #ccc;
            padding: 50px;
            text-align: center;
            margin-bottom: 30px;
            color: #777;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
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
        <h1>Laporan & Statistik</h1>
        <p>Halaman ini menyajikan rekap hasil skrining mental dalam bentuk laporan dan statistik. Data ini dapat membantu Anda memahami tren kesehatan mental secara keseluruhan atau pada kelompok tertentu, serta mendukung pengambilan keputusan berbasis data.</p>

        <h2>Ringkasan Statistik Umum</h2>
        <div class="stats-card">
            <div class="stat-item">
                <div class="value">1,250</div>
                <div class="label">Total Skrining Dilakukan</div>
            </div>
            <div class="stat-item">
                <div class="value">7.2</div>
                <div class="label">Rata-rata Skor Skrining</div>
            </div>
            <div class="stat-item">
                <div class="value">65%</div>
                <div class="label">Risiko Rendah</div>
            </div>
            <div class="stat-item">
                <div class="value">25%</div>
                <div class="label">Risiko Sedang</div>
            </div>
            <div class="stat-item">
                <div class="value">10%</div>
                <div class="label">Risiko Tinggi</div>
            </div>
        </div>

        <h2>Distribusi Kategori Risiko</h2>
        <div class="chart-placeholder">
            [Placeholder untuk Diagram Batang: Distribusi Risiko (Rendah, Sedang, Tinggi)]
            <br>
            <small>Grafik akan ditampilkan di sini menggunakan library charting (misal: Chart.js)</small>
        </div>

        <h2>Tren Skor Rata-rata Bulanan</h2>
        <div class="chart-placeholder">
            [Placeholder untuk Grafik Garis: Rata-rata Skor per Bulan]
            <br>
            <small>Grafik akan ditampilkan di sini menggunakan library charting (misal: Chart.js)</small>
        </div>

        <h2>Laporan Detail Berdasarkan Demografi (Contoh)</h2>
        <table>
            <thead>
                <tr>
                    <th>Kelompok Usia</th>
                    <th>Jumlah Skrining</th>
                    <th>Rata-rata Skor</th>
                    <th>% Risiko Tinggi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>18-25 Tahun</td>
                    <td>300</td>
                    <td>9.1</td>
                    <td>18%</td>
                </tr>
                <tr>
                    <td>26-40 Tahun</td>
                    <td>500</td>
                    <td>7.5</td>
                    <td>12%</td>
                </tr>
                <tr>
                    <td>41-60 Tahun</td>
                    <td>350</td>
                    <td>6.8</td>
                    <td>7%</td>
                </tr>
                <tr>
                    <td>> 60 Tahun</td>
                    <td>100</td>
                    <td>5.5</td>
                    <td>3%</td>
                </tr>
            </tbody>
        </table>

        <p><em>Catatan: Data yang ditampilkan di halaman ini adalah data agregat dan anonim, digunakan untuk tujuan analisis statistik dan peningkatan layanan. Privasi pengguna adalah prioritas utama kami.</em></p>

        <a href="index.php" class="back-button">Kembali ke Beranda</a>
    </div>
</body>
</html>
