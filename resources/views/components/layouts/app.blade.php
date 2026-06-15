<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Balai Bahasa Sulawesi Tenggara</title>
    <link rel="icon" href="https://badanbahasa.kemendikdasmen.go.id/assets/img/logo.png">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>

<body class="font-[Inter] antialiased text-slate-800 bg-white min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur shadow-sm border-b border-slate-100"
        x-data="{ open: false }">
        <div class="container mx-auto px-4 md:px-6">
            <div class="flex items-center justify-between h-20">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png"
                        alt="Logo Tut Wuri Handayani" class="h-12 w-auto group-hover:scale-105 transition-transform">
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-slate-500 tracking-wider uppercase">Kementerian Pendidikan
                            Dasar dan Menengah</span>
                        <span class="text-sm font-bold text-blue-900 leading-tight">Balai Bahasa Sulawesi
                            Tenggara</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="{{ url('/') }}"
                        class="text-sm font-medium hover:text-blue-600 transition-colors {{ request()->is('/') ? 'text-blue-600' : 'text-slate-600' }}">Beranda</a>

                    <!-- Profil Dropdown -->
                    <div class="relative group" x-data="{ open: false }" @mouseenter="open = true"
                        @mouseleave="open = false">
                        <button
                            class="flex items-center gap-1 text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors py-2">
                            Profil
                            <svg class="size-4" fill="none" class="transition-transform" :class="{ 'rotate-180': open }"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="open" x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0"
                            x-transition:leave-end="opacity-0 translate-y-2"
                            class="absolute left-0 mt-0 w-48 bg-white rounded-lg shadow-xl border border-slate-100 py-2 z-50">
                            <a href="{{ url('/page/sejarah') }}"
                                class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-blue-600">Sejarah</a>
                            <a href="{{ url('/page/visi-misi') }}"
                                class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-blue-600">Visi
                                & Misi</a>
                            <a href="{{ url('/page/struktur') }}"
                                class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-blue-600">Struktur
                                Organisasi</a>
                        </div>
                    </div>

                    <a href="{{ url('/berita') }}"
                        class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors {{ request()->is('berita*') ? 'text-blue-600' : '' }}">Berita</a>
                    <a href="{{ url('/layanan') }}"
                        class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors {{ request()->is('layanan*') ? 'text-blue-600' : '' }}">Layanan</a>
                    <a href="{{ url('/galeri') }}"
                        class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors {{ request()->is('galeri*') ? 'text-blue-600' : '' }}">Galeri</a>
                    <!-- Perpustakaan Ext Link -->
                    <a href="https://slide.kemendikdasmen.go.id/perpustakaan/" target="_blank"
                        class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors flex items-center gap-1">
                        d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg x-show="open" x-cloak class="size-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                        </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="open" x-cloak class="md:hidden border-t border-slate-100 bg-white">
            <div class="px-4 py-2 space-y-1">
                <a href="{{ url('/') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600">Beranda</a>
                <div x-data="{ subOpen: false }">
                    <button @click="subOpen = !subOpen"
                        class="flex w-full items-center justify-between px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600">
                        Profil
                        <svg class="size-4 transition-transform" :class="{ 'rotate-180': subOpen }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div x-show="subOpen" class="pl-4 space-y-1">
                        <a href="{{ url('/page/sejarah') }}"
                            class="block px-3 py-2 text-sm text-slate-600 hover:text-blue-600">Sejarah</a>
                        <a href="{{ url('/page/visi-misi') }}"
                            class="block px-3 py-2 text-sm text-slate-600 hover:text-blue-600">Visi & Misi</a>
                        <a href="{{ url('/page/struktur') }}"
                            class="block px-3 py-2 text-sm text-slate-600 hover:text-blue-600">Struktur</a>
                    </div>
                </div>
                <a href="{{ url('/berita') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600">Berita</a>
                <a href="{{ url('/layanan') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600">Layanan</a>
                <a href="{{ url('/galeri') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600">Galeri</a>
                <a href="https://slide.kemendikdasmen.go.id/perpustakaan/" target="_blank"
                    class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600">Perpustakaan</a>
                <a href="{{ url('/kontak') }}"
                    class="block px-3 py-2 rounded-md text-base font-medium text-slate-700 hover:bg-slate-50 hover:text-blue-600">Kontak</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-white pt-16 pb-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-1">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png"
                        alt="Logo" class="h-16 w-auto mb-6 brightness-0 invert">
                    <h3 class="text-lg font-bold mb-4">Balai Bahasa Sulawesi Tenggara</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Mengutamakan Bahasa Indonesia, Melestarikan Bahasa Daerah, Menguasai Bahasa Asing.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-6">Tautan Cepat</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li><a href="{{ url('/') }}" class="hover:text-blue-400 transition">Beranda</a></li>
                        <li><a href="{{ url('/berita') }}" class="hover:text-blue-400 transition">Berita Terkini</a>
                        </li>
                        <li><a href="{{ url('/layanan') }}" class="hover:text-blue-400 transition">Layanan Publik</a>
                        </li>
                        <li><a href="https://kemendikdasmen.go.id/" target="_blank"
                                class="hover:text-blue-400 transition">Kemendikdasmen</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-6">Kontak Kami</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-3">
                            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Jl. H.E.A. Mokodompit, Kendari, Sulawesi Tenggara
                        </li>
                        <li class="flex items-center gap-3">
                            <svg class="size-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                            info@balaibahasasultra.id
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-lg mb-6">Statistik Pengunjung</h4>
                    <div class="bg-slate-800 p-4 rounded-lg">
                        <p class="text-slate-400 text-xs uppercase tracking-wider mb-1">Total Pengunjung</p>
                        <p class="text-3xl font-bold text-blue-400">{{ number_format(\App\Models\Visit::count()) }}</p>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-slate-500">© {{ date('Y') }} Balai Bahasa Sulawesi Tenggara.</p>
                <div class="flex gap-4">
                    <!-- Social Icons could go here -->
                </div>
            </div>
        </div>
    </footer>
</body>

</html>