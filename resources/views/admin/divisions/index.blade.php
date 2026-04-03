@extends('layouts.admin')

@section('title', 'Kelola Divisi - Admin')
@section('page_title', 'Kelola Divisi')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.divisions.create') }}" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition inline-flex items-center space-x-2">
        <i class="fas fa-plus"></i> <span>Tambah Divisi</span>
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="px-6 py-4 text-left font-semibold">Nama Divisi</th>
                <th class="px-6 py-4 text-left font-semibold">Deskripsi</th>
                <th class="px-6 py-4 text-center font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($divisions as $item)
                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-900 font-medium">{{ $item->name }}</td>
                    <td class="px-6 py-4 text-gray-600 text-sm line-clamp-1">{{ $item->description }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.divisions.edit', $item->id) }}" class="text-red-600 hover:text-red-800 mr-4 inline-block"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.divisions.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin?')\"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="px-6 py-4 text-center text-gray-600" colspan="3">Belum ada divisi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
{{ $divisions->links() }}
@endsection
