<x-layouts.app>
    <div class="bg-slate-50 py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-slate-800 mb-8">Berita & Artikel</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($posts as $post)
                    </div>
                    </article>
                @empty
                <div class="col-span-3 text-center py-12 text-slate-500">Belum ada berita.</div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $posts->links() }}
        </div>
    </div>
    </div>
</x-layouts.app>