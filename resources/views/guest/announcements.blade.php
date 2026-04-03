@extends('layouts.app')

@section('title', 'Pengumuman - Himapunan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12">
    <h1 class="text-4xl font-bold mb-8 text-gray-800">Pengumuman</h1>

    <div class="space-y-6">
        @forelse($announcements as $announcement)
            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-red-600 hover:shadow-lg transition">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold mb-2 text-gray-800">{{ $announcement->title }}</h3>
                        <p class="text-gray-500 mb-3 text-sm">{{ $announcement->date ? \Carbon\Carbon::parse($announcement->date)->format('d F Y') : $announcement->created_at->format('d F Y') }}</p>
                        <p class="text-gray-700">{{ Str::limit($announcement->content, 200) }}</p>
                    </div>
                    @if($announcement->image)
                        <img src="{{ asset('storage/' . $announcement->image) }}" alt="{{ $announcement->title }}" class="w-24 h-24 object-cover rounded ml-4">
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-red-50 border border-red-400 text-red-700 px-4 py-3 rounded">
                Belum ada pengumuman.
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    {{ $announcements->links() }}
</div>
@endsection
