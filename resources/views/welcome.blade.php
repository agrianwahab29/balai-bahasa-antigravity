<x-layouts.app>
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-900 to-blue-700 text-white py-24 lg:py-32 overflow-hidden">
        <div class="absolute inset-0 opacity-10"
            style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');"></div>
        <div class="container mx-auto px-4 relative z-10 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight animate-fade-in-up">
                Balai Bahasa <br class="md:hidden">Provinsi Sulawesi Tenggara
            </h1>
            <p class="text-lg md:text-xl text-blue-100 max-w-2xl mx-auto mb-10 leading-relaxed">
                Mewujudkan insan berkarakter mulia melalui bahasa dan sastra.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ url('/berita') }}"
                    class="px-8 py-3 bg-white text-blue-900 rounded-full font-semibold hover:bg-blue-50 transition transform hover:-translate-y-1 shadow-lg">
                    Berita Terkini
                </a>
                <a href="{{ url('/layanan') }}"
                    class="px-8 py-3 bg-blue-800 text-white border border-blue-600 rounded-full font-semibold hover:bg-blue-700 transition transform hover:-translate-y-1">
                    Layanan Kami
                </a>
            </div>
        </div>
        <!-- Decorative Shapes -->
        <div
            class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
        </div>
        <div
            class="absolute -bottom-32 -left-20 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
        </div>
    </div>

    <!-- Quick Stats / Highlights -->
    <section class="py-12 -mt-16 relative z-20">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Stat 1 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-xl border border-slate-100/50 flex items-center gap-4 hover:shadow-2xl transition">
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Berita & Artikel</p>
                        <h4 class="text-2xl font-bold text-slate-800">
                            {{ \App\Models\Post::where('is_published', true)->count() }}</h4>
                    </div>
                </div>
                <!-- Stat 2 -->
                <div
                    class="bg-white p-6 rounded-xl shadow-xl border border-slate-100/50 flex items-center gap-4 hover:shadow-2xl transition">
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Galeri Foto</p>
                        <h4 class="text-2xl font-bold text-slate-800">{{ \App\Models\Gallery::count() }}</h4>
                    </div>
                </div>
                <!-- Stat 3 (Services) -->
                <div
                    class="bg-white p-6 rounded-xl shadow-xl border border-slate-100/50 flex items-center gap-4 hover:shadow-2xl transition">
                    <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="size-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Layanan Publik</p>
                        <h4 class="text-2xl font-bold text-slate-800">4+</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest News -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800">Berita Terkini</h2>
                    <div class="h-1 w-20 bg-blue-600 mt-2 rounded-full"></div>
                </div>
                <a href="{{ url('/berita') }}"
                    class="text-blue-600 font-medium hover:text-blue-700 flex items-center gap-1 group">
                    Lihat Semua
                    <svg class="size-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($latestPosts as $post)
                    <article
                        class="group bg-white rounded-2xl overflow-hidden border border-slate-100 shadow-sm hover:shadow-xl transition duration-300">
                        <div class="relative overflow-hidden aspect-[4/3]">
                            @if($post->image)
                                <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full bg-slate-100 flex items-center justify-center text-slate-300">
                                    <svg class="size-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                            @endif
                            <div
                                class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-xs font-semibold text-blue-600 shadow-sm">
                                {{ $post->created_at->format('d M Y') }}
                            </div>
                        </div>
                        <div class="p-6">
                            <h3
                                class="text-xl font-bold text-slate-800 mb-3 line-clamp-2 group-hover:text-blue-600 transition">
                                <a href="{{ url('/berita/' . $post->slug) }}">{{ $post->title }}</a>
                            </h3>
                            <div class="prose prose-sm text-slate-500 line-clamp-3 mb-4">
                                {!! strip_tags($post->content) !!}
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span class="flex items-center gap-1">
                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                    {{ $post->view_count }}x Dilihat
                                </span>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 text-center py-12 text-slate-400">
                        Belum ada berita yang diterbitkan.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-16 bg-slate-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-blue-600 font-semibold tracking-wider uppercase text-sm">Layanan Kami</span>
                <h2 class="text-3xl font-bold text-slate-800 mt-2">Program Unggulan</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition group">
                    <div
                        class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 mb-6 group-hover:scale-110 transition">
                        <svg class="size-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">UKBI Adaptif Merdeka</h3>
                    <p class="text-slate-500 mb-4">Layanan Uji Kemahiran Berbahasa Indonesia untuk mengukur standar
                        kemampuan berbahasa.</p>
                    <a href="#"
                        class="text-blue-600 font-medium text-sm flex items-center gap-1 hover:gap-2 transition-all">Selengkapnya
                        <svg class="size-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg></a>
                </div>
                <!-- Service 2 -->
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition group">
                    <div
                        class="w-14 h-14 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600 mb-6 group-hover:scale-110 transition">
                        <svg class="size-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">BIPA</h3>
                    <p class="text-slate-500 mb-4">Bahasa Indonesia bagi Penutur Asing. Program pembelajaran bahasa bagi
                        warga negara asing.</p>
                    <a href="#"
                        class="text-indigo-600 font-medium text-sm flex items-center gap-1 hover:gap-2 transition-all">Selengkapnya
                        <svg class="size-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg></a>
                </div>
                <!-- Service 3 -->
                <div
                    class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:shadow-xl transition group">
                    <div
                        class="w-14 h-14 bg-pink-100 rounded-xl flex items-center justify-center text-pink-600 mb-6 group-hover:scale-110 transition">
                        <svg class="size-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-2">Penerjemahan</h3>
                    <p class="text-slate-500 mb-4">Layanan ahli bahasa dan penerjemahan dokumen resmi serta kegiatan
                        lainnya.</p>
                    <a href="#"
                        class="text-pink-600 font-medium text-sm flex items-center gap-1 hover:gap-2 transition-all">Selengkapnya
                        <svg class="size-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                        </svg></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-10">
                <div>
                    <h2 class="text-3xl font-bold text-slate-800">Galeri Kegiatan</h2>
                    <div class="h-1 w-20 bg-indigo-600 mt-2 rounded-full"></div>
                </div>
                <a href="{{ url('/galeri') }}"
                    class="text-indigo-600 font-medium hover:text-indigo-700 flex items-center gap-1 group">
                    Lihat Semua
                    <svg class="size-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @forelse($latestGalleries as $gallery)
                    <div class="group relative overflow-hidden rounded-xl aspect-square cursor-pointer">
                        <img src="{{ Storage::url($gallery->image) }}" alt="{{ $gallery->title }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div
                            class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-4">
                            <p class="text-white font-medium text-sm truncate">{{ $gallery->title }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-8 text-slate-400">Belum ada galeri.</div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Support/Links Logo -->
    <section class="py-12 bg-slate-50">
        <div class="container mx-auto px-4 text-center">
            <p class="text-slate-500 mb-6 uppercase tracking-widest text-xs">Didukung Oleh</p>
            <div
                class="flex justify-center items-center gap-8 grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-500">
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/9c/Logo_Tut_Wuri_Handayani.png"
                    class="h-16 w-auto" alt="Kemdikbud">
                <!-- Add more partner logos here -->
            </div>
        </div>
    </section>
</x-layouts.app>