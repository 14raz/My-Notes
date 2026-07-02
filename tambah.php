<?php
include "../database/koneksi.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tulis Quotes</title>

    <link rel="stylesheet" href="../style.css">

    <link rel="preconnect" href="https://fonts.googleaplis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="form-container">
        <h1>📖 Tulis Ceritamu Hari Ini</h1>
        <p>Simpan kata-kata yang ingin selalu kamu ingat.</p>

        <form action="simpan.php" method="POST">

            <div class="input-group">
                <label>Isi Quotes</label>
                <textarea name="isi" rows="8" required></textarea>
            </div>

            <div class="row">
                <div class="input-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" required>
                </div>

                <div class="input-group">
                    <label>Kategori</label>
                    
                    <select name="kategori">
                        <option>Motivasi</option>
                        <option>Kehidupan</option>
                        <option>Cinta</option>
                        <option>Islami</option>
                        <option>Random</option>
                    </select>

                </div>
            </div>

            <button type="submit" class="save-btn">
                Simpan Quotes
            </button>

            <a href="../index.php" class="back-btn">
                ← Kembali ke Home
            </a>

        </form>
        
    </div>
</body>
</head>
</html>