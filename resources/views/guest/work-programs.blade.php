@extends('layouts.app')

@section('title', 'Program Kerja - Himapunan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12">
    <h1 class="text-4xl font-bold mb-8 text-gray-800">Program Kerja</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($programs as $program)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition border-t-4 border-red-600">
                @if($program->image)
                    <img src="{{ asset('storage/' . $program->image) }}" alt="{{ $program->name }}" class="w-full h-40 object-cover">
                @endif
                <div class="p-6">
                    <h3 class="text-2xl font-bold mb-2 text-gray-800">{{ $program->name }}</h3>
                    <p class="text-gray-500 mb-3 text-sm">
                        @if($program->start_date)
                            {{ \Carbon\Carbon::parse($program->start_date)->format('d F Y') }}
                            @if($program->end_date) - {{ \Carbon\Carbon::parse($program->end_date)->format('d F Y') }} @endif
                        @endif
                    </p>
                    <p class="text-gray-700">{{ Str::limit($program->description, 150) }}</p>
                </div>
            </div>
        @empty
            <p class="text-gray-600 col-span-2">Belum ada program kerja.</p>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="flex justify-center mt-8">
        {{ $programs->links() }}
    </div>
</div>
@endsection
