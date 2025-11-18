<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Eksplorasi Gunung - Altura</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body class="bg-alturaGray text-gray-900">

    <!-- NAVBAR -->
    <header class="fixed inset-x-0 top-0 z-50 bg-white/90 backdrop-blur-md shadow-md">
        <div class="max-w-7xl mx-auto px-8 py-5 flex justify-between items-center">
            <a href="/" class="text-gray-900 text-2xl font-semibold">Altura</a>
            <nav class="hidden md:flex items-center gap-10">
                <a href="/" class="text-gray-900 hover:opacity-80">Beranda</a>
                <a href="/#gunung" class="text-gray-900 hover:opacity-80">Gunung</a>
                <a href="#" class="text-gray-900 hover:opacity-80">Artikel</a>
                <a href="#" class="text-gray-900 hover:opacity-80">Komunitas</a>
            </nav>
        </div>
    </header>

    <div class="pt-32"></div>

    <!-- TITLE -->
    <section class="max-w-7xl mx-auto px-8">
        <h1 class="text-4xl font-bold">Eksplorasi Semua Gunung</h1>
        <p class="text-gray-600 text-lg mt-3">
            Temukan semua gunung yang tersedia beserta informasi pendakiannya.
        </p>
    </section>

    <!-- GRID LIST -->
    <section class="max-w-7xl mx-auto px-8 py-16">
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
    </section>

</body>
</html>
