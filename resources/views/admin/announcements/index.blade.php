@extends('layouts.admin')

@section('title', 'Kelola Pengumuman - Admin')
@section('page_title', 'Kelola Pengumuman')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.announcements.create') }}" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition inline-flex items-center space-x-2">
        <i class="fas fa-plus"></i> <span>Tambah Pengumuman</span>
    </a>
</div>

    <div class="bg-white rounded-lg shadow-md overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-4 text-left text-gray-900 font-semibold">Judul</th>
                    <th class="px-6 py-4 text-left text-gray-900 font-semibold">Tanggal</th>
                    <th class="px-6 py-4 text-left text-gray-900 font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($announcements as $announcement)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-6 py-4 text-gray-900">{{ $announcement->title }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $announcement->date ? \Carbon\Carbon::parse($announcement->date)->format('d F Y') : $announcement->created_at->format('d F Y') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.announcements.edit', $announcement->id) }}" class="text-blue-600 hover:text-blue-800 mr-4">Edit</a>
                            <form action="{{ route('admin.announcements.destroy', $announcement->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="px-6 py-4 text-center text-gray-600" colspan="3">Belum ada pengumuman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $announcements->links() }}
    </div>
</div>
@endsection
