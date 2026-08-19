@extends('layouts.app')

@section('title', 'Galeri Kami')

@section('header')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- WRAPPER ALPINE JS HEADER --}}
    <div x-data="{ scrolled: false }" @scroll.window="scrolled = (window.scrollY > 150)"
        class="relative bg-black text-white bg-cover bg-center flex flex-col justify-between"
        style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('/storage/Group 7.png'); padding: 20px 20px 160px 20px;">

        {{-- ================= 1. NAVBAR UTAMA / ASLI ================= --}}
        <nav x-data="{ open: false }" class="relative max-w-7xl mx-auto w-full px-6 py-2 flex justify-between items-center z-50">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold uppercase tracking-widest text-white shrink-0 hover:opacity-80 transition">
                Tasty Food
            </a>

            {{-- MENU DESKTOP --}}
            <div class="menu-desktop hidden md:flex items-center space-x-8 text-sm font-semibold tracking-wider">
                <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
                <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">TENTANG</a>
                <a href="{{ route('news') }}" class="hover:text-yellow-400 transition">BERITA</a>
                <a href="{{ route('gallery') }}" class="text-yellow-400 font-bold pb-1">GALERI</a>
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
                <a href="{{ route('news') }}" class="hover:text-yellow-400 transition">BERITA</a>
                <a href="{{ route('gallery') }}" class="text-yellow-400 font-extrabold">GALERI</a>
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
                    <a href="{{ route('news') }}" class="hover:text-yellow-400 transition">BERITA</a>
                    <a href="{{ route('gallery') }}" class="text-yellow-400 font-extrabold">GALERI</a>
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
                <a href="{{ route('news') }}" class="hover:text-yellow-400 transition">BERITA</a>
                <a href="{{ route('gallery') }}" class="text-yellow-400 font-extrabold">GALERI</a>
                <a href="{{ route('contact') }}" class="hover:text-yellow-400 transition">KONTAK</a>
            </div>
        </div>

        {{-- JUDUL HEADER --}}
        <div class="max-w-7xl mx-auto w-full px-6 pt-16 relative z-0">
            <h1 class="text-3xl md:text-4xl font-extrabold uppercase tracking-wide max-w-4xl leading-tight">
                GALERI KAMI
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
<!-- Swiper CSS & JS CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<style>
    /* Style kustom tombol navigasi Swiper agar sesuai desain kamu */
    .swiper-button-next, .swiper-button-prev {
        background-color: #ffffff;
        color: #000000;
        width: 48px;
        height: 48px;
        border: 8px solid #ffffff;
        border-radius: 50%;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        transition: transform 0.2s;
    }
    .swiper-button-next::after, .swiper-button-prev::after {
        font-size: 16px;
        font-weight: 900;
    }
    .swiper-button-next:hover, .swiper-button-prev:hover {
        transform: scale(1.1);
    }
    .swiper-button-next:active, .swiper-button-prev:active {
        transform: scale(0.95);
    }
</style>

<div class="max-w-6xl mx-auto px-6 py-12">

    <!-- SLIDER CAROUSEL TEMPLATE SWIPER -->
    @if($galleries->count() > 0)
    <div class="relative bg-amber-500 rounded-3xl p-8 mb-16 shadow-inner">
        
        <div class="swiper gallery-slider rounded-2xl">
            <div class="swiper-wrapper">
                @foreach($galleries as $item)
                <div class="swiper-slide flex items-center justify-center">
                    <img src="{{ Storage::url($item->image) }}" 
                         alt="{{ $item->title ?? 'Galeri Banner' }}" 
                         class="max-h-80 w-full max-w-3xl object-cover rounded-2xl shadow-xl">
                </div>
                @endforeach
            </div>

            <!-- Tombol Navigasi Kiri & Kanan -->
            @if($galleries->count() > 1)
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            @endif
        </div>

    </div>
    @endif

    <!-- GRID GALERI FOTO -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @forelse($galleries as $item)
        <div class="overflow-hidden rounded-2xl shadow-sm aspect-square bg-gray-100">
            <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title ?? 'Galeri' }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
        </div>
        @empty
        <p class="col-span-4 text-center text-gray-500 py-12 font-medium">Belum ada foto galeri.</p>
        @endforelse
    </div>

    <!-- PAGINATION LINKS -->
    <div class="mt-16 flex justify-center">
        {{ $galleries->links() }}
    </div>

</div>

<!-- Inisialisasi Swiper Slider -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Swiper('.gallery-slider', {
            loop: true,
            speed: 600,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    });
</script>
@endsection