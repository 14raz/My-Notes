<?php
include "database/koneksi.php";

echo "Database berhasil terkoneksi";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Notes</title>
    <link rel="stylesheet" href="style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

    <!-- Background Music -->
    <div class="spotify-player">
        <iframe
            style="border-radius: 12px;"
            src="https://open.spotify.com/embed/track/04IXeEjiQ4kdS7JJF9pjxT?utm_source=generator&si=b4ed3f38e8f1450f" 
            width="100%"
            height="152"
            frameborder="0"
            allowfullscreen=""
            allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture"
            loading="lazy">
        </iframe>
            
    </div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">
            Whisper Notes
        </div>

        <ul class="menu">
            <li><a href="#">Home</a></li>
            <li><a href="#">Quotes</a></li>
            <li><a href="#">Gallery</a></li>
            <li><a href="#">About</a></li>
        </ul>

        <button class="login">
            Login
        </button>
    </nav>

    <!-- Hero -->
    <section class="hero">
        <div class="hero-text">
            <span class="badge">
                📝 My Personal Journal
            </span>

            <h1>
                Setiap Kata <br>
                Punya <br>
                Ceritanya Sendiri
            </h1>

            <p>
                Tempatku menyimpan quotes, kenangan, foto, dan lagu yang mengingatkanku pada setiap momen berharga.
            </p>

            <div class="buttons">
                <a href="quotes/tambah.php" class="btn-primary">
                    Tulis Quotes
                </a>

                <button class="btn-secondary">
                    Jelajahi Cerita
                </button>

            </div>
        </div>

        <div class="hero-image">
            <img src="foto.jpeg" alt="Finance">
        </div>

    </section>

    <section class="summary">
        <div class="summary-title">
            <span>My Collection</span>
            <h2>Semua Ceritaku</h2>
            <p>Quotes, foto, dan lagu yang menjadi bagian dari perjalanan hidupku.</p>
        </div>

        <div class="summary-container">
            <div class="summary-card">
                <i class="fa-solid fa-quote-left"></i>

                <h3>Quotes</h3>

                <h2>128</h2>
                <span>Tersimpan</span>
            </div>

            <div class="summary-card">
                <i class="fa-solid fa-image"></i>

                <h3>Photos</h3>
                <h2>57</h2>

                <span></span>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>