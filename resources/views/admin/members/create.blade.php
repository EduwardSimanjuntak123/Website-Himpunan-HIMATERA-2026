@extends('layouts.admin')

@section('title', 'Tambah Anggota - Admin')
@section('page_title', 'Tambah Anggota Baru')

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('admin.members.index') }}" class="text-red-600 hover:text-red-800 inline-flex items-center space-x-2">
            <i class="fas fa-arrow-left"></i> <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold mb-6 text-gray-900 border-b-2 border-red-600 pb-4">Tambah Anggota Baru</h2>

        <form action="{{ route('admin.members.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600" required>
                @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Posisi</label>
                <input type="text" name="position" value="{{ old('position') }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600" required>
                @error('position') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Tingkat Posisi</label>
                <select name="position_level" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600">
                    <option value="">-- Pilih Tingkat --</option>
                    <option value="ketua" {{ old('position_level') == 'ketua' ? 'selected' : '' }}>Ketua</option>
                    <option value="wakil" {{ old('position_level') == 'wakil' ? 'selected' : '' }}>Wakil</option>
                    <option value="bendahara" {{ old('position_level') == 'bendahara' ? 'selected' : '' }}>Bendahara</option>
                    <option value="sekretaris" {{ old('position_level') == 'sekretaris' ? 'selected' : '' }}>Sekretaris</option>
                    <option value="anggota" {{ old('position_level') == 'anggota' ? 'selected' : '' }}>Anggota</option>
                </select>
                @error('position_level') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Angkatan</label>
                <input type="text" name="angkatan" value="{{ old('angkatan') }}" placeholder="e.g., 2022" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600" maxlength="4">
                @error('angkatan') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Divisi</label>
                <select name="division_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600" required>
                    <option value="">-- Pilih Divisi --</option>
                    @foreach($divisions as $division)
                        <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                    @endforeach
                </select>
                @error('division_id') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Biografi</label>
                <textarea name="bio" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600">{{ old('bio') }}</textarea>
                @error('bio') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Kontak</label>
                <textarea name="contact" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600">{{ old('contact') }}</textarea>
                @error('contact') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Foto Divisi/Organisasi</label>
                <input type="file" name="image" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600">
                <p class="text-gray-600 text-sm mt-1">Upload gambar umum anggota (opsional) • Maksimal: 2MB</p>
                <p class="text-gray-500 text-xs mt-1">Format: JPEG, PNG, JPG, GIF</p>
                @error('image') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-6">
                <label class="block text-gray-900 font-semibold mb-2">Foto Profil (Untuk Struktur)</label>
                <input type="file" name="photo" accept="image/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-600">
                <p class="text-gray-600 text-sm mt-1">Upload foto profil untuk ditampilkan di halaman struktur organisasi • Maksimal: 2MB</p>
                <p class="text-gray-500 text-xs mt-1">Format: JPEG, PNG, JPG, GIF</p>
                @error('photo') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" class="bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition font-semibold inline-flex items-center space-x-2">
                    <i class="fas fa-save"></i> <span>Simpan</span>
                </button>
                <a href="{{ route('admin.members.index') }}" class="bg-gray-600 text-white px-8 py-3 rounded-lg hover:bg-gray-700 transition font-semibold inline-flex items-center space-x-2">
                    <i class="fas fa-times"></i> <span>Batal</span>
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
