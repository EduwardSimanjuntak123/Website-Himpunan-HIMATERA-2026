<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - Himapunan')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f3f4f6;
        }
        .sidebar {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
        }
        .sidebar-link {
            color: #d1d5db;
            transition: all 0.3s ease;
        }
        .sidebar-link:hover {
            background-color: #dc2626;
            color: white;
            padding-left: 2rem;
        }
        .sidebar-link.active {
            background-color: #dc2626;
            color: white;
            border-left: 4px solid #991b1b;
        }
    </style>
</head>
<body>
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 text-white overflow-y-auto">
            <div class="p-6 border-b border-gray-700">
                <h2 class="text-2xl font-bold text-red-600">HIMATERA</h2>
                <p class="text-xs text-gray-400 mt-1">Admin Panel</p>
            </div>

            <!-- Navigation -->
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link block px-6 py-3 {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line mr-3"></i> Dashboard
                </a>
                <a href="{{ route('admin.vision-mission.index') }}" class="sidebar-link block px-6 py-3 {{ request()->is('admin/vision-mission*') ? 'active' : '' }}">
                    <i class="fas fa-lightbulb mr-3"></i> Visi & Misi
                </a>
                <a href="{{ route('admin.news.index') }}" class="sidebar-link block px-6 py-3 {{ request()->is('admin/news*') ? 'active' : '' }}">
                    <i class="fas fa-newspaper mr-3"></i> Berita
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="sidebar-link block px-6 py-3 {{ request()->is('admin/announcements*') ? 'active' : '' }}">
                    <i class="fas fa-bullhorn mr-3"></i> Pengumuman
                </a>
                <a href="{{ route('admin.achievements.index') }}" class="sidebar-link block px-6 py-3 {{ request()->is('admin/achievements*') ? 'active' : '' }}">
                    <i class="fas fa-trophy mr-3"></i> Pencapaian
                </a>
                <a href="{{ route('admin.work-programs.index') }}" class="sidebar-link block px-6 py-3 {{ request()->is('admin/work-programs*') ? 'active' : '' }}">
                    <i class="fas fa-tasks mr-3"></i> Program Kerja
                </a>
                <a href="{{ route('admin.galleries.index') }}" class="sidebar-link block px-6 py-3 {{ request()->is('admin/galleries*') ? 'active' : '' }}">
                    <i class="fas fa-images mr-3"></i> Galeri
                </a>
                <a href="{{ route('admin.divisions.index') }}" class="sidebar-link block px-6 py-3 {{ request()->is('admin/divisions*') ? 'active' : '' }}">
                    <i class="fas fa-sitemap mr-3"></i> Divisi
                </a>
                <a href="{{ route('admin.members.index') }}" class="sidebar-link block px-6 py-3 {{ request()->is('admin/members*') ? 'active' : '' }}">
                    <i class="fas fa-users mr-3"></i> Anggota
                </a>

                <div class="border-t border-gray-700 mt-6 pt-6">
                    <form action="{{ route('logout') }}" method="POST" class="px-6">
                        @csrf
                        <button type="submit" class="sidebar-link block w-full text-left py-3 text-red-400 hover:text-red-300">
                            <i class="fas fa-sign-out-alt mr-3"></i> Logout
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <div class="bg-white shadow-md border-b-4 border-red-600">
                <div class="flex justify-between items-center px-6 py-4">
                    <h1 class="text-2xl font-bold text-gray-900">@yield('page_title', 'Dashboard')</h1>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700">{{ auth()->user()->name }}</span>
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full">
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="mb-6 bg-green-100 border-l-4 border-green-600 text-green-700 p-4">
                        <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 bg-red-100 border-l-4 border-red-600 text-red-700 p-4">
                        <div class="font-semibold mb-2">Terjadi Kesalahan:</div>
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
