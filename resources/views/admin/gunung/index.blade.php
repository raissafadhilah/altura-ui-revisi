<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda Gunung</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-white">

<!-- ================= NAVBAR ================= -->
<nav class="fixed top-0 left-0 w-full z-50 bg-transparent backdrop-blur-md">
    <div class="max-w-7xl mx-auto px-8 py-4 flex justify-between items-center">

        <!-- Logo -->
        <div class="text-white font-bold text-2xl tracking-wide flex items-center gap-2">
            <span class="text-3xl">△</span>
            Altura
        </div>

        <!-- Menu tengah -->
        <ul class="flex items-center space-x-10 text-white font-semibold">
            <li><a href="#" class="hover:text-gray-200 transition">Gunung</a></li>
            <li><a href="#" class="hover:text-gray-200 transition">Artikel</a></li>
            <li><a href="#" class="hover:text-gray-200 transition">Komunitas</a></li>
        </ul>

        <!-- Tombol Komunitas -->
        <a href="#"
           class="px-5 py-2 bg-white/20 text-white rounded-xl backdrop-blur-lg hover:bg-white/30 transition font-medium">
           Ikuti Komunitas
        </a>
    </div>
</nav>

<!-- SPACER NAVBAR -->
<div class="h-24"></div>

<!-- ================= HERO SECTION ================= -->
<section class="relative w-full h-[620px] rounded-b-[40px] overflow-hidden">

    <!-- Background -->
    <img src="https://images.unsplash.com/photo-1536983384728-2042e6a474f1"
         class="absolute inset-0 w-full h-full object-cover">

    <!-- Overlay gradient -->
   <div class="absolute inset-0 bg-[linear-gradient(to_bottom,rgba(0,42,102,0.7),rgba(0,75,153,0.2))]"></div>

    <!-- Content -->
    <div class="relative z-10 max-w-4xl mx-auto text-center pt-32 px-6">
        <h1 class="text-white text-5xl font-extrabold leading-tight drop-shadow-xl">
            Ayo Eksplorasi <br> Gunung Bersama!
        </h1>

        <p class="text-white/90 mt-4 text-lg">
            Dapatkan informasi real-time tentang cuaca, jalur, dan status pendakian gunung favoritmu.
        </p>

        <!-- Populer section -->
        <div class="mt-8 text-white font-medium space-x-4 text-sm">
            <span class="opacity-70">Populer:</span>
            <a href="#" class="hover:underline">Gn. Rinjani</a>
            <a href="#" class="hover:underline">Gn. Gede</a>
            <a href="#" class="hover:underline">Gn. Prau</a>
            <a href="#" class="hover:underline">Gn. Papandayan</a>
        </div>
    </div>
</section>

<!-- ================= TEMUKAN GUNUNGMU ================= -->
<section class="max-w-7xl mx-auto px-8 py-20">

    <!-- Header Section -->
    <div class="flex justify-between items-start mb-12">
        <div>
            <p class="text-gray-500 font-medium">Gunung</p>
            <h2 class="text-4xl font-bold text-gray-900">Temukan Gunungmu</h2>
        </div>

        <p class="text-gray-600 max-w-md">
            Pilih dari gunung yang sedang buka — dengan informasi cuaca, status, dan komunitas terverifikasi.
        </p>
    </div>

    <!-- CARD GRID (3 sesuai desain Figma) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

        <!-- Card 1 -->
        <div class="group bg-white rounded-3xl shadow-md overflow-hidden hover:shadow-xl transition">
            <div class="h-64 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1529927066849-69c437f5f19b"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            </div>
            <div class="p-5">
                <h3 class="text-2xl font-semibold text-gray-900">Gunung Rinjani</h3>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="group bg-white rounded-3xl shadow-md overflow-hidden hover:shadow-xl transition">
            <div class="h-64 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1469474968028-56623f02e42e"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            </div>
            <div class="p-5">
                <h3 class="text-2xl font-semibold text-gray-900">Gunung Gede</h3>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="group bg-white rounded-3xl shadow-md overflow-hidden hover:shadow-xl transition">
            <div class="h-64 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1472396961693-142e6e269027"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            </div>
            <div class="p-5">
                <h3 class="text-2xl font-semibold text-gray-900">Gunung Prau</h3>
            </div>
        </div>

    </div>

</section>

</body>
</html>
