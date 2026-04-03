@extends('layouts.admin')

@section('title', 'Admin Dashboard - Himapunan')
@section('page_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <div class="bg-white rounded-lg shadow-md border-t-4 border-red-600 p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-start">
            <div>
                <div class="text-gray-600 text-sm font-semibold">BERITA</div>
                <div class="text-4xl font-bold text-red-600 mt-2">{{ $stats['news'] }}</div>
            </div>
            <i class="fas fa-newspaper text-red-600 text-2xl opacity-20"></i>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-md border-t-4 border-red-600 p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-start">
            <div>
                <div class="text-gray-600 text-sm font-semibold">PENGUMUMAN</div>
                <div class="text-4xl font-bold text-red-600 mt-2">{{ $stats['announcements'] }}</div>
            </div>
            <i class="fas fa-bullhorn text-red-600 text-2xl opacity-20"></i>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-md border-t-4 border-red-600 p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-start">
            <div>
                <div class="text-gray-600 text-sm font-semibold">PENCAPAIAN</div>
                <div class="text-4xl font-bold text-red-600 mt-2">{{ $stats['achievements'] }}</div>
            </div>
            <i class="fas fa-trophy text-red-600 text-2xl opacity-20"></i>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-md border-t-4 border-red-600 p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-start">
            <div>
                <div class="text-gray-600 text-sm font-semibold">GALERI</div>
                <div class="text-4xl font-bold text-red-600 mt-2">{{ $stats['galleries'] }}</div>
            </div>
            <i class="fas fa-images text-red-600 text-2xl opacity-20"></i>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-md border-t-4 border-red-600 p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-start">
            <div>
                <div class="text-gray-600 text-sm font-semibold">PROGRAM KERJA</div>
                <div class="text-4xl font-bold text-red-600 mt-2">{{ $stats['workPrograms'] }}</div>
            </div>
            <i class="fas fa-tasks text-red-600 text-2xl opacity-20"></i>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-md border-t-4 border-red-600 p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-start">
            <div>
                <div class="text-gray-600 text-sm font-semibold">DIVISI</div>
                <div class="text-4xl font-bold text-red-600 mt-2">{{ $stats['divisions'] }}</div>
            </div>
            <i class="fas fa-sitemap text-red-600 text-2xl opacity-20"></i>
        </div>
    </div>
    <div class="bg-white rounded-lg shadow-md border-t-4 border-red-600 p-6 hover:shadow-lg transition">
        <div class="flex justify-between items-start">
            <div>
                <div class="text-gray-600 text-sm font-semibold">ANGGOTA</div>
                <div class="text-4xl font-bold text-red-600 mt-2">{{ $stats['members'] }}</div>
            </div>
            <i class="fas fa-users text-red-600 text-2xl opacity-20"></i>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Berita Terbaru -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b-2 border-red-600">
            <h2 class="text-2xl font-bold text-gray-900"><i class="fas fa-newspaper text-red-600 mr-2"></i>Berita Terbaru</h2>
        </div>
        <div class="p-6">
            @if($recentNews->count() > 0)
                <ul class="space-y-4">
                    @foreach($recentNews as $news)
                        <li class="pb-4 border-b border-gray-200">
                            <a href="{{ route('admin.news.edit', $news->id) }}" class="font-semibold text-red-600 hover:text-red-800 transition">{{ $news->title }}</a>
                            <p class="text-gray-600 text-sm">{{ $news->created_at->format('d F Y') }}</p>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('admin.news.index') }}" class="text-red-600 hover:text-red-800 mt-4 inline-block font-semibold">Lihat Semua →</a>
            @else
                <p class="text-gray-600">Belum ada berita.</p>
            @endif
        </div>
    </div>

    <!-- Pengumuman Terbaru -->
    <div class="bg-white rounded-lg shadow-md">
        <div class="p-6 border-b-2 border-red-600">
            <h2 class="text-2xl font-bold text-gray-900"><i class="fas fa-bullhorn text-red-600 mr-2"></i>Pengumuman Terbaru</h2>
        </div>
        <div class="p-6">
            @if($recentAnnouncements->count() > 0)
                <ul class="space-y-4">
                    @foreach($recentAnnouncements as $announcement)
                        <li class="pb-4 border-b border-gray-200">
                            <a href="{{ route('admin.announcements.edit', $announcement->id) }}" class="font-semibold text-red-600 hover:text-red-800 transition">{{ $announcement->title }}</a>
                            <p class="text-gray-600 text-sm">{{ $announcement->created_at->format('d F Y') }}</p>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('admin.announcements.index') }}" class="text-red-600 hover:text-red-800 mt-4 inline-block font-semibold">Lihat Semua →</a>
            @else
                <p class="text-gray-600">Belum ada pengumuman.</p>
            @endif
        </div>
    </div>
</div>
@endsection
