@extends('layouts.app')

@section('title', 'Visi dan Misi - Himapunan')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12">
    <h1 class="text-4xl font-bold mb-8 text-center text-gray-800">Visi & Misi HIMAPUNAN</h1>

    @if($visionMission && $visionMission->id)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Visi -->
            <div class="bg-white p-8 rounded-lg shadow-md border-t-4 border-red-600">
                <h2 class="text-3xl font-bold mb-4 text-red-600">VISI</h2>
                <div class="text-gray-700 text-lg leading-relaxed">
                    {!! nl2br(e($visionMission->vision)) !!}
                </div>
            </div>

            <!-- Misi -->
            <div class="bg-white p-8 rounded-lg shadow-md border-t-4 border-red-600">
                <h2 class="text-3xl font-bold mb-4 text-red-600">MISI</h2>
                <div class="text-gray-700 text-lg leading-relaxed">
                    {!! nl2br(e($visionMission->mission)) !!}
                </div>
            </div>
        </div>
    @else
        <div class="bg-red-50 border border-red-400 text-red-700 px-4 py-3 rounded">
            Visi dan Misi belum ditentukan.
        </div>
    @endif
</div>
@endsection
