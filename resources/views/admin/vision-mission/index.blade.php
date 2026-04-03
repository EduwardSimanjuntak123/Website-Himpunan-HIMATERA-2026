@extends('layouts.admin')

@section('title', 'Kelola Visi & Misi - Admin')
@section('page_title', 'Kelola Visi & Misi')

@section('content')
<div class="max-w-3xl">
    @if($visionMission && $visionMission->id)
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b-2 border-red-600 pb-4">Edit Visi & Misi</h2>
            <form action="{{ route('admin.vision-mission.update', $visionMission->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">
                    <label class="block text-gray-900 font-semibold mb-2">Visi</label>
                    <textarea name="vision" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600" required>{{ $visionMission->vision }}</textarea>
                    @error('vision') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-900 font-semibold mb-2">Misi</label>
                    <textarea name="mission" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600" required>{{ $visionMission->mission }}</textarea>
                    @error('mission') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-4">
                    <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition font-semibold inline-flex items-center space-x-2">
                        <i class="fas fa-save"></i> <span>Simpan</span>
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="bg-gray-600 text-white px-8 py-3 rounded-lg hover:bg-gray-700 transition font-semibold inline-flex items-center space-x-2">
                        <i class="fas fa-times"></i> <span>Batal</span>
                    </a>
                </div>
            </form>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-8">
            <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b-2 border-red-600 pb-4">Buat Visi & Misi</h2>
            <p class="text-gray-600 mb-6">Belum ada Visi & Misi. Silakan buat yang baru.</p>
            <a href="{{ route('admin.vision-mission.create') }}" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition inline-flex items-center space-x-2">
                <i class="fas fa-plus"></i> <span>Buat Visi & Misi</span>
            </a>
        </div>
    @endif
</div>
@endsection
