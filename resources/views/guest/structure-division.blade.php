@extends('layouts.app')

@section('title', $division->name . ' - Struktur - Himapunan')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-12">
    <!-- Breadcrumb -->
    <div class="mb-8">
        <a href="{{ route('structure') }}" class="text-red-600 hover:text-red-700 inline-flex items-center space-x-1">
            <span>← Kembali ke Struktur</span>
        </a>
    </div>

    <!-- Division Header -->
    <div class="bg-white rounded-lg shadow-md p-8 border-t-4 border-red-600 mb-12">
        <div class="flex items-center space-x-6">
            @if($division->image)
                <img src="{{ asset('storage/' . $division->image) }}" alt="{{ $division->name }}" class="w-24 h-24 object-cover rounded">
            @else
                <div class="w-24 h-24 bg-gradient-to-br from-red-500 to-gray-800 rounded flex items-center justify-center">
                    <span class="text-white text-3xl font-bold">{{ substr($division->name, 0, 2) }}</span>
                </div>
            @endif
            <div class="flex-1">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">{{ $division->name }}</h1>
                <p class="text-gray-600">{{ $division->description }}</p>
            </div>
        </div>
    </div>

    <!-- Main Title -->
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Struktur {{ $division->name }}</h2>

    <!-- Members Grid -->
    <div class="space-y-12">
        <!-- Ketua (Top Row) -->
        @if($ketua)
            <div class="flex justify-center">
                <div class="text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden shadow-lg border-4 border-red-600 bg-gray-200 flex items-center justify-center">
                        @if($ketua->photo)
                            <img src="{{ asset('storage/' . $ketua->photo) }}" alt="{{ $ketua->name }}" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-user text-gray-400 text-5xl"></i>
                        @endif
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">{{ $ketua->name }}</h3>
                    <p class="text-red-600 font-semibold text-lg">{{ $ketua->position }}</p>
                    <p class="text-gray-500 text-sm">Angkatan: {{ $ketua->angkatan ?? '-' }}</p>
                </div>
            </div>
        @endif

        <!-- Wakil (Second Row) -->
        @if($wakil)
            <div class="flex justify-center">
                <div class="text-center">
                    <div class="w-32 h-32 mx-auto mb-4 rounded-full overflow-hidden shadow-lg border-4 border-orange-500 bg-gray-200 flex items-center justify-center">
                        @if($wakil->photo)
                            <img src="{{ asset('storage/' . $wakil->photo) }}" alt="{{ $wakil->name }}" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-user text-gray-400 text-5xl"></i>
                        @endif
                    </div>
                    <h3 class="text-xl font-bold text-gray-800">{{ $wakil->name }}</h3>
                    <p class="text-orange-600 font-semibold text-lg">{{ $wakil->position }}</p>
                    <p class="text-gray-500 text-sm">Angkatan: {{ $wakil->angkatan ?? '-' }}</p>
                </div>
            </div>
        @endif

        <!-- Members (Grid Layout) -->
        @if($members->count() > 0)
            <div>
                <h3 class="text-2xl font-bold text-gray-800 mb-8 text-center">Anggota</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                    @foreach($members as $member)
                        <div class="text-center">
                            <div class="w-28 h-28 mx-auto mb-4 rounded-full overflow-hidden shadow-lg border-4 border-gray-400 bg-gray-200 flex items-center justify-center">
                                @if($member->photo)
                                    <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-user text-gray-400 text-4xl"></i>
                                @endif
                            </div>
                            <h4 class="font-bold text-gray-800 text-sm">{{ $member->name }}</h4>
                            <p class="text-gray-600 text-xs">{{ $member->position }}</p>
                            <p class="text-gray-500 text-xs">Angkatan: {{ $member->angkatan ?? '-' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Back Button -->
    <div class="mt-16 text-center">
        <a href="{{ route('structure') }}" class="inline-block bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition">
            Kembali ke Semua Divisi
        </a>
    </div>
</div>
@endsection
