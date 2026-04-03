@extends('layouts.app')

@section('title', $news->title . ' - Himapunan')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12">
    <a href="{{ route('news') }}" class="text-red-600 hover:text-red-700 mb-6 inline-block">← Kembali ke Berita</a>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        @if($news->image)
            <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-96 object-cover">
        @endif
        
        <div class="p-8">
            <h1 class="text-4xl font-bold mb-4 text-gray-800">{{ $news->title }}</h1>
            <p class="text-gray-500 mb-6 text-sm">{{ $news->created_at->format('d F Y') }}</p>
            
            <div class="prose prose-lg max-w-none text-gray-700 mb-8">
                {!! nl2br(e($news->content)) !!}
            </div>
        </div>
    </div>

    @if($relatedNews->count() > 0)
        <div class="mt-12">
            <h2 class="text-2xl font-bold mb-6 text-gray-800">Berita Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach($relatedNews as $item)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition border-t-4 border-red-600">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-40 object-cover">
                        @endif
                        <div class="p-4">
                            <h3 class="text-lg font-bold mb-2 text-gray-800">{{ $item->title }}</h3>
                            <a href="{{ route('news.detail', $item->id) }}" class="text-red-600 hover:text-red-700 font-semibold">Baca Selengkapnya →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
