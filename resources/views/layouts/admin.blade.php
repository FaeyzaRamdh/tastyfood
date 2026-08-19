<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Tasty Food</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<!-- Tambahkan x-data="{ sidebarOpen: false }" untuk state AlpineJS -->
<body class="bg-gray-100 flex min-h-screen overflow-hidden" x-data="{ sidebarOpen: false }">

    <!-- OVERLAY GELAP (Muncul di mobile saat sidebar terbuka) -->
    <div x-show="sidebarOpen" x-cloak
         x-transition.opacity
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-black/50 backdrop-blur-sm lg:hidden">
    </div>

    <!-- SIDEBAR -->
    <!-- Di mobile disembunyikan menggunakan '-translate-x-full', di desktop (lg:) ditampilkan statis -->
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-64 bg-black text-white p-6 flex flex-col justify-between transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:shrink-0 lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto">
        
        <div>
            <!-- Header Sidebar & Tombol Close (Mobile) -->
            <div class="flex justify-between items-center mb-8">
                <a href="{{ route('home') }}" class="block hover:opacity-80 transition">
                    <h1 class="text-xl font-black uppercase tracking-widest">TASTY FOOD</h1>
                </a>
                <!-- Tombol Close Sidebar -->
                <button @click="sidebarOpen = false" class="lg:hidden text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <nav class="space-y-3 text-sm font-bold">
                <a href="{{ route('admin.dashboard') }}"
                    class="block py-2.5 px-4 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.news.index') }}"
                    class="block py-2.5 px-4 rounded-lg {{ request()->routeIs('admin.news.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                    Kelola Berita
                </a>
                <a href="{{ route('admin.gallery.index') }}"
                    class="block py-2.5 px-4 rounded-lg {{ request()->routeIs('admin.gallery.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                    Kelola Galeri
                </a>
                <a href="{{ route('admin.messages.index') }}"
                    class="block py-2.5 px-4 rounded-lg {{ request()->routeIs('admin.messages.*') ? 'bg-gray-800 text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                    Kelola Pesan Masuk
                </a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-8">
            @csrf
            <button type="submit"
                class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-lg text-xs uppercase tracking-wider transition">
                LOGOUT
            </button>
        </form>
    </aside>

    {{-- KONTEN UTAMA --}}
    <!-- Padding dibuat dinamis: p-4 di HP, md:p-8 di tablet, lg:p-10 di laptop -->
    <!-- Scrollable content area terpisah dari layout utama -->
    <main class="flex-1 p-4 md:p-8 lg:p-10 min-w-0 h-screen overflow-y-auto w-full">
        <header class="flex items-center gap-4 mb-6 lg:mb-8">
            
            <!-- TOMBOL HAMBURGER (Hanya muncul di HP/Tablet) -->
            <button @click="sidebarOpen = true" class="lg:hidden p-2 bg-white rounded-xl shadow-sm border border-gray-200 text-black hover:bg-gray-50 focus:outline-none transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            
            <h2 class="text-xl md:text-2xl font-black uppercase text-gray-800">@yield('page_title', 'Dashboard')</h2>
        </header>

        @if (session('success'))
            <div
                class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>

</html>