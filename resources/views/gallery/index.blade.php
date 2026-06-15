<x-layouts.app>
    <div class="bg-white py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-slate-800 mb-8 text-center">Galeri Kegiatan</h1>

            <div class="columns-1 md:columns-3 lg:columns-4 gap-4 space-y-4">
                @forelse($galleries as $gallery)
                    <div
                        class="break-inside-avoid rounded-xl overflow-hidden group relative cursor-pointer hover:shadow-xl transition">
                        <img src="{{ Storage::url($gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-auto">
                        <div
                            class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-end p-4">
                            <p class="text-white font-medium">{{ $gallery->title }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center w-full py-12 text-slate-500 col-span-full">Belum ada galeri.</div>
                @endforelse
            </div>

            <div class="mt-12">
                {{ $galleries->links() }}
            </div>
        </div>
    </div>
</x-layouts.app>