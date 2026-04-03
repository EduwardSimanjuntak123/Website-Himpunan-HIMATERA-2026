@extends('layouts.admin')

@section('title', 'Kelola Program Kerja - Admin')
@section('page_title', 'Kelola Program Kerja')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.work-programs.create') }}" class="bg-red-600 text-white px-6 py-3 rounded-lg hover:bg-red-700 transition inline-flex items-center space-x-2">
        <i class="fas fa-plus"></i> <span>Tambah Program</span>
    </a>
</div>

<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-800 text-white">
            <tr>
                <th class="px-6 py-4 text-left font-semibold">Nama Program</th>
                <th class="px-6 py-4 text-left font-semibold">Periode</th>
                <th class="px-6 py-4 text-center font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($workPrograms as $item)
                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-900 font-medium">{{ $item->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $item->start_date->format('d F Y') }} - {{ $item->end_date->format('d F Y') }}</td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.work-programs.edit', $item->id) }}" class="text-red-600 hover:text-red-800 mr-4 inline-block"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.work-programs.destroy', $item->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" onclick="return confirm('Apakah Anda yakin?')"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td class="px-6 py-4 text-center text-gray-600" colspan="3">Belum ada program kerja.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
{{ $workPrograms->links() }}
@endsection
