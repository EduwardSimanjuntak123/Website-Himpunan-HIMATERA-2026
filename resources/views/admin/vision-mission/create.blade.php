@extends('layouts.admin')

@section('title', 'Buat Visi & Misi - Admin')
@section('page_title', 'Buat Visi & Misi')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.vision-mission.index') }}" class="text-red-600 hover:text-red-800 inline-flex items-center space-x-2">
            <i class="fas fa-arrow-left"></i> <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b-2 border-red-600 pb-4">Buat Visi & Misi Baru</h2>

        <form action="{{ route('admin.vision-mission.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Visi</label>
                <textarea name="vision" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600" required></textarea>
                @error('vision') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Misi</label>
                <textarea name="mission" rows="6" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600" required></textarea>
                @error('mission') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition font-semibold inline-flex items-center space-x-2">
                    <i class="fas fa-save"></i> <span>Simpan</span>
                </button>
                <a href="{{ route('admin.vision-mission.index') }}" class="bg-gray-600 text-white px-8 py-3 rounded-lg hover:bg-gray-700 transition font-semibold inline-flex items-center space-x-2">
                    <i class="fas fa-times"></i> <span>Batal</span>
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
