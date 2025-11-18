<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Altura - Daftar Gunung</title>

    <!-- Font Inter dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')
</head>
<body class="bg-alturaGray text-gray-900">

    <!-- NAVBAR -->
    <header id="navbar" class="fixed inset-x-0 top-0 z-50 bg-transparent transition-all duration-300">
        <div class="max-w-7xl mx-auto px-8 py-5 flex justify-between items-center">
            <a href="/" class="text-white text-2xl font-semibold">Altura</a>
            <nav class="hidden md:flex items-center gap-10">
                <a href="#gunung" class="text-white hover:opacity-80">Gunung</a>
                <a href="#" class="text-white hover:opacity-80">Artikel</a>
                <a href="#" class="text-white hover:opacity-80">Komunitas</a>
            </nav>
            <a href="#" class="hidden md:block bg-white/20 text-white px-6 py-2 rounded-full backdrop-blur-md hover:bg-white/30 transition">
                Ikuti Komunitas
            </a>
        </div>
    </header>

    <script>
        document.addEventListener("scroll", () => {
            const nav = document.getElementById("navbar");
            if (window.scrollY > 80) {
                nav.classList.add("bg-white/90", "backdrop-blur-md", "shadow-md");
                nav.querySelectorAll("a").forEach(a => {
                    a.classList.remove("text-white");
                    a.classList.add("text-gray-900");
                });
            } else {
                nav.classList.remove("bg-white/90", "backdrop-blur-md", "shadow-md");
                nav.classList.add("bg-transparent");
                nav.querySelectorAll("a").forEach(a => {
                    a.classList.remove("text-gray-900");
                    a.classList.add("text-white");
                });
            }
        });
    </script>

    <!-- HERO SECTION -->
    <section 
        class="relative h-[90vh] bg-cover bg-center overflow-hidden"
        style="background-image: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&q=80');"
    >
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-transparent"></div>

        <div class="relative z-10 flex flex-col justify-center items-center text-center h-full px-6">

            <h1 class="text-5xl md:text-7xl font-bold text-white leading-tight drop-shadow-hero">
                Ayo Eksplorasi<br>Gunung Bersama!
            </h1>

            <p class="text-white/90 text-xl md:text-2xl mt-6 max-w-2xl">
                Dapatkan informasi real-time tentang cuaca, jalur, dan status pendakian gunung favoritmu.
            </p>

            <!-- POPULER -->
            <div class="flex flex-wrap justify-center gap-6 mt-4 text-white text-lg md:text-xl font-semibold">

                <span class="opacity-90">Populer :</span>

                <a href="{{ route('user.gunung.show', 6) }}" class="relative pb-1 hover:opacity-80">
                    Gn. Rinjani
                    <span class="absolute left-0 right-0 -bottom-[2px] h-[3px] bg-white rounded-full"></span>
                </a>

                <a href="{{ route('user.gunung.show', 7) }}" class="relative pb-1 hover:opacity-80">
                    Gn. Gede
                    <span class="absolute left-0 right-0 -bottom-[2px] h-[3px] bg-white rounded-full"></span>
                </a>

                <a href="{{ route('user.gunung.show', 8) }}" class="relative pb-1 hover:opacity-80">
                    Gn. Prau
                    <span class="absolute left-0 right-0 -bottom-[2px] h-[3px] bg-white rounded-full"></span>
                </a>

                <a href="{{ route('user.gunung.show', 9) }}" class="relative pb-1 hover:opacity-80">
                    Gn. Papandayan
                    <span class="absolute left-0 right-0 -bottom-[2px] h-[3px] bg-white rounded-full"></span>
                </a>
            </div>

        </div>
    </section>

    <!-- SECTION TEMUKAN GUNUNGMU -->
    <section id="gunung" class="max-w-7xl mx-auto px-8 py-20">
        <div class="flex flex-col-reverse md:flex-row justify-between items-start mb-12">
            <h2 class="text-4xl font-bold">Temukan Gunungmu</h2>
            <p class="max-w-md text-gray-600 text-lg md:ml-10 mb-6 md:mb-0">
                Pilih dari gunung yang sedang buka — dengan informasi cuaca, status, dan komunitas terverifikasi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @foreach($gunungs as $item)
            <div class="bg-white rounded-xl2 overflow-hidden shadow-lg hover:shadow-2xl transition border border-gray-200">

                <div class="h-60 bg-cover bg-center"
                    style="background-image: url('{{ $item->foto ? asset("storage/" . $item->foto) : "https://via.placeholder.com/400x300" }}')">
                </div>

                <div class="p-6">
                    <h3 class="text-2xl font-semibold mb-2">{{ $item->nama_gunung }}</h3>

                    <p class="text-gray-500 text-base">Estimasi Pendakian:</p>
                    <p class="text-gray-700 font-medium">{{ $item->estimasi_pendakian ?? '-' }}</p>

                    <a href="{{ route('user.gunung.show', $item->id) }}"
                        class="block mt-6 text-center bg-alturaBlue text-white py-3 rounded-full hover:bg-opacity-90 transition">
                        Detail Gunung
                    </a>
                </div>

            </div>
            @endforeach
        </div>

        <div class="text-center mt-16">
            <a href="{{ route('user.gunung.explore') }}" class="px-8 py-3 bg-alturaPurple text-white rounded-full text-lg hover:bg-opacity-90 transition">
                Eksplorasi Gunung Lainnya
            </a>
        </div>
    </section>

</body>
</html>
