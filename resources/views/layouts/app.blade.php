<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF7F2]"> {{-- warna background lembut --}}
    <nav class="bg-[#4B2E05] shadow-md">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ url('/') }}" class="font-bold text-lg text-[#F5E6C5] hover:text-[#FFEACB] transition">
                Perpus.id
            </a>

            <div class="flex items-center space-x-4">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-[#F5E6C5] hover:text-[#FFEACB] transition">Dashboard Admin</a>
                        <a href="{{ route('admin.buku.index') }}" class="text-[#F5E6C5] hover:text-[#FFEACB] transition">Kelola Buku</a>
                        <a href="{{ route('admin.peminjaman') }}" class="text-[#F5E6C5] hover:text-[#FFEACB] transition">Peminjaman</a>
                    @else
                        <a href="{{ route('siswa.dashboard') }}" class="text-[#F5E6C5] hover:text-[#FFEACB] transition">Daftar Buku</a>
                    @endif

                    <span class="ml-4 text-[#F5E6C5]">Halo, {{ auth()->user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="ml-3 text-sm text-[#F5E6C5] hover:text-[#FFEACB] transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-[#F5E6C5] hover:text-[#FFEACB] transition">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>
</body>
</html>

