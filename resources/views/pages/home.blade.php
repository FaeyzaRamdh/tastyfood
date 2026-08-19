@extends('layouts.app')

@section('title', 'Home')

@section('header')
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <div class="relative min-h-screen bg-gray-100 flex flex-col justify-between overflow-x-hidden">

        {{-- NAV BAR RESPONSIVE --}}
        <nav x-data="{ open: false }" class="max-w-7xl mx-auto px-6 pt-6 pb-2 w-full relative z-50">
            <div class="flex items-center justify-between">

                {{-- KELOMPOK LOGO + MENU (SEMUA SEJAJAR DI KIRI) --}}
                <div class="flex items-center gap-6 md:gap-10 lg:gap-14">

                    {{-- LOGO --}}
                    <a href="{{ route('home') }}"
                        class="text-xl sm:text-2xl font-extrabold uppercase tracking-widest text-black shrink-0 relative z-50">
                        Tasty Food
                    </a>

                    {{-- MENU DESKTOP (TERMASUK MENU LOGIN) --}}
                    <div class="menu-desktop hidden md:flex items-center gap-5 lg:gap-7 text-xs sm:text-sm font-bold tracking-wider text-gray-800 relative z-50">
                        <a href="{{ route('home') }}" class="text-black font-extrabold hover:text-gray-600">HOME</a>
                        <a href="{{ route('about') }}" class="hover:text-black transition">TENTANG</a>
                        <a href="{{ route('news') }}" class="hover:text-black transition">BERITA</a>
                        <a href="{{ route('gallery') }}" class="hover:text-black transition">GALERI</a>
                        <a href="{{ route('contact') }}" class="hover:text-black transition">KONTAK</a>
                        <a href="{{ route('login') }}" class="hover:text-black transition">LOGIN</a>
                    </div>

                </div>

                {{-- TOMBOL HAMBURGER MOBILE --}}
                <button @click="open = !open" type="button"
                    class="btn-hamburger md:hidden text-black focus:outline-none p-2 rounded-lg hover:bg-gray-200 transition relative z-50">
                    <svg x-show="!open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg x-show="open" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>

            </div>

            {{-- DROPDOWN MOBILE --}}
            <div x-show="open" x-transition @click.outside="open = false"
                class="md:hidden absolute top-full left-6 right-6 mt-2 bg-white p-6 rounded-2xl shadow-xl border border-gray-100 flex flex-col space-y-4 text-sm font-bold text-gray-700 z-50">
                <a href="{{ route('home') }}" class="text-black font-extrabold">HOME</a>
                <a href="{{ route('about') }}" class="hover:text-black">TENTANG</a>
                <a href="{{ route('news') }}" class="hover:text-black">BERITA</a>
                <a href="{{ route('gallery') }}" class="hover:text-black">GALERI</a>
                <a href="{{ route('contact') }}" class="hover:text-black">KONTAK</a>
                <a href="{{ route('login') }}" class="hover:text-black">LOGIN</a>
            </div>
        </nav>

        {{-- CONTAINER UTAMA HERO --}}
        <div class="max-w-7xl mx-auto px-6 w-full py-4 relative z-10 my-auto">

            <div class="w-full lg:w-[50%] space-y-6 text-left relative z-20 mt-[-40px] lg:mt-[-20px]">
                <div class="w-24 sm:w-32 lg:w-[180px] h-1 bg-black"></div>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold text-black leading-tight">
                    HEALTHY <br>
                    <span class="tracking-wide">TASTY FOOD</span>
                </h1>

                <p class="text-gray-600 text-xs sm:text-sm leading-relaxed max-w-xl">
                    Tasty Food menghadirkan hidangan lezat dengan bahan berkualitas dan
                    resep pilihan yang memadukan cita rasa lokal dan internasional.
                </p>

                <div>
                    <a href="{{ route('about') }}"
                        class="inline-block bg-black text-white text-xs font-bold uppercase tracking-wider px-8 py-4 rounded hover:bg-gray-800 transition">
                        TENTANG KAMI
                    </a>
                </div>
            </div>

            {{-- PIRING MOBILE --}}
            <div class="plate-mobile w-full mt-12 justify-center relative z-10 pointer-events-none">
                <img src="{{ asset('storage/img-5.png') }}" alt="Tasty Food Plate"
                    class="w-[250px] sm:w-[350px] h-auto object-contain drop-shadow-xl">
            </div>

            {{-- PIRING DESKTOP --}}
            <div class="plate-desktop absolute z-0 pointer-events-none" style="top: -420px; right: -300px;">
                <img src="{{ asset('storage/img-5.png') }}" alt="Tasty Food Plate"
                    style="width: 800px !important; max-width: none !important;"
                    class="h-auto object-contain drop-shadow-xl transition-all duration-300">
            </div>

        </div>

        <div class="pb-6"></div>

    </div>

    {{-- CSS RESPONSIVE --}}
    <style>
        @media (min-width: 1024px) {
            .menu-desktop { display: flex !important; }
            .btn-hamburger { display: none !important; }
            .plate-mobile { display: none !important; }
            .plate-desktop { display: block !important; }
        }

        @media (max-width: 1023px) {
            .menu-desktop { display: none !important; }
            .btn-hamburger { display: block !important; }
            .plate-desktop { display: none !important; }
        }
    </style>
@endsection

@section('content')
    <section class="py-20 bg-white text-center">
        <div class="max-w-4xl mx-auto px-6 space-y-4">
            <h2 class="text-2xl font-extrabold uppercase tracking-wide text-black">TENTANG KAMI</h2>
            <p class="text-black-500 text-sm leading-relaxed">
                Tasty Food adalah restoran yang menghadirkan pengalaman kuliner istimewa
                dengan perpaduan rasa autentik dan sentuhan modern.
                Berdiri dengan komitmen untuk menyajikan makanan berkualitas tinggi,
                kami menggunakan bahan-bahan segar yang dipilih secara teliti untuk
                memastikan setiap hidangan memiliki rasa terbaik.
            </p>
            <div class="w-12 h-0.5 bg-black mx-auto mt-6"></div>
        </div>
    </section>

    <section class="relative py-20 bg-cover bg-center" style="background-image: url('/storage/Group 7.png');">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 lg:gap-6">

            @php
                $images = ['/storage/img-1.png', '/storage/img-2.png', '/storage/img-3.png', '/storage/img-4.png'];
                $titles = ['SALAD SEGAR', 'SALMON PANGGANG', 'MIE AYAM', 'PASTA ITALIA'];
                $descriptions = [
                    'Sayuran segar pilihan dengan dressing minyak zaitun lezat.',
                    'Ikan salmon segar dipanggang dengan rempah-rempah alami.',
                    'Daging ayam pilihan yang empuk dipadukan saus istimewa.',
                    'Pasta autentik cita rasa khas Italia dengan saus gurih.',
                ];
            @endphp

            @for ($i = 0; $i < 4; $i++)
                <div class="bg-white rounded-2xl p-5 pt-8 text-center shadow-lg flex flex-col items-center">
                    <div class="">
                        <img src="{{ $images[$i] }}" alt="{{ $titles[$i] }}"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                    </div>

                    <h3 class="font-extrabold uppercase text-gray-900 tracking-wide text-xs lg:text-sm pt-3 mb-1">
                        {{ $titles[$i] }}
                    </h3>

                    <p class="text-gray-500 text-[11px] lg:text-xs leading-relaxed">
                        {{ $descriptions[$i] }}
                    </p>
                </div>
            @endfor

        </div>
    </section>

    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-2xl font-extrabold uppercase tracking-wide text-black text-center mb-12">BERITA KAMI</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                {{-- 1. BERITA UTAMA --}}
                @if (isset($news[0]))
                    <div class="md:col-span-1 bg-white rounded-2xl overflow-hidden shadow-sm flex flex-col">
                        <img src="{{ Storage::url($news[0]->image) }}" alt="{{ $news[0]->title }}"
                            class="w-full h-64 object-cover">
                        <div class="p-6 flex-grow flex flex-col justify-between space-y-4">
                            <h3 class="font-bold text-lg uppercase text-gray-900 line-clamp-2">{{ $news[0]->title }}</h3>
                            <p class="text-gray-500 text-xs line-clamp-4 leading-relaxed">
                                {{ strip_tags($news[0]->content) }}
                            </p>
                            <a href="{{ route('news') }}"
                                class="text-yellow-500 text-xs font-bold uppercase hover:underline inline-block">
                                Baca selengkapnya
                            </a>
                        </div>
                    </div>
                @endif

                {{-- 2. BERITA KECIL --}}
                @if (count($news) > 1)
                    <div class="md:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach ($news->slice(1) as $item)
                            <div class="bg-white rounded-2xl overflow-hidden shadow-sm flex flex-col justify-between">
                                <img src="{{ Storage::url($item->image) }}" alt="{{ $item->title }}"
                                    class="w-full h-36 object-cover">
                                <div class="p-4 flex-grow flex flex-col justify-between">
                                    <div>
                                        <h4 class="font-bold text-sm uppercase mb-1 line-clamp-1">{{ $item->title }}</h4>
                                        <p class="text-gray-500 text-xs line-clamp-2 mb-3">
                                            {{ strip_tags($item->content) }}
                                        </p>
                                    </div>
                                    <div class="flex justify-between items-center text-xs">
                                        <a href="{{ route('news') }}" class="text-yellow-500 font-bold hover:underline">
                                            Baca selengkapnya
                                        </a>
                                        <span class="text-gray-400">...</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- 3. JIKA DATA BERITA KOSONG --}}
                @if (count($news) == 0)
                    <p class="col-span-3 text-center text-gray-500">Belum ada berita untuk ditampilkan.</p>
                @endif

            </div>
        </div>
    </section>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 text-center space-y-12">
            <h2 class="text-2xl font-extrabold uppercase tracking-wide text-black">GALERI KAMI</h2>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                @forelse($galleries as $item)
                    <div class="aspect-square rounded-2xl overflow-hidden bg-gray-100 shadow-sm">
                        <img src="{{ Storage::url($item->image) }}" alt="Galeri"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                    </div>
                @empty
                    <p class="col-span-3 text-gray-500">Belum ada foto di galeri.</p>
                @endforelse
            </div>

            <div>
                <a href="{{ route('gallery') }}"
                    class="inline-block bg-black text-white text-xs font-bold uppercase tracking-wider px-8 py-4 rounded hover:bg-gray-800 transition">
                    LIHAT MORE GAMBAR
                </a>
            </div>
        </div>
    </section>
@endsection
