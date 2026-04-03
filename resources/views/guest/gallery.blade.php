@extends('layouts.app')

@section('title', 'Galeri - Himapunan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12">
    <h1 class="text-4xl font-bold mb-8 text-gray-800">Galeri</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        @forelse($galleries as $gallery)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition cursor-pointer group border-t-4 border-red-600">
                <div class="relative h-64 overflow-hidden">
                    <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition duration-300"></div>
                </div>
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-800">{{ $gallery->title }}</h3>
                    <p class="text-gray-500 text-sm mb-2">{{ $gallery->date ? \Carbon\Carbon::parse($gallery->date)->format('d F Y') : $gallery->created_at->format('d F Y') }}</p>
                    @if($gallery->description)
                        <p class="text-gray-700">{{ Str::limit($gallery->description, 100) }}</p>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-600 col-span-3">Belum ada galeri.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="flex justify-center">
        {{ $galleries->links() }}
    </div>
</div>
@endsection
