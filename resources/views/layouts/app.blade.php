<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HIMATERA Website')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
</head>
<body class="bg-[#7F8487]">
    <nav class="bg-black shadow-lg sticky top-0 z-40">
        <div class="mx-auto max-w-7xl px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo and Brand (Left) -->
                <div class="flex items-center space-x-3">
                    <img src="{{ asset('storage/images/logo.png') }}" alt="HIMATERA Logo" class="h-14 w-auto">
                    <a href="/" class="text-2xl font-bold text-white hidden sm:inline">HIMATERA</a>
                </div>

                <!-- Menu (Right) -->
                <div class="flex-1 flex justify-end items-center space-x-8">
                    @if(!request()->is('admin*'))
                        <div class="hidden md:flex space-x-6">
                            <a href="/" class="text-gray-300 hover:text-red-400 transition text-sm">Beranda</a>
                            <a href="{{ route('news') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Berita</a>
                            <a href="{{ route('vision-mission') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Visi-Misi</a>
                            
                            <!-- Struktur Dropdown -->
                            <div class="relative group">
                                <button class="text-gray-300 hover:text-red-400 transition text-sm flex items-center space-x-1">
                                    <span>Struktur</span>
                                    <i class="fas fa-chevron-down text-xs"></i>
                                </button>
                                <div class="absolute left-0 top-full mt-1 w-48 bg-gray-800 rounded-lg shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                                    <a href="{{ route('structure') }}" class="block px-4 py-2 text-gray-300 hover:text-red-400 hover:bg-gray-700 text-sm rounded-t-lg">Semua Divisi</a>
                                    <div class="border-t border-gray-700"></div>
                                    @php
                                        $period = \App\Models\Period::where('is_active', true)->first();
                                        $divisions = $period ? $period->divisions : [];
                                    @endphp
                                    @forelse($divisions as $division)
                                        <a href="{{ route('structure.division', $division->id) }}" class="block px-4 py-2 text-gray-300 hover:text-red-400 hover:bg-gray-700 text-sm">{{ $division->name }}</a>
                                    @empty
                                        <span class="block px-4 py-2 text-gray-500 text-sm">Tidak ada divisi</span>
                                    @endforelse
                                </div>
                            </div>
                            
                            <a href="{{ route('gallery') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Galeri</a>
                            <a href="{{ route('announcements') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Pengumuman</a>
                            <a href="{{ route('achievements') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Pencapaian</a>
                            <a href="{{ route('work-programs') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Program Kerja</a>
                        </div>
                    @else
                        <div class="hidden md:flex space-x-6">
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Dashboard</a>
                            <a href="{{ route('admin.news.index') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Berita</a>
                            <a href="{{ route('admin.announcements.index') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Pengumuman</a>
                            <a href="{{ route('admin.vision-mission.index') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Visi-Misi</a>
                            <a href="{{ route('admin.divisions.index') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Divisi</a>
                            <a href="{{ route('admin.galleries.index') }}" class="text-gray-300 hover:text-red-400 transition text-sm">Galeri</a>
                        </div>
                    @endif
                    
                    <!-- Auth -->
                    <div class="flex items-center space-x-4">
                        @if(auth()->check())
                            <span class="text-gray-300 text-sm">{{ auth()->user()->name }}</span>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-gray-300 hover:text-red-400 transition text-sm">Logout</button>
                            </form>
                        @else
                            {{-- No login button as per requirement --}}
                        @endif
                    </div>
                </div>
            </div>
        </div>


    <main class="min-h-screen bg-[#7F8487]">
        @if(session('success'))
            <div class="mx-auto max-w-7xl px-4 py-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mx-auto max-w-7xl px-4 py-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-black text-white mt-12">
        <div class="mx-auto max-w-7xl px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">HIMATERA</h3>
                    <p class="text-gray-400">Himpunan Mahasiswa Teknologi Rekayasa Perangkat Lunak</p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Menu</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="/" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('news') }}" class="hover:text-white transition">Berita</a></li>
                        <li><a href="{{ route('gallery') }}" class="hover:text-white transition">Galeri</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Hubungi Kami</h4>
                    <p class="text-gray-400">Email: info@himapunan.com</p>
                    <p class="text-gray-400">Telepon: +62 812 3456 7890</p>
                </div>
            </div>
            <hr class="border-gray-700">
            <p class="text-gray-400 text-center mt-8">&copy; 2026 HIMAPUNAN. All rights reserved.</p>
        </div>
    </footer>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        // Initialize hero carousel
        const heroSwiper = new Swiper('.heroSwiper', {
            loop: true,
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            effect: 'fade',
            fadeEffect: {
                crossFade: true
            }
        });
    </script>
</body>
</html>
