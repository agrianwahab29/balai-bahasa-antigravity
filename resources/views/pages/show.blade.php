<x-layouts.app>
    <div class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
            <h1 class="text-4xl font-bold text-slate-900 mb-8 text-center">{{ $page->title }}</h1>
            <div class="prose prose-lg prose-slate max-w-none mx-auto">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</x-layouts.app>