<x-layouts.app>
    <div class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">{{ $post->title }}</h1>
                    <div class="flex items-center gap-4 text-sm text-slate-500 mb-8">
                        <span>{{ $post->created_at->format('d F Y') }}</span>
                        <span>&bull;</span>
                        <span>{{ $post->view_count }}x Dilihat</span>
                    </div>

                    @if($post->image)
                        <div class="rounded-2xl overflow-hidden mb-8 shadow-lg">
                            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-auto">
                        </div>
                    @endif

                    <div class="prose prose-lg prose-slate max-w-none">
                        {!! $post->content !!}
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-slate-50 p-6 rounded-xl border border-slate-100 sticky top-24">
                        <h3 class="text-xl font-bold text-slate-800 mb-6">Berita Terbaru</h3>
                        <div class="space-y-6">
                            @foreach($recentPosts as $recent)
                                <div class="flex gap-4">
                                    <div class="w-20 h-20 shrink-0 rounded-lg overflow-hidden bg-slate-200">
                                        <img src="{{ $recent->image ? Storage::url($recent->image) : 'https://via.placeholder.com/150' }}"
                                            class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-slate-800 line-clamp-2 leading-tight mb-1">
                                            <a href="{{ url('/berita/' . $recent->slug) }}"
                                                class="hover:text-blue-600">{{ $recent->title }}</a>
                                        </h4>
                                        <span
                                            class="text-xs text-slate-500">{{ $recent->created_at->format('d M Y') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>