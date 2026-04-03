@extends('layouts.app')

@section('title', 'Struktur Organisasi - Himapunan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12">
    <h1 class="text-4xl font-bold mb-4 text-center text-gray-800">Struktur Kepengurusan</h1>
    <p class="text-center text-gray-600 mb-8 text-lg">Badan Pengurus Harian dan Divisi Himapunan</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($divisions as $division)
            <a href="{{ route('structure.division', $division->id) }}" class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition border-t-4 border-red-600 group cursor-pointer">
                @if($division->image)
                    <img src="{{ asset('storage/' . $division->image) }}" alt="{{ $division->name }}" class="w-full h-48 object-cover group-hover:scale-105 transition">
                @else
                    <div class="w-full h-48 bg-gradient-to-br from-red-500 to-gray-800 flex items-center justify-center">
                        <span class="text-white text-4xl font-bold">{{ substr($division->name, 0, 2) }}</span>
                    </div>
                @endif
                <div class="p-6">
                    <h3 class="text-2xl font-bold mb-2 text-gray-800">{{ $division->name }}</h3>
                    <p class="text-gray-600 mb-4">{{ $division->description }}</p>
                    
                    @if($division->members->count() > 0)
                        <div>
                            <p class="text-sm text-gray-500 mb-3">Anggota: <span class="font-bold text-gray-800">{{ $division->members->count() }} orang</span></p>
                            <ul class="space-y-2">
                                @foreach($division->members->take(3) as $member)
                                    <li class="text-sm text-gray-700">
                                        <span class="font-semibold">{{ $member->name }}</span>
                                        <span class="text-gray-500">({{ $member->position }})</span>
                                    </li>
                                @endforeach
                                @if($division->members->count() > 3)
                                    <li class="text-sm text-red-600 font-semibold italic">+{{ $division->members->count() - 3 }} anggota lainnya</li>
                                @endif
                            </ul>
                        </div>
                    @endif
                    <div class="mt-4 text-red-600 font-semibold inline-flex items-center space-x-2 group-hover:text-red-700">
                        <span>Lihat Detail</span>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </a>
        @empty
            <p class="text-gray-600 col-span-3">Belum ada divisi.</p>
        @endforelse
    </div>
</div>
@endsection
