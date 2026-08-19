@extends('layouts.app')

@section('title', 'Berita Kami')

@section('header')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- WRAPPER ALPINE JS HEADER --}}
    <div x-data="{ scrolled: false }" @scroll.window="scrolled = (window.scrollY > 150)"
        class="relative bg-black text-white bg-cover bg-center flex flex-col justify-between"
        style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('/storage/Group 7.png'); padding: 40px 20px 180px 20px;">

        {{-- ================= 1. NAVBAR UTAMA / ASLI ================= --}}
        <nav x-data="{ open: false }" class="relative max-w-7xl mx-auto w-full px-6 py-2 flex justify-between items-center z-50">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold uppercase tracking-widest text-white shrink-0 hover:opacity-80 transition">
                Tasty Food
            </a>

            {{-- MENU DESKTOP --}}
            <div class="menu-desktop hidden md:flex items-center space-x-8 text-sm font-semibold tracking-wider">
                <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
                <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">TENTANG</a>
                <a href="{{ route('news') }}" class="text-yellow-400 font-bold pb-1">BERITA</a>
                <a href="{{ route('gallery') }}" class="hover:text-yellow-400 transition">GALERI</a>
                <a href="{{ route('contact') }}" class="hover:text-yellow-400 transition">KONTAK</a>
            </div>

            {{-- HAMBURGER UTAMA --}}
            <button @click="open = !open" type="button"
                class="btn-hamburger md:hidden text-white focus:outline-none p-2 rounded-lg hover:bg-white/10 transition relative z-50">
                <svg x-show="!open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
                <svg x-show="open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            {{-- DROPDOWN UTAMA --}}
            <div x-show="open" x-transition @click.outside="open = false" x-cloak
                class="md:hidden absolute top-full left-0 right-0 w-full mt-4 bg-black text-white p-6 rounded-2xl shadow-2xl border border-gray-800 flex flex-col space-y-4 text-sm font-bold z-[999]">
                <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
                <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">TENTANG</a>
                <a href="{{ route('news') }}" class="text-yellow-400 font-extrabold">BERITA</a>
                <a href="{{ route('gallery') }}" class="hover:text-yellow-400 transition">GALERI</a>
                <a href="{{ route('contact') }}" class="hover:text-yellow-400 transition">KONTAK</a>
            </div>
        </nav>

        {{-- ================= 2. NAVBAR STICKY ON SCROLL ================= --}}
        <div x-data="{ openSticky: false }" 
            x-show="scrolled" 
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="-translate-y-full opacity-0" 
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="translate-y-0 opacity-100" 
            x-transition:leave-end="-translate-y-full opacity-0"
            x-cloak 
            class="fixed top-0 left-0 w-full bg-black text-white shadow-2xl border-b border-gray-800 z-50 py-4">

            {{-- BARIS NAVBAR --}}
            <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
                <a href="{{ route('home') }}"
                    class="text-xl sm:text-2xl font-extrabold uppercase tracking-widest text-white shrink-0 hover:opacity-80 transition">
                    Tasty Food
                </a>

                <div class="menu-desktop hidden md:flex items-center space-x-8 text-sm font-semibold tracking-wider text-gray-300">
                    <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
                    <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">TENTANG</a>
                    <a href="{{ route('news') }}" class="text-yellow-400 font-extrabold">BERITA</a>
                    <a href="{{ route('gallery') }}" class="hover:text-yellow-400 transition">GALERI</a>
                    <a href="{{ route('contact') }}" class="hover:text-yellow-400 transition">KONTAK</a>
                </div>

                {{-- HAMBURGER STICKY --}}
                <button @click="openSticky = !openSticky" type="button"
                    class="btn-hamburger md:hidden text-white focus:outline-none p-2 rounded-lg hover:bg-white/10 transition relative z-50">
                    <svg x-show="!openSticky" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg x-show="openSticky" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            {{-- DROPDOWN STICKY --}}
            <div x-show="openSticky" x-transition @click.outside="openSticky = false" x-cloak
                class="md:hidden fixed top-16 left-6 right-6 bg-black text-white p-6 rounded-2xl shadow-2xl border border-gray-800 flex flex-col space-y-4 text-sm font-bold z-[999]">
                <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
                <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">TENTANG</a>
                <a href="{{ route('news') }}" class="text-yellow-400 font-extrabold">BERITA</a>
                <a href="{{ route('gallery') }}" class="hover:text-yellow-400 transition">GALERI</a>
                <a href="{{ route('contact') }}" class="hover:text-yellow-400 transition">KONTAK</a>
            </div>
        </div>

        {{-- JUDUL HEADER --}}
        <div class="max-w-7xl mx-auto w-full px-6 pt-16 relative z-0">
            <h1 class="text-3xl md:text-4xl font-extrabold uppercase tracking-wide max-w-4xl leading-tight">
                BERITA KAMI
            </h1>
        </div>

    </div>

    {{-- CSS RESPONSIVE --}}
    <style>
        [x-cloak] { display: none !important; }
        @media (min-width: 768px) {
            .menu-desktop { display: flex !important; }
            .btn-hamburger { display: none !important; }
        }
        @media (max-width: 767px) {
            .menu-desktop { display: none !important; }
            .btn-hamburger { display: block !important; }
        }
    </style>
@endsection

@section('content')

    {{-- CONTAINER UTAMA CONTENT BERITA --}}
    <div class="max-w-7xl mx-auto px-6 py-12">

        @if ($latest)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center bg-white rounded-3xl overflow-hidden shadow-sm p-6 mb-16">
                <img src="{{ Storage::url($latest->image) }}" alt="{{ $latest->title }}"
                    class="w-full h-80 object-cover rounded-2xl">
                <div class="space-y-4 pr-4">
                    <h2 class="text-2xl font-bold uppercase tracking-tight text-gray-900">
                        {{ $latest->title }}
                    </h2>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        {{ Str::limit(strip_tags($latest->content), 250) }}
                    </p>
                    <a href="{{ route('news.detail', $latest->id) }}"
                        class="inline-block bg-black text-white text-xs font-bold px-6 py-3 uppercase tracking-wider rounded">
                        BACA SELENGKAPNYA
                    </a>
                </div>
            </div>
        @endif

        <h3 class="text-xl font-extrabold uppercase tracking-wider mb-8">BERITA LAINNYA</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
            @forelse($otherNews as $item)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between border border-gray-100">
                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}"
                        class="w-full h-44 object-cover">
                    <div class="p-5 flex-grow flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-base uppercase mb-2 line-clamp-1">{{ $item->title }}</h4>
                            <p class="text-gray-500 text-xs line-clamp-3 mb-4">
                                {{ strip_tags($item->content) }}
                            </p>
                        </div>
                        <div class="flex justify-between items-center text-xs">
                            <a href="#" class="text-yellow-500 font-bold hover:underline">Baca selengkapnya</a>
                            <span class="text-gray-400">...</span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-4 text-center text-gray-500 py-8">Belum ada berita lainnya.</p>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $otherNews->links() }}
        </div>

    </div>

@endsection