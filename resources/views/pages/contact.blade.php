@extends('layouts.app')

@section('title', 'Kontak Kami')

@section('header')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- WRAPPER ALPINE JS HEADER --}}
    <div x-data="{ scrolled: false }" @scroll.window="scrolled = (window.scrollY > 150)"
        class="relative bg-black text-white bg-cover bg-center flex flex-col justify-between"
        style="background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)), url('/storage/Group 7.png'); padding: 40px 20px 200px 20px;">

        {{-- ================= 1. NAVBAR UTAMA / ASLI ================= --}}
        <div x-data="{ open: false }" class="relative w-full z-50">
            <nav class="max-w-7xl mx-auto w-full px-6 py-2 flex justify-between items-center relative z-50">
                <a href="{{ route('home') }}" class="text-2xl font-extrabold uppercase tracking-widest text-white shrink-0 hover:opacity-80 transition">
                    Tasty Food
                </a>

                {{-- MENU DESKTOP --}}
                <div class="menu-desktop hidden md:flex items-center space-x-8 text-sm font-semibold tracking-wider">
                    <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
                    <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">TENTANG</a>
                    <a href="{{ route('news') }}" class="hover:text-yellow-400 transition">BERITA</a>
                    <a href="{{ route('gallery') }}" class="hover:text-yellow-400 transition">GALERI</a>
                    <a href="{{ route('contact') }}" class="text-yellow-400 font-bold pb-1">KONTAK</a>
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
            </nav>

            {{-- DROPDOWN UTAMA --}}
            <div x-show="open" x-transition @click.outside="open = false" x-cloak
                class="md:hidden absolute top-full left-0 right-0 w-full mt-4 bg-black text-white p-6 rounded-2xl shadow-2xl border border-gray-800 flex flex-col space-y-4 text-sm font-bold z-[9999]">
                <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
                <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">TENTANG</a>
                <a href="{{ route('news') }}" class="hover:text-yellow-400 transition">BERITA</a>
                <a href="{{ route('gallery') }}" class="hover:text-yellow-400 transition">GALERI</a>
                <a href="{{ route('contact') }}" class="text-yellow-400 font-extrabold">KONTAK</a>
            </div>
        </div>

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
            class="fixed top-0 left-0 w-full bg-black text-white shadow-2xl border-b border-gray-800 z-[100] py-4">

            {{-- BARIS NAVBAR --}}
            <div class="max-w-7xl mx-auto px-6 flex items-center justify-between relative">
                <a href="{{ route('home') }}"
                    class="text-xl sm:text-2xl font-extrabold uppercase tracking-widest text-white shrink-0 hover:opacity-80 transition">
                    Tasty Food
                </a>

                <div class="menu-desktop hidden md:flex items-center space-x-8 text-sm font-semibold tracking-wider text-gray-300">
                    <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
                    <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">TENTANG</a>
                    <a href="{{ route('news') }}" class="hover:text-yellow-400 transition">BERITA</a>
                    <a href="{{ route('gallery') }}" class="hover:text-yellow-400 transition">GALERI</a>
                    <a href="{{ route('contact') }}" class="text-yellow-400 font-extrabold">KONTAK</a>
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

                {{-- DROPDOWN STICKY --}}
                <div x-show="openSticky" x-transition @click.outside="openSticky = false" x-cloak
                    class="md:hidden absolute top-full left-0 right-0 w-full mt-4 bg-black text-white p-6 rounded-2xl shadow-2xl border border-gray-800 flex flex-col space-y-4 text-sm font-bold z-[9999]">
                    <a href="{{ route('home') }}" class="hover:text-yellow-400 transition">HOME</a>
                    <a href="{{ route('about') }}" class="hover:text-yellow-400 transition">TENTANG</a>
                    <a href="{{ route('news') }}" class="hover:text-yellow-400 transition">BERITA</a>
                    <a href="{{ route('gallery') }}" class="hover:text-yellow-400 transition">GALERI</a>
                    <a href="{{ route('contact') }}" class="text-yellow-400 font-extrabold">KONTAK</a>
                </div>
            </div>
        </div>

        {{-- JUDUL HEADER --}}
        <div class="max-w-7xl mx-auto w-full px-6 pt-16 relative z-0">
            <h1 class="text-3xl md:text-4xl font-extrabold uppercase tracking-wide max-w-4xl leading-tight">
                KONTAK KAMI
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

    @if (session('success'))
        <div class="max-w-5xl mx-auto px-6 pt-12">
            <div
                class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl text-sm font-bold text-center">
                {{ session('success') }}
            </div>
        </div>
    @elseif(session('error'))
        <div class="max-w-5xl mx-auto px-6 pt-12">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl text-sm font-bold text-center">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <section class="max-w-5xl mx-auto px-6 pt-16 pb-16">
        <h2 class="text-2xl font-black uppercase mb-10 pb-16">KONTAK KAMI</h2>

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-6">
                    <div>
                        <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Subject" required
                            class="w-full border @error('subject') border-red-500 @else border-gray-300 @enderror rounded-2xl p-4 text-sm focus:outline-none focus:border-black transition">
                        @error('subject')
                            <p class="text-red-500 text-xs mt-1 ml-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" required
                            class="w-full border @error('name') border-red-500 @else border-gray-300 @enderror rounded-2xl p-4 text-sm focus:outline-none focus:border-black transition">
                        @error('name')
                            <p class="text-red-500 text-xs mt-1 ml-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required
                            class="w-full border @error('email') border-red-500 @else border-gray-300 @enderror rounded-2xl p-4 text-sm focus:outline-none focus:border-black transition">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1 ml-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <textarea name="message" placeholder="Message" required
                        class="w-full h-full min-h-[220px] border @error('message') border-red-500 @else border-gray-300 @enderror rounded-2xl p-4 text-sm focus:outline-none focus:border-black transition resize-none">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-red-500 text-xs mt-1 ml-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8">
                <button type="submit"
                    class="w-full bg-black text-white text-xs font-bold uppercase tracking-widest py-4 rounded-xl hover:bg-gray-800 transition active:scale-[0.99]">
                    KIRIM PESAN
                </button>
            </div>
        </form>
    </section>

    <section class="max-w-5xl mx-auto px-6 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">

            <div class="flex flex-col items-center space-y-3">
                <div class="w-16 h-16 bg-black text-white rounded-full flex items-center justify-center shadow-md overflow-hidden">
                    <img src="{{ asset('storage/Group 66@2x.png') }}">
                </div>
                <h3 class="font-black uppercase text-base tracking-wider pt-2">EMAIL</h3>
                <p class="text-xs text-gray-600 font-medium">admin@tastyfood.com</p>
            </div>
    
            {{-- 2. PHONE --}}
            <div class="flex flex-col items-center space-y-3">
                <div class="w-16 h-16 bg-black text-white rounded-full flex items-center justify-center shadow-md overflow-hidden">
                    <img src="{{ asset('storage/Group 67@2x.png') }}">
                </div>
                <h3 class="font-black uppercase text-base tracking-wider pt-2">PHONE</h3>
                <p class="text-xs text-gray-600 font-medium">+62 812-3456-7890</p>
            </div>

            {{-- 3. LOCATION --}}
            <div class="flex flex-col items-center space-y-3">
                <div class="w-16 h-16 bg-black text-white rounded-full flex items-center justify-center shadow-md overflow-hidden">
                    <img src="{{ asset('storage/Group 68@2x.png') }}">
                </div>
                <h3 class="font-black uppercase text-base tracking-wider pt-2">LOCATION</h3>
                <p class="text-xs text-gray-600 font-medium">Cyberlabs, Kota Bandung</p>
            </div>

        </div>
    </section>

    <section class="bg-gray-100 py-12">
        <div class="max-w-5xl mx-auto px-6">
            <div class="w-full h-80 md:h-[400px] rounded-3xl overflow-hidden shadow-sm border border-gray-200">
                <iframe class="w-full h-full border-0"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.5588516666503!2d107.66141237489667!3d-6.943206067969796!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e7c381e3c323%3A0x5f5160f6c9796e4b!2sCYBERLABS%20-%20Jasa%20Digital%20Marketing%20%7C%20Jasa%20Pembuatan%20Website%20%7C%20Jasa%20Pembuatan%20Aplikasi!5e0!3m2!1sid!2sid!4v1785391365608!5m2!1sid!2sid"
                    allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin">
                </iframe>
            </div>
        </div>
    </section>

@endsection