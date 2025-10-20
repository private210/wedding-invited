<?php
// Mengambil nama tamu dari parameter URL
$nama = htmlspecialchars($_GET['undangan'] ?? 'Tamu Undangan');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dima & Rendi Wedding</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&family=Great+Vibes&family=Cormorant+Garamond:wght@400;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        body {
            font-family: 'Cormorant Garamond', serif;
            /* Background dengan image - TANPA blur berlebihan */
            background-image:
                linear-gradient(135deg, rgba(31, 48, 125, 0.75) 0%, rgba(10, 6, 75, 0.75) 100%),
                url('assets/bg2.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* HAPUS backdrop blur untuk body */
        body::before {
            display: none;
        }

        /* Section dengan background semi-transparan TANPA blur */
        section,
        header,
        footer {
            position: relative;
            background: rgba(255, 255, 255, 0.90);
            /* backdrop-filter: DIHAPUS */
        }

        /* Section gelap dengan transparansi ringan */
        .section-dark {
            background: rgba(30, 40, 88, 0.85) !important;
            color: white;
        }

        /* Section putih dengan transparansi minimal */
        .section-white {
            background: rgba(255, 255, 255, 0.92) !important;
        }

        /* Header dengan background solid */
        header {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Footer dengan background solid */
        footer {
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Main container tanpa background tambahan */
        .main-container {
            background: transparent;
        }

        /* Card dengan background solid untuk readability */
        .card-blur {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* Card gelap dengan background solid */
        .card-blur-dark {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .font-great-vibes {
            font-family: 'Great Vibes', cursive;
        }

        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .font-Lora {
            font-family: 'Lora', serif;
        }

        /* Scroll Progress Bar */
        #scrollProgress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 4px;
            background: linear-gradient(90deg, #112065ff, #28169eff);
            z-index: 9999;
            transition: width 0.1s ease;
        }

        /* Loading Screen */
        #loadingScreen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0f1f63ff 0%, #2f0a96ff 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        #loadingScreen.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .loader {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            border-top: 4px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Floating Hearts */
        .heart {
            position: fixed;
            bottom: -50px;
            color: rgba(255, 105, 180, 0.6);
            font-size: 20px;
            animation: float-up 6s linear infinite;
            z-index: 1;
            pointer-events: none;
        }

        @keyframes float-up {
            0% {
                bottom: -50px;
                opacity: 1;
                transform: translateX(0) rotate(0deg);
            }

            100% {
                bottom: 120vh;
                opacity: 0;
                transform: translateX(100px) rotate(360deg);
            }
        }

        /* Fade In Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-in-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .fade-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .fade-in-right {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .fade-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .scale-in {
            opacity: 0;
            transform: scale(0.8);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .scale-in.visible {
            opacity: 1;
            transform: scale(1);
        }

        /* Photo Frame with Animation */
        .photo-frame {
            border: 3px solid #050967ff;
            padding: 4px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 4px 15px rgba(40, 3, 121, 0.3);
            position: relative;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .photo-frame:hover {
            transform: scale(1.05) rotate(2deg);
        }

        .photo-frame::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% {
                transform: rotate(0deg) translateX(-100%);
            }

            100% {
                transform: rotate(0deg) translateX(100%);
            }
        }

        /* Card Hover Effects */
        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        /* Stat Card Animation */
        .stat-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.05);
        }

        /* Countdown Timer */
        .countdown-item {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .countdown-item:hover {
            transform: scale(1.1);
        }

        /* Gallery Hover Effect */
        .gallery-item {
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .gallery-item:hover {
            transform: scale(1.05);
            z-index: 10;
        }

        .gallery-item img {
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(7, 20, 79, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        /* Lightbox */
        #lightbox {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(8, 13, 111, 0.9);
            backdrop-filter: blur(10px);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        #lightbox.active {
            display: flex;
        }

        #lightbox img {
            max-width: 90%;
            max-height: 90%;
            object-fit: contain;
            animation: zoomIn 0.3s ease;
        }

        @keyframes zoomIn {
            from {
                transform: scale(0.5);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Toast Animation */
        .toast {
            position: fixed;
            bottom: 100px;
            right: 20px;
            background: #050258ff;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
            animation: bounce 0.5s ease;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Pulse Animation for Music Button */
        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(14, 2, 105, 0.7);
            }

            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(139, 92, 246, 0);
            }
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Stagger Animation for Cards */
        .stagger-item {
            animation: fadeInUp 0.6s ease forwards;
            opacity: 0;
        }

        .stagger-item:nth-child(1) {
            animation-delay: 0.1s;
        }

        .stagger-item:nth-child(2) {
            animation-delay: 0.2s;
        }

        .stagger-item:nth-child(3) {
            animation-delay: 0.3s;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (min-width: 768px) {
            .main-container {
                max-width: 100%;
            }
        }

        @media (min-width: 1024px) {
            .main-container {
                max-width: 100%;
            }
        }

        /* OPTIONAL: Jika ingin background lebih terlihat, kurangi opacity overlay */
        @media (min-width: 768px) {
            body {
                background-image:
                    linear-gradient(135deg, rgba(31, 48, 125, 0.65) 0%, rgba(10, 6, 75, 0.65) 100%),
                    url('assets/bg2.png');
            }
        }
    </style>
</head>

<body>
    <!-- Scroll Progress Bar -->
    <div id="scrollProgress"></div>

    <!-- Loading Screen -->
    <div id="loadingScreen">
        <div class="text-center text-white">
            <div class="loader mx-auto mb-4"></div>
            <p class="text-xl font-great-vibes">Loading...</p>
        </div>
    </div>

    <!-- Floating Hearts -->
    <div id="heartsContainer"></div>

    <!-- Lightbox -->
    <div id="lightbox" onclick="closeLightbox()">
        <button class="absolute top-4 left-4 text-white text-4xl" onclick="closeLightbox()">&times;</button>
        <img id="lightboxImg" src="" alt="">
    </div>

    <!-- Audio Background -->
    <audio id="music" loop>
        <source src="assets/music.mp3" type="audio/mpeg" />
    </audio>

    <!-- Tombol Musik -->
    <button id="toggleMusic" class="fixed bottom-4 right-2 z-50 w-12 h-12 bg-blue-950 hover:bg-blue-700 text-white rounded-full shadow-lg flex items-center justify-center text-xl transition pulse">
        <i class="fa-solid fa-music"></i>
    </button>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <!-- MAIN CONTENT -->
    <div class="main-container w-full">

        <!-- HEADER -->
        <header class="text-center py-12 md:py-20 px-4 md:px-8">
            <p class="text-4xl md:text-4xl text-blue-900 mb-2 fade-in font-bold">Assalamualaikum Wr. Wb.</p>
            <p class="max-w-3xl mx-auto font-Lora  md:text-lg mt-6 leading-relaxed px-4 fade-in">
                Dengan memohon rahmat dan ridho Allah SWT, tanpa mengurangi rasa hormat, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.
            </p>

            <!-- Pengantin -->
            <div class="flex flex-col lg:flex-row items-center justify-center gap-8 lg:gap-16 mt-12 md:mt-16 max-w-5xl mx-auto">

                <!-- Pengantin Wanita -->
                <div class="text-center flex-1 fade-in-right">
                    <div class="photo-frame mx-auto w-40 h-40 md:w-48 md:h-48">
                        <img src="assets/bride.jpg" alt="Dima" class="w-full h-full object-cover rounded-full">
                    </div>
                    <h3 class="font-great-vibes text-3xl font-bold md:text-5xl mt-6 text-blue-900">Dima Wahyu Nurkasari</h3>
                    <p class="text-sm font-Lora  md:text-base mt-2">Putri dari Bapak Setiyadi & Ibu Maerah</p>
                    <a href="https://www.instagram.com/dek_dima01?igsh=dnBzcHlhb2JienRj" target="_blank" class="inline-block mt-3 bg-blue-900 text-white px-4 py-2 text-sm rounded-full hover:bg-blue-950 transition hover:scale-105">
                        <i class="fab fa-instagram"></i> Instagram
                    </a>
                </div>
                <div class=" text-6xl md:text-8xl  my-4 lg:my-0 scale-in">❤️</div>
                <!-- Pengantin Pria -->
                <div class="text-center flex-1 fade-in-left">
                    <div class="photo-frame mx-auto w-40 h-40 md:w-48 md:h-48">
                        <img src="assets/groom.jpg" alt="Rendi" class="w-full h-full object-cover rounded-full">
                    </div>
                    <h3 class="font-great-vibes text-3xl font-bold md:text-5xl mt-6 text-blue-900">Rendi Dwi Saputra</h3>
                    <p class="text-sm font-Lora md:text-base mt-2 ">Putra dari Bapak Gimun & Ibu Jaerah</p>
                    <a href="https://www.instagram.com/mas_rhen07?utm_source=qr&igsh=cjd1aW4yaHQxZWQ1" target="_blank" class="inline-block mt-3 bg-blue-900 text-white px-4 py-2 text-sm rounded-full hover:bg-blue-950 transition hover:scale-105">
                        <i class="fab fa-instagram"></i> Instagram
                    </a>
                </div>

            </div>

            <!-- Ayat Al-Quran -->
            <div class="max-w-3xl mx-auto mt-12 md:mt-16 px-4 fade-in">
                <div class="bg-white/80 backdrop-blur-sm p-6 md:p-8 rounded-2xl shadow-lg border border-purple-100 hover:shadow-2xl transition-shadow duration-300">
                    <p class="text-sm md:text-base font-semibold italic text-gray-700 leading-relaxed">
                        "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu isteri-isteri dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya diantaramu rasa kasih dan sayang."
                    </p>
                    <p class="mt-3 font-bold text-blue-900">(QS. Ar-Rum: 21)</p>
                </div>
            </div>
        </header>

        <!-- COUNTDOWN -->
        <section class="py-12 md:py-16 px-4 md:px-8 section-dark text-white fade-in">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="font-playfair font-bold text-3xl md:text-4xl mb-8">Menuju Hari Bahagia</h2>
                <div class="grid grid-cols-4 gap-3 md:gap-6 font-Lora" id="countdown">
                    <div class="countdown-item">
                        <div class="text-3xl md:text-5xl font-bold text-blue-900" id="days">00</div>
                        <div class="text-xs md:text-sm text-gray-600 mt-2">Hari</div>
                    </div>
                    <div class="countdown-item">
                        <div class="text-3xl md:text-5xl font-bold text-blue-900" id="hours">00</div>
                        <div class="text-xs md:text-sm text-gray-600 mt-2">Jam</div>
                    </div>
                    <div class="countdown-item">
                        <div class="text-3xl md:text-5xl font-bold text-blue-900" id="minutes">00</div>
                        <div class="text-xs md:text-sm text-gray-600 mt-2">Menit</div>
                    </div>
                    <div class="countdown-item">
                        <div class="text-3xl md:text-5xl font-bold text-blue-900" id="seconds">00</div>
                        <div class="text-xs md:text-sm text-gray-600 mt-2">Detik</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SAVE THE DATE -->
        <section class="py-12 md:py-20 px-4 md:px-8 section-white">
            <div class="max-w-7xl mx-auto">
                <h2 class="font-playfair font-bold text-3xl md:text-4xl text-center text-blue-900 mb-3 fade-in">SAVE THE DATE</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-blue-400 to-blue-600 mx-auto mb-12"></div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 font-Lora">
                    <!-- Akad Nikah -->
                    <div class="bg-gradient-to-br from-purple-50 to-white p-6 md:p-8 rounded-2xl card-shadow border border-purple-100 text-center card-hover stagger-item">
                        <div class="w-16 h-16 bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-ring text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold text-blue-900 mb-2">Akad Nikah</h3>
                        <p class="font-bold text-lg md:text-xl text-blue-900 mt-3">Jumat, 21 November 2025</p>
                        <p class="text-base md:text-lg text-black-600">Ds. Banjarejo Rt.06 Rw.02</p>
                        <p class="text-base md:text-lg text-black-600">Kec. Barat, Kab. Magetan</p>
                        <a href="https://maps.google.com" target="_blank" class="inline-block mt-4 bg-blue-900 text-white px-4 py-2 text-sm rounded-full hover:bg-blue-700 transition hover:scale-105">
                            <i class="fas fa-map-marker-alt"></i> Lihat Lokasi
                        </a>
                    </div>

                    <!-- Resepsi -->
                    <div class="bg-gradient-to-br from-purple-50 to-white p-6 md:p-8 rounded-2xl card-shadow border border-purple-100 text-center card-hover stagger-item">
                        <div class="w-16 h-16 bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-glass-cheers text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold text-blue-900 mb-2">Resepsi Pernikahan</h3>
                        <p class="font-bold text-lg md:text-xl text-blue-900 mt-3">Sabtu, 22 November 2025</p>
                        <p class="text-base md:text-lg text-black-600 mt-1">Pukul 10:00 WIB - Selesai</p>
                        <div class="mt-4 pt-4 border-t border-blue-200">
                            <p class="text-base md:text-lg text-black-600">Ds. Banjarejo Rt.06 Rw.02</p>
                            <p class="text-base md:text-lg text-black-600">Kec. Barat, Kab. Magetan</p>
                        </div>
                        <a href="https://maps.google.com" target="_blank" class="inline-block mt-4 bg-blue-900 text-white px-4 py-2 text-sm rounded-full hover:bg-blue-700 transition hover:scale-105">
                            <i class="fas fa-map-marker-alt"></i> Lihat Lokasi
                        </a>
                    </div>

                    <!-- Walimatul Mantu -->
                    <div class="bg-gradient-to-br from-purple-50 to-white p-6 md:p-8 rounded-2xl card-shadow border border-purple-100 text-center card-hover stagger-item md:col-span-2 lg:col-span-1">
                        <div class="w-16 h-16 bg-blue-900 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-heart text-white text-2xl"></i>
                        </div>
                        <h3 class="text-xl md:text-2xl font-bold text-blue-900 mb-2">Ngunduh Mantu</h3>
                        <p class="font-bold text-lg md:text-xl text-blue-900 mt-3">Minggu, 23 November 2025</p>
                        <p class="text-base md:text-lg text-black-600 mt-1">Pukul 10:00 WIB - Selesai</p>
                        <div class="mt-4 pt-4 border-t border-blue-200">
                            <p class="text-base md:text-lg text-black-600">Dsn. Playangan Rt.04 Rw.08 Ds. Krowe</p>
                            <p class="text-base md:text-lg text-black-600">Kec. Lembeyan, Kab. Magetan</p>
                        </div>
                        <a href="https://maps.google.com" target="_blank" class="inline-block mt-4 bg-blue-900 text-white px-4 py-2 text-sm rounded-full hover:bg-blue-700 transition hover:scale-105">
                            <i class="fas fa-map-marker-alt"></i> Lihat Lokasi
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- GALLERY -->
        <section class="py-12 md:py-20 px-4 md:px-8 section-dark text-white">
            <div class="max-w-7xl mx-auto">
                <h2 class="font-playfair font-bold text-3xl md:text-4xl text-center mb-3 fade-in">OUR GALLERY</h2>
                <p class="text-center text-purple-200 mb-12 fade-in">Sebuah Memori Indah Menuju Hari Istimewa Kami</p>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 md:gap-4">
                    <div class="gallery-item rounded-xl shadow-lg overflow-hidden" onclick="openLightbox('assets/gallery1.jpg')">
                        <img src="assets/gallery1.jpg" class="aspect-square object-cover w-full" alt="Gallery 1">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus text-white text-3xl"></i>
                        </div>
                    </div>
                    <div class="gallery-item rounded-xl shadow-lg overflow-hidden" onclick="openLightbox('assets/gallery2.jpg')">
                        <img src="assets/gallery2.jpg" class="aspect-square object-cover w-full" alt="Gallery 2">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus text-white text-3xl"></i>
                        </div>
                    </div>
                    <div class="gallery-item rounded-xl shadow-lg overflow-hidden" onclick="openLightbox('assets/gallery3.jpg')">
                        <img src="assets/gallery3.jpg" class="aspect-square object-cover w-full" alt="Gallery 3">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus text-white text-3xl"></i>
                        </div>
                    </div>
                    <div class="gallery-item rounded-xl shadow-lg overflow-hidden" onclick="openLightbox('assets/gallery4.jpg')">
                        <img src="assets/gallery4.jpg" class="aspect-square object-cover w-full" alt="Gallery 4">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus text-white text-3xl"></i>
                        </div>
                    </div>
                    <div class="gallery-item rounded-xl shadow-lg overflow-hidden" onclick="openLightbox('assets/gallery5.jpg')">
                        <img src="assets/gallery5.jpg" class="aspect-square object-cover w-full" alt="Gallery 5">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus text-white text-3xl"></i>
                        </div>
                    </div>
                    <div class="gallery-item rounded-xl shadow-lg overflow-hidden" onclick="openLightbox('assets/gallery6.jpg')">
                        <img src="assets/gallery6.jpg" class="aspect-square object-cover w-full" alt="Gallery 6">
                        <div class="gallery-overlay">
                            <i class="fas fa-search-plus text-white text-3xl"></i>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- RESERVASI & STATISTIK -->
        <section class="py-12 md:py-20 px-4 md:px-8 section-white">
            <div class="max-w-7xl mx-auto">
                <h2 class="font-playfair font-bold text-3xl md:text-4xl text-center text-blue-900 mb-3 fade-in">Reservasi Kehadiran</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-blue-400 to-blue-600 mx-auto mb-12"></div>

                <!-- Statistik Kehadiran -->
                <div class="grid grid-cols-3 gap-4 md:gap-6 max-w-3xl mx-auto mb-12 font-Lora">
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 md:p-6 rounded-xl text-center stat-card border-2 border-blue-200">
                        <div class="text-3xl md:text-5xl font-bold text-blue-600" id="statTotal">0</div>
                        <p class="text-sm md:text-base text-blue-700 mt-2 font-semibold">Total Tamu</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 md:p-6 rounded-xl text-center stat-card border-2 border-green-200">
                        <div class="text-3xl md:text-5xl font-bold text-green-600" id="statHadir">0</div>
                        <p class="text-sm md:text-base text-green-700 mt-2 font-semibold">Hadir</p>
                    </div>
                    <div class="bg-gradient-to-br from-red-50 to-red-100 p-4 md:p-6 rounded-xl text-center stat-card border-2 border-red-200">
                        <div class="text-3xl md:text-5xl font-bold text-red-600" id="statTidak">0</div>
                        <p class="text-sm md:text-base text-red-700 mt-2 font-semibold">Tidak Hadir</p>
                    </div>
                </div>

                <!-- Form & Daftar Ucapan -->
                <div class="grid lg:grid-cols-2 gap-8 text-left">
                    <!-- Form Buku Tamu -->
                    <div class="bg-gradient-to-br from-purple-50 to-white p-6 md:p-8 rounded-2xl card-shadow border border-purple-100 fade-in-left">
                        <h3 class="font-bold text-xl md:text-2xl mb-6 text-blue-900 text-center">
                            <i class="fas fa-book-open text-blue-600 mr-2"></i>Buku Tamu
                        </h3>
                        <form id="formRSVP">
                            <div class="mb-5">
                                <label for="nama" class="block text-sm md:text-base font-semibold mb-2 text-gray-700">Nama Anda</label>
                                <input type="text" id="nama" value="<?= $nama ?>" class="w-full p-3 md:p-4 border-2 border-blue-200 rounded-xl bg-white focus:border-blue-500 focus:outline-none transition" required>
                            </div>
                            <div class="mb-5">
                                <label class="block text-sm md:text-base font-semibold mb-3 text-gray-700">Konfirmasi Kehadiran</label>
                                <div class="space-y-2">
                                    <label class="flex items-center gap-3 p-3 border-2 border-blue-200 rounded-xl cursor-pointer hover:bg-blue-50 transition">
                                        <input type="radio" name="kehadiran" value="hadir" class="w-5 h-5 text-blue-600" required>
                                        <span class="text-sm md:text-base text-gray-700"><i class="fas fa-check-circle text-green-600 mr-2"></i>Hadir</span>
                                    </label>
                                    <label class="flex items-center gap-3 p-3 border-2 border-blue-200 rounded-xl cursor-pointer hover:bg-blue-50 transition">
                                        <input type="radio" name="kehadiran" value="tidak" class="w-5 h-5 text-blue-600">
                                        <span class="text-sm md:text-base text-gray-700"><i class="fas fa-times-circle text-red-600 mr-2"></i>Tidak Hadir</span>
                                    </label>
                                </div>
                            </div>
                            <div class="mb-5">
                                <label for="ucapan" class="block text-sm md:text-base font-semibold mb-2 text-gray-700">Ucapan & Doa</label>
                                <textarea id="ucapan" rows="4" placeholder="Tulis ucapan dan doa terbaik untuk kami..." class="w-full p-3 md:p-4 border-2 border-blue-200 rounded-xl bg-white focus:border-blue-500 focus:outline-none transition" required></textarea>
                            </div>
                            <button type="submit" class="w-full bg-gradient-to-r from-blue-800 to-blue-900 text-white px-6 py-3 md:py-4 rounded-xl hover:from-blue-700 hover:to-blue-800 transition font-semibold text-base md:text-lg shadow-lg hover:scale-105">
                                <i class="fas fa-paper-plane mr-2"></i>Kirim Ucapan
                            </button>
                        </form>
                    </div>

                    <!-- Daftar Ucapan -->
                    <div class="bg-gradient-to-br from-blue-50 to-white p-6 md:p-8 rounded-2xl card-shadow border border-blue-100 fade-in-right">
                        <h3 class="font-bold text-xl md:text-2xl mb-6 text-blue-900 text-center">
                            <i class="fas fa-comments text-blue-600 mr-2"></i>Daftar Ucapan (<span id="totalUcapan">0</span>)
                        </h3>
                        <div id="daftarUcapan" class="space-y-4 max-h-[500px] md:max-h-[600px] overflow-y-auto pr-2">
                            <div class="text-center text-gray-500 py-8">
                                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                                <p>Belum ada ucapan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- WEDDING GIFT -->
        <section class="py-12 md:py-20 px-4 md:px-8 section-dark text-white">
            <div class="max-w-7xl mx-auto">
                <h2 class="font-playfair font-bold text-3xl md:text-4xl text-center mb-3 fade-in">WEDDING GIFT</h2>
                <p class="text-center text-purple-200 max-w-2xl mx-auto mb-12 px-4 fade-in">
                    Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Namun jika memberi adalah ungkapan tanda kasih, Anda dapat memberi kado secara cashless.
                </p>

                <!-- Untuk Undangan Anak -->
                <div class="mb-12">
                    <h3 class="font-bold text-2xl md:text-2xl text-center mb-6 text-blue-200">Untuk Undangan Anak</h3>
                    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                        <div class="bg-white text-gray-800 p-6 rounded-2xl text-center card-shadow card-hover">
                            <img src="assets/logo-dana.png" alt="DANA" class="w-16 mx-auto mb-3">
                            <p class="font-Lora text-base md:text-xl mb-1" id="dana">Dana</p>
                            <p class="font-bold font-Lora text-lg md:text-xl mb-1" id="dana">085785155294</p>
                            <p class="text-sm text-gray-600">a.n Dima Wahyu N</p>
                            <button onclick="copyToClipboard('dana')" class="mt-4 bg-blue-800 text-white px-4 py-2 rounded-full hover:bg-blue-900 transition text-sm hover:scale-105">
                                <i class="fas fa-copy mr-1"></i>Salin Nomor
                            </button>
                        </div>
                        <div class="bg-white text-gray-800 p-6 rounded-2xl text-center card-shadow card-hover">
                            <img src="assets/logo-bri.png" alt="BRI" class="w-20 mx-auto mb-3">
                            <p class="font-Lora text-base md:text-xl mb-1" id="bri">Bank BRI</p>
                            <p class="font-bold font-Lora text-lg md:text-xl mb-1" id="bri">3876 0103 5224 536</p>
                            <p class="text-sm text-gray-600">a.n Dima Wahyu N</p>
                            <button onclick="copyToClipboard('bri')" class="mt-4 bg-blue-800 text-white px-4 py-2 rounded-full hover:bg-blue-900 transition text-sm hover:scale-105">
                                <i class="fas fa-copy mr-1"></i>Salin Nomor
                            </button>
                        </div>
                        <div class="bg-white text-gray-800 p-6 rounded-2xl text-center card-shadow card-hover sm:col-span-2 lg:col-span-1">
                            <img src="assets/logo-mandiri.png" alt="Mandiri" class="h-8 mx-auto mb-8">
                            <p class="font-Lora text-base md:text-xl mb-1" id="mandiri">Bank Mandiri</p>
                            <p class="font-bold font-Lora text-lg md:text-xl mb-1" id="bca">1710015597548</p>
                            <p class="text-sm text-gray-600">a.n Rendi Dwi S</p>
                            <button onclick="copyToClipboard('bca')" class="mt-4 bg-blue-800 text-white px-4 py-2 rounded-full hover:bg-blue-900 transition text-sm hover:scale-105">
                                <i class="fas fa-copy mr-1"></i>Salin Nomor
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Untuk Undangan Orang Tua -->
                <div>
                    <h3 class="font-bold text-2xl md:text-2xl text-center mb-6 text-blue-200">Untuk Undangan Orang Tua</h3>
                    <div class="grid sm:grid-cols-2 gap-4 md:gap-6 max-w-2xl mx-auto">
                        <div class="bg-white text-gray-800 p-6 rounded-2xl text-center card-shadow card-hover">
                            <img src="assets/logo-bni.png" alt="BNI" class="h-20 mx-auto mb-3">
                            <p class="font-Lora text-base md:text-xl mb-1" id="bni">Bank BNI</p>
                            <p class="font-bold font-Lora text-lg md:text-xl mb-1" id="bni">0821266446</p>
                            <p class="text-sm text-gray-600">a.n Ibu Maerah</p>
                            <button onclick="copyToClipboard('bni')" class="mt-4 bg-blue-800 text-white px-4 py-2 rounded-full hover:bg-blue-900 transition text-sm hover:scale-105">
                                <i class="fas fa-copy mr-1"></i>Salin Nomor
                            </button>
                        </div>
                        <div class="bg-white text-gray-800 p-6 rounded-2xl text-center card-shadow card-hover">
                            <img src="assets/logo-jatim.png" alt="Bank Jatim" class="h-20 mx-auto mb-3">
                            <p class="font-Lora text-base md:text-xl mb-1" id="jatim">Bank Jatim</p>
                            <p class="font-bold font-Lora text-lg md:text-xl mb-1" id="jatim">0302424471</p>
                            <p class="text-sm text-gray-600">a.n Ibu Maerah</p>
                            <button onclick="copyToClipboard('jatim')" class="mt-4 bg-blue-800 text-white px-4 py-2 rounded-full hover:bg-blue-900 transition text-sm hover:scale-105">
                                <i class="fas fa-copy mr-1"></i>Salin Nomor
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="text-center py-12 md:py-16 px-4 md:px-8 fade-in">
            <div class="max-w-3xl mx-auto">
                <p class="text-base md:text-lg text-black-700 leading-relaxed">
                    Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kami.
                </p>
                <p class="mt-6 text-base md:text-lg text-black-700">
                    Atas kehadiran dan doa restunya, kami ucapkan terima kasih.
                </p>
                <p class="italic text-xl font-bold md:text-2xl mt-8 text-blue-800">Wassalamu'alaikum Wr. Wb.</p>
                <div class="font-great-vibes text-5xl md:text-6xl mt-8 text-blue-900">Dima & Rendi</div>
                <p class="text-sm text-blue-900 mt-8">© 2025 Dima & Rendi Wedding | Created by <a href="https://tiktok.com/@ardiandp1082" target="_blank" class="underline text-blue-900">ArdiansCorp.</a></p>
            </div>
        </footer>

    </div>

    <script>
        // ============================================
        // LOADING SCREEN
        // ============================================
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.getElementById('loadingScreen').classList.add('hidden');
            }, 1500);
        });

        // ============================================
        // SCROLL PROGRESS BAR
        // ============================================
        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const scrollPercent = (scrollTop / scrollHeight) * 100;
            document.getElementById('scrollProgress').style.width = scrollPercent + '%';
        });

        // ============================================
        // FLOATING HEARTS
        // ============================================
        function createHeart() {
            const heart = document.createElement('div');
            heart.className = 'heart';
            heart.innerHTML = '💖';
            heart.style.left = Math.random() * 100 + '%';
            heart.style.animationDuration = (Math.random() * 3 + 3) + 's';
            document.getElementById('heartsContainer').appendChild(heart);

            setTimeout(() => {
                heart.remove();
            }, 6000);
        }

        setInterval(createHeart, 600);

        // ============================================
        // INTERSECTION OBSERVER FOR ANIMATIONS
        // ============================================
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.fade-in, .fade-in-left, .fade-in-right, .scale-in').forEach(el => {
            observer.observe(el);
        });

        // ============================================
        // COUNTDOWN TIMER
        // ============================================
        const weddingDate = new Date('2025-11-22T10:00:00').getTime();

        function updateCountdown() {
            const now = new Date().getTime();
            const distance = weddingDate - now;

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById('days').textContent = String(days).padStart(2, '0');
            document.getElementById('hours').textContent = String(hours).padStart(2, '0');
            document.getElementById('minutes').textContent = String(minutes).padStart(2, '0');
            document.getElementById('seconds').textContent = String(seconds).padStart(2, '0');

            if (distance < 0) {
                document.getElementById('countdown').innerHTML = '<p class="text-2xl">Hari Bahagia Telah Tiba! 🎉</p>';
            }
        }

        setInterval(updateCountdown, 1000);
        updateCountdown();

        // ============================================
        // GALLERY LIGHTBOX
        // ============================================
        function openLightbox(src) {
            document.getElementById('lightboxImg').src = src;
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close lightbox with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLightbox();
            }
        });

        // ============================================
        // MUSIC CONTROL
        // ============================================
        document.addEventListener('DOMContentLoaded', function() {
            loadRSVP();
            setupMusicControl();
        });

        function setupMusicControl() {
            const audio = document.getElementById('music');
            const btn = document.getElementById('toggleMusic');
            const icon = btn.querySelector('i');
            let isPlaying = false;

            // Try autoplay
            audio.play().then(() => {
                isPlaying = true;
            }).catch(() => {
                console.log('Autoplay prevented');
                icon.className = 'fa-solid fa-pause';
            });

            btn.addEventListener('click', function() {
                if (isPlaying) {
                    audio.pause();
                    icon.className = 'fa-solid fa-pause';
                    btn.classList.remove('pulse');
                    isPlaying = false;
                } else {
                    audio.play();
                    icon.className = 'fa-solid fa-music';
                    btn.classList.add('pulse');
                    isPlaying = true;
                }
            });

            // Play on first user interaction
            document.body.addEventListener('click', function() {
                if (!isPlaying) {
                    audio.play().then(() => {
                        isPlaying = true;
                        icon.className = 'fa-solid fa-music';
                        btn.classList.add('pulse');
                    });
                }
            }, {
                once: true
            });
        }

        // ============================================
        // RSVP FUNCTIONS
        // ============================================
        function loadRSVP() {
            fetch('api/get_rsvp.php')
                .then(response => response.json())
                .then(data => {
                    updateStatistics(data);
                    renderUcapan(data.ucapan || []);
                })
                .catch(error => {
                    console.error('Error loading RSVP:', error);
                });
        }

        // FUNGSI DIPERBAIKI: Menghitung total tamu otomatis
        function updateStatistics(data) {
            const hadir = data.stats.hadir || 0;
            const tidak = data.stats.tidak || 0;
            const total = hadir + tidak; // Hitung total otomatis

            // Update semua statistik dengan animasi
            animateNumber('statTotal', total); // Total Tamu
            animateNumber('statHadir', hadir); // Yang Hadir
            animateNumber('statTidak', tidak); // Tidak Hadir
        }

        function animateNumber(elementId, target) {
            const element = document.getElementById(elementId);
            if (!element) {
                console.error(`Element with id "${elementId}" not found`);
                return;
            }

            const start = parseInt(element.textContent) || 0;
            const duration = 1000;
            const increment = (target - start) / (duration / 16);
            let current = start;

            const timer = setInterval(() => {
                current += increment;
                if ((increment > 0 && current >= target) || (increment < 0 && current <= target)) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.round(current);
                }
            }, 16);
        }

        function renderUcapan(ucapanList) {
            const container = document.getElementById('daftarUcapan');
            const totalUcapan = document.getElementById('totalUcapan');

            if (totalUcapan) {
                totalUcapan.textContent = ucapanList.length;
            }

            if (ucapanList.length === 0) {
                container.innerHTML = `
            <div class="text-center text-gray-500 py-8">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                <p>Belum ada ucapan</p>
            </div>
        `;
                return;
            }

            container.innerHTML = ucapanList.map(item => {
                const statusConfig = {
                    hadir: {
                        color: 'green',
                        icon: 'check-circle',
                        text: 'Hadir'
                    },
                    tidak: {
                        color: 'red',
                        icon: 'times-circle',
                        text: 'Tidak Hadir'
                    },
                };

                const status = statusConfig[item.kehadiran];

                return `
            <div class="bg-white p-4 md:p-5 rounded-xl border-2 border-purple-100 hover:shadow-lg transition-all duration-300 hover:scale-105" style="animation: fadeInUp 0.5s ease forwards;">
                <div class="flex items-start justify-between mb-2">
                    <p class="font-bold text-base md:text-lg text-blue-900">${escapeHtml(item.nama)}</p>
                    <span class="text-xs px-3 py-1 rounded-full bg-${status.color}-100 text-${status.color}-700 font-semibold">
                        <i class="fas fa-${status.icon}"></i> ${status.text}
                    </span>
                </div>
                <p class="text-sm md:text-base text-gray-700 italic leading-relaxed">"${escapeHtml(item.ucapan)}"</p>
                <p class="text-xs text-gray-400 mt-2">
                    <i class="far fa-clock mr-1"></i>${item.tanggal || 'Baru saja'}
                </p>
            </div>
        `;
            }).join('');
        }

        // Helper function untuk escape HTML
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // ============================================
        // FORM SUBMIT WITH CONFETTI
        // ============================================
        document.getElementById('formRSVP').addEventListener('submit', function(e) {
            e.preventDefault();

            const nama = document.getElementById('nama').value.trim();
            const ucapan = document.getElementById('ucapan').value.trim();
            const kehadiran = document.querySelector('input[name="kehadiran"]:checked')?.value;

            if (!nama || !ucapan || !kehadiran) {
                showToast("Mohon lengkapi semua data!", "error");
                return;
            }

            const formData = new FormData();
            formData.append('nama', nama);
            formData.append('ucapan', ucapan);
            formData.append('kehadiran', kehadiran);

            fetch('api/save_rsvp.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Confetti celebration!
                        if (typeof confetti !== 'undefined') {
                            confetti({
                                particleCount: 100,
                                spread: 70,
                                origin: {
                                    y: 0.6
                                }
                            });
                        }

                        showToast("Terima kasih! Ucapan Anda berhasil dikirim 🎉");

                        // Reset form
                        document.getElementById('ucapan').value = '';
                        const checkedRadio = document.querySelector('input[name="kehadiran"]:checked');
                        if (checkedRadio) {
                            checkedRadio.checked = false;
                        }

                        // Reload data untuk update statistik
                        loadRSVP();

                        // Scroll ke atas daftar ucapan
                        const daftarUcapan = document.getElementById('daftarUcapan');
                        if (daftarUcapan) {
                            daftarUcapan.scrollTop = 0;
                        }
                    } else {
                        showToast("Gagal mengirim ucapan. Silakan coba lagi.", "error");
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast("Terjadi kesalahan. Silakan coba lagi.", "error");
                });
        });

        // Load RSVP saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            loadRSVP();
        });

        // ============================================
        // COPY TO CLIPBOARD
        // ============================================
        function copyToClipboard(elementId) {
            const textToCopy = document.getElementById(elementId).innerText;
            navigator.clipboard.writeText(textToCopy).then(() => {
                showToast("✅ Nomor rekening berhasil disalin!");
            }).catch(err => {
                console.error('Gagal menyalin: ', err);
                showToast("Nomor rekening: " + textToCopy);
            });
        }

        // ============================================
        // TOAST NOTIFICATION
        // ============================================
        function showToast(message, type = "success") {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.style.background = type === "error" ? "#ef4444" : "#10b981";
            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // ============================================
        // ESCAPE HTML
        // ============================================
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>

</html>