@extends('layouts.app')

@section('title', 'Beranda - Himapunan')

@section('content')
<div>
    <!-- Hero Section with Carousel Background -->
    <section class="relative h-96 md:h-[500px] lg:h-[600px] overflow-hidden">
        <!-- Carousel Background -->
        <div class="swiper heroSwiper w-full h-full">
            <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <div class="swiper-slide">
                    <div class="w-full h-full bg-cover bg-center" style="background-image: url('{{ asset('images/carosel1.jpg') }}'); background-blend-mode: overlay;"></div>
                </div>
                <!-- Slide 2 -->
                <div class="swiper-slide">
                    <div class="w-full h-full bg-cover bg-center" style="background-image: url('{{ asset('images/carosel1.jpg') }}'); background-blend-mode: overlay;"></div>
                </div>
                <!-- Slide 3 -->
                <div class="swiper-slide">
                    <div class="w-full h-full bg-cover bg-center" style="background-image: url('{{ asset('images/carosel1.jpg') }}'); background-blend-mode: overlay;"></div>
                </div>
            </div>
            <!-- Navigation buttons -->
            <div class="swiper-button-next text-white"></div>
            <div class="swiper-button-prev text-white"></div>
            <!-- Pagination -->
            <div class="swiper-pagination"></div>
        </div>

        <!-- Overlay for better text readability -->
        <div class="absolute inset-0 bg-black opacity-60"></div>

        <!-- Hero Text Content -->
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="mx-auto max-w-7xl px-4 text-center text-white z-10">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-4" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.8), 0 0 20px rgba(0,0,0,0.6);">Selamat Datang di HIMATERA</h1>
                <p class="text-xl md:text-2xl text-gray-100" style="text-shadow: 2px 2px 6px rgba(0,0,0,0.8), 0 0 15px rgba(0,0,0,0.6);">Himpunan Mahasiswa Teknologi Rekayasa Perangkat Lunak</p>
            </div>
        </div>
    </section>

    <!-- Berita Terbaru -->
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4">
            <h2 class="text-4xl font-bold mb-8 text-gray-800">Berita Terbaru</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($news as $item)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition border-t-4 border-red-600">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-400">Tidak ada gambar</span>
                            </div>
                        @endif
                        <div class="p-4">
                            <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $item->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($item->excerpt ?? $item->content, 100) }}</p>
                            <a href="{{ route('news.detail', $item->id) }}" class="text-red-600 hover:text-red-700 font-semibold">Baca Selengkapnya →</a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600 col-span-3">Belum ada berita.</p>
                @endforelse
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('news') }}" class="inline-block bg-red-600 text-white px-8 py-3 rounded-lg hover:bg-red-700 transition font-semibold">Lihat Semua Berita</a>
            </div>
        </div>
    </section>

    <!-- Pengumuman -->
    <section class="py-12 bg-gray-100">
        <div class="mx-auto max-w-7xl px-4">
            <h2 class="text-4xl font-bold mb-8 text-gray-800">Pengumuman Penting</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($announcements as $announcement)
                    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-red-600 hover:shadow-lg transition">
                        <h3 class="text-xl font-bold mb-2 text-gray-800">{{ $announcement->title }}</h3>
                        <p class="text-gray-500 mb-2 text-sm">{{ $announcement->date ? \Carbon\Carbon::parse($announcement->date)->format('d F Y') : 'Tanpa tanggal' }}</p>
                        <p class="text-gray-700">{{ Str::limit($announcement->content, 150) }}</p>
                    </div>
                @empty
                    <p class="text-gray-600 col-span-2">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Pencapaian -->
    <section class="py-12">
        <div class="mx-auto max-w-7xl px-4">
            <h2 class="text-4xl font-bold mb-8 text-gray-800">Pencapaian Kami</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($achievements as $achievement)
                    <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition border-b-4 border-red-600">
                        <h3 class="text-2xl font-bold text-red-600 mb-2">{{ $achievement->title }}</h3>
                        <p class="text-gray-500 mb-2 font-semibold">{{ $achievement->year ?? 'Tahun tidak ditentukan' }}</p>
                        <p class="text-gray-700">{{ Str::limit($achievement->description, 100) }}</p>
                    </div>
                @empty
                    <p class="text-gray-600 col-span-3">Belum ada pencapaian.</p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-12">
        <div class="mx-auto max-w-7xl px-4 text-center">
            <h2 class="text-4xl font-bold mb-4">Jelajahi Lebih Lanjut</h2>
            <p class="text-xl text-blue-100 mb-8">Temukan informasi tentang visi-misi, struktur organisasi, dan program kerja kami</p>
            <div class="flex flex-col md:flex-row gap-4 justify-center flex-wrap">
                <a href="{{ route('vision-mission') }}" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg hover:bg-blue-50 font-semibold transition">Visi & Misi</a>
                <a href="{{ route('structure') }}" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg hover:bg-blue-50 font-semibold transition">Struktur Organisasi</a>
                <a href="{{ route('work-programs') }}" class="inline-block bg-white text-blue-600 px-8 py-3 rounded-lg hover:bg-blue-50 font-semibold transition">Program Kerja</a>
            </div>
        </div>
    </section>
</div>
@endsection
