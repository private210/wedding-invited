<?php
$data = json_decode(file_get_contents("data/guests.json"), true);
$slug = $_GET['undangan'] ?? null;

$guest = $slug && isset($data[$slug]) ? $data[$slug] : null;
$nama = $guest['nama'] ?? 'Tamu Undangan';
$alamat = $guest['alamat'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dima & Rendi Wedding</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Carattere&family=Lora:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <style>
        body {
            background-color: #f9f9f9;
            background-image: url('assets/bg.jpg');
            background-blend-mode: overlay;
            backdrop-filter: blur(1px);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            font-family: 'Lora', serif;
        }

        .pengantin {
            font-family: 'Carattere', cursive;
        }

        #toggleMusic {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 1;
            }

            50% {
                transform: scale(1.15);
                opacity: 0.85;
            }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center text-center bg-white/60">
    <audio id="music" loop autoplay>
        <source src="assets/music.mp3" type="audio/mpeg" />
    </audio>

    <button id="toggleMusic" class="fixed top-5 right-5 w-14 h-14 bg-blue-950 hover:bg-indigo-600 text-white rounded-full shadow-lg flex items-center justify-center text-2xl transition z-50">
        <i class="fa-solid fa-music"></i>
    </button>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const audio = document.getElementById("music");
            const btn = document.getElementById("toggleMusic");
            const icon = btn.querySelector("i");

            let isMuted = false;

            audio.play().catch(() => {
                console.warn("Autoplay dicegah browser. Menunggu klik pengguna...");
            });

            btn.addEventListener("click", () => {
                if (isMuted) {
                    audio.muted = false;
                    audio.play();
                    icon.className = "fa-solid fa-music";
                    isMuted = false;
                } else {
                    audio.muted = true;
                    icon.className = "fa-solid fa-pause";
                    isMuted = true;
                }
            });

            document.body.addEventListener("click", () => {
                if (audio.paused && !audio.muted) {
                    audio.play().catch(() => {});
                }
            }, {
                once: true
            });
        });
    </script>

    <!-- Kartu utama -->
    <div class="relative w-full max-w-sm px-6 rounded-3xl flex flex-col items-center">

        <!-- Bagian atas: teks pembuka -->
        <div class="text-blue-950">
            <p class="text-lg tracking-widest uppercase">WELCOME TO</p>
            <h2 class="text-3xl font-semibold">THE WEDDING</h2>
        </div>

        <!-- Ilustrasi pengantin -->
        <img src="assets/couple.png" alt="Couple" class="w-45 mb-4" />

        <!-- Nama pengantin dengan font Carattere -->
        <h1 class="pengantin text-5xl text-blue-950 mb-1">Dima & Rendi</h1>

        <!-- Sapaan -->
        <p class="text-sm text-gray-800 mb-3">Kepada Bapak/Ibu/Saudara/i</p>

        <!-- Kartu nama tamu -->
        <div class="bg-white w-full p-3 rounded-xl shadow-md mb-4 border border-gray-200">
            <p class="font-semibold text-lg text-gray-800"><?= htmlspecialchars($nama) ?></p>
            <?php if ($alamat): ?>
                <p class="text-gray-500 italic"><?= htmlspecialchars($alamat) ?></p>
            <?php endif; ?>
        </div>

        <!-- Tombol buka undangan -->
        <a href="/dima&rendi/undangan.php?= urlencode($nama) ?>" class="flex items-center justify-center gap-2 bg-pink-500 hover:bg-pink-600 text-white px-5 py-2 rounded-full font-semibold shadow-md transition border-2">
            <span>💌</span> Buka Undangan
        </a>

    </div>
</body>

</html>