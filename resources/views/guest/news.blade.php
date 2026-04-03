@extends('layouts.app')

@section('title', 'Berita - Himapunan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12">
    <h1 class="text-4xl font-bold mb-8 text-gray-800">Berita</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @forelse($news as $item)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition border-t-4 border-red-600">
                @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                @else
                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-400">Tidak ada gambar</span>
                    </div>
                @endif
                <div class="p-4">
                    <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $item->title }}</h3>
                    <p class="text-gray-500 text-sm mb-2">{{ $item->created_at->format('d F Y') }}</p>
                    <p class="text-gray-700 mb-4">{{ Str::limit($item->excerpt ?? $item->content, 100) }}</p>
                    <a href="{{ route('news.detail', $item->id) }}" class="text-red-600 hover:text-red-700 font-semibold">Baca Selengkapnya →</a>
                </div>
            </div>
        @empty
            <p class="text-gray-600 col-span-3">Belum ada berita.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $news->links() }}
    </div>
</div>
@endsection
