<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skrining Mental - DADI SEMEN</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f0f0f0; }
        h1 { color: #0066cc; text-align: center; margin-bottom: 30px; }
        .container {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: auto;
        }
        h2 { color: #0066cc; margin-top: 25px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
        h3 { color: #004a99; margin-top: 20px; }
        p { line-height: 1.6; color: #333; margin-bottom: 15px; }
        .screening-option {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
        }
        .screening-option h4 { margin-top: 0; color: #0066cc; }
        .screening-option button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 10px;
        }
        .screening-option button:hover {
            background-color: #218838;
        }
        .question-block {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #eee;
            border-radius: 5px;
            background-color: #fdfdfd;
        }
        .question-block p {
            font-weight: bold;
            margin-bottom: 10px;
            color: #444;
        }
        .question-block label {
            display: block;
            margin-bottom: 8px;
            cursor: pointer;
        }
        .question-block input[type="radio"] {
            margin-right: 8px;
        }
        .submit-button {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #0066cc;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.1em;
            font-weight: bold;
            margin-top: 30px;
        }
        .submit-button:hover {
            background-color: #004a99;
        }
        .important-note {
            background-color: #fff3cd;
            border-left: 5px solid #ffc107;
            padding: 15px;
            margin-top: 30px;
            border-radius: 5px;
            color: #856404;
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
        <h1>Skrining Mental</h1>
        <p>Halaman ini menyediakan berbagai kuesioner skrining mental yang dapat Anda isi untuk mendapatkan penilaian awal tentang kondisi kesehatan mental Anda. Hasil skrining ini bersifat indikatif dan bukan diagnosis medis.</p>

        <h2>Pilih Jenis Skrining</h2>
        <div class="screening-option">
            <h4>Skrining Depresi (PHQ-9)</h4>
            <p>Kuesioner ini membantu mengidentifikasi gejala depresi selama dua minggu terakhir. Terdiri dari 9 pertanyaan.</p>
            <button onclick="showPHQ9()">Mulai Skrining PHQ-9</button>
        </div>
        <div class="screening-option">
            <h4>Skrining Kecemasan (GAD-7)</h4>
            <p>Kuesioner ini digunakan untuk menilai tingkat kecemasan umum selama dua minggu terakhir. Terdiri dari 7 pertanyaan.</p>
            <button onclick="showGAD7()">Mulai Skrining GAD-7</button>
        </div>
        <!-- Tambahkan pilihan skrining lain jika ada -->

        <div id="phq9-form" style="display: none;">
            <h2>Kuesioner Skrining Depresi (PHQ-9)</h2>
            <p>Selama <strong>dua minggu terakhir</strong>, seberapa sering Anda terganggu oleh masalah-masalah berikut?</p>
            <form id="phq9-questions">
                <div class="question-block">
                    <p>1. Kurang minat atau kesenangan dalam melakukan sesuatu?</p>
                    <label><input type="radio" name="q1" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="q1" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="q1" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="q1" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>2. Merasa murung, depresi, atau putus asa?</p>
                    <label><input type="radio" name="q2" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="q2" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="q2" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="q2" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>3. Sulit tidur atau terlalu banyak tidur?</p>
                    <label><input type="radio" name="q3" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="q3" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="q3" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="q3" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>4. Merasa lelah atau kurang energi?</p>
                    <label><input type="radio" name="q4" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="q4" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="q4" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="q4" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>5. Nafsu makan berkurang atau terlalu banyak makan?</p>
                    <label><input type="radio" name="q5" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="q5" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="q5" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="q5" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>6. Merasa tidak enak pada diri sendiri — atau bahwa Anda adalah seorang yang gagal atau telah mengecewakan diri sendiri atau keluarga?</p>
                    <label><input type="radio" name="q6" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="q6" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="q6" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="q6" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>7. Sulit berkonsentrasi pada sesuatu, seperti membaca koran atau menonton TV?</p>
                    <label><input type="radio" name="q7" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="q7" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="q7" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="q7" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>8. Bergerak atau berbicara sangat lambat sehingga orang lain dapat memperhatikannya. Atau sebaliknya — sangat gelisah atau resah sehingga Anda bergerak lebih dari biasanya?</p>
                    <label><input type="radio" name="q8" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="q8" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="q8" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="q8" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>9. Pikiran bahwa Anda lebih baik mati atau ingin melukai diri sendiri dengan cara tertentu?</p>
                    <label><input type="radio" name="q9" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="q9" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="q9" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="q9" value="3"> Hampir setiap hari</label>
                </div>
                <button type="submit" class="submit-button">Selesai Skrining</button>
            </form>
        </div>

        <div id="gad7-form" style="display: none;">
            <h2>Kuesioner Skrining Kecemasan (GAD-7)</h2>
            <p>Selama <strong>dua minggu terakhir</strong>, seberapa sering Anda terganggu oleh masalah-masalah berikut?</p>
            <form id="gad7-questions">
                <div class="question-block">
                    <p>1. Merasa gugup, cemas, atau tegang?</p>
                    <label><input type="radio" name="g1" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="g1" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="g1" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="g1" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>2. Tidak mampu menghentikan atau mengendalikan kekhawatiran?</p>
                    <label><input type="radio" name="g2" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="g2" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="g2" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="g2" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>3. Terlalu banyak mengkhawatirkan berbagai hal?</p>
                    <label><input type="radio" name="g3" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="g3" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="g3" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="g3" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>4. Sulit untuk bersantai?</p>
                    <label><input type="radio" name="g4" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="g4" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="g4" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="g4" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>5. Menjadi sangat gelisah sehingga sulit untuk duduk diam?</p>
                    <label><input type="radio" name="g5" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="g5" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="g5" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="g5" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>6. Mudah tersinggung atau mudah marah?</p>
                    <label><input type="radio" name="g6" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="g6" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="g6" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="g6" value="3"> Hampir setiap hari</label>
                </div>
                <div class="question-block">
                    <p>7. Merasa takut seolah-olah sesuatu yang mengerikan akan terjadi?</p>
                    <label><input type="radio" name="g7" value="0" required> Tidak sama sekali</label>
                    <label><input type="radio" name="g7" value="1"> Beberapa hari</label>
                    <label><input type="radio" name="g7" value="2"> Lebih dari separuh hari</label>
                    <label><input type="radio" name="g7" value="3"> Hampir setiap hari</label>
                </div>
                <button type="submit" class="submit-button">Selesai Skrining</button>
            </form>
        </div>

        <div class="important-note">
            <p><strong>Penting:</strong> Hasil dari skrining ini hanyalah indikasi awal dan bukan merupakan diagnosis medis. Untuk diagnosis yang akurat dan rencana perawatan yang tepat, sangat disarankan untuk berkonsultasi dengan profesional kesehatan mental.</p>
        </div>

        <a href="index.php" class="back-button">Kembali ke Beranda</a>
    </div>

    <script>
        function showPHQ9() {
            document.getElementById('phq9-form').style.display = 'block';
            document.getElementById('gad7-form').style.display = 'none';
            // Scroll to the form
            document.getElementById('phq9-form').scrollIntoView({ behavior: 'smooth' });
        }

        function showGAD7() {
            document.getElementById('gad7-form').style.display = 'block';
            document.getElementById('phq9-form').style.display = 'none';
            // Scroll to the form
            document.getElementById('gad7-form').scrollIntoView({ behavior: 'smooth' });
        }

        document.getElementById('phq9-questions').addEventListener('submit', function(event) {
            event.preventDefault();
            let score = 0;
            for (let i = 1; i <= 9; i++) {
                const selected = document.querySelector(`input[name="q${i}"]:checked`);
                if (selected) {
                    score += parseInt(selected.value);
                }
            }
            alert(`Skor PHQ-9 Anda: ${score}\n\nInterpretasi:\n0-4: Depresi minimal\n5-9: Depresi ringan\n10-14: Depresi sedang\n15-19: Depresi sedang-berat\n20-27: Depresi berat\n\nSilakan lihat halaman Hasil & Riwayat Skrining untuk detail lebih lanjut atau Konsultasi untuk bantuan profesional.`);
            // Di sini Anda bisa mengirim data ke server atau menyimpan di local storage
            // window.location.href = 'hasil-riwayat.php'; // Redirect ke halaman hasil
        });

        document.getElementById('gad7-questions').addEventListener('submit', function(event) {
            event.preventDefault();
            let score = 0;
            for (let i = 1; i <= 7; i++) {
                const selected = document.querySelector(`input[name="g${i}"]:checked`);
                if (selected) {
                    score += parseInt(selected.value);
                }
            }
            alert(`Skor GAD-7 Anda: ${score}\n\nInterpretasi:\n0-4: Kecemasan minimal\n5-9: Kecemasan ringan\n10-14: Kecemasan sedang\n15-21: Kecemasan berat\n\nSilakan lihat halaman Hasil & Riwayat Skrining untuk detail lebih lanjut atau Konsultasi untuk bantuan profesional.`);
            // Di sini Anda bisa mengirim data ke server atau menyimpan di local storage
            // window.location.href = 'hasil-riwayat.php'; // Redirect ke halaman hasil
        });
    </script>
</body>
</html>
