@extends('layouts.app')

@section('title', 'Pencapaian - Himapunan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12">
    <h1 class="text-4xl font-bold mb-8 text-gray-800">Pencapaian Kami</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($achievements as $achievement)
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition border-b-4 border-red-600">
                @if($achievement->image)
                    <img src="{{ asset('storage/' . $achievement->image) }}" alt="{{ $achievement->title }}" class="w-full h-40 object-cover rounded mb-4">
                @endif
                <h3 class="text-2xl font-bold text-red-600 mb-2">{{ $achievement->title }}</h3>
                <p class="text-gray-500 mb-2 font-semibold text-sm">{{ $achievement->year ?? 'Tahun tidak ditentukan' }}</p>
                <p class="text-gray-700">{{ Str::limit($achievement->description, 150) }}</p>
            </div>
        @empty
            <p class="text-gray-600 col-span-3">Belum ada pencapaian.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="flex justify-center mt-8">
        {{ $achievements->links() }}
    </div>
</div>
@endsection
