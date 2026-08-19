<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasty Food - @yield('title', 'Website')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Link Font Awesome CDN Gratis -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">

    @yield('header')

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-[#111111] text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            <div>
                <h3 class="text-2xl font-bold mb-4">Tasty Food</h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Tasty Food adalah restoran yang menghadirkan pengalaman kuliner istimewa
                    dengan perpaduan rasa autentik dan sentuhan modern.
                    Berdiri dengan komitmen untuk menyajikan makanan berkualitas tinggi,
                    kami menggunakan bahan-bahan segar yang dipilih secara teliti untuk
                    memastikan setiap hidangan memiliki rasa terbaik.
                </p>
                <div class="flex space-x-3 mt-6">
                    <!-- Ikon Facebook -->
                    <a href="https://cyberlabs.co.id/"
                        class="w-14 h-14 rounded-full">
                        <img src="{{ asset('storage/001-facebook.png') }}" alt="Facebook"
                            class="w-full h-full object-contain">
                    </a>

                    <!-- Ikon Twitter / X -->
                    <a href="https://cyberlabs.co.id/"
                        class="w-14 h-14 rounded-full">
                        <img src="{{ asset('storage/002-twitter.png') }}" alt="Twitter"
                            class="w-full h-full object-contain">
                    </a>
                </div>
            </div>

            <div>
                <h4 class="font-bold mb-4 text-lg">Useful links</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-white">Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white">Tentang</a></li>
                    <li><a href="{{ route('news') }}" class="hover:text-white">Berita</a></li>
                    <li><a href="{{ route('gallery') }}" class="hover:text-white">Galeri</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold mb-4 text-lg">Privacy</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="#" class="hover:text-white">Accessibility</a></li>
                    <li><a href="#" class="hover:text-white">Terms of Service</a></li>
                    <li><a href="#" class="hover:text-white">Privacy Policy</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold mb-4 text-lg">Contact Info</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li class="flex items-center space-x-2">
                        <span class="w-5"><i class="fa-regular fa-envelope"></i></span>
                        <span>tastyfood@gmail.com</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span class="w-5"><i class="fa-solid fa-phone"></i></span>
                        <span>+62 812 3456 7890</span>
                    </li>
                    <li class="flex items-center space-x-2">
                        <span class="w-5"><i class="fa-solid fa-location-dot"></i></span>
                        <span>Kota Bandung, Jawa Barat</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="text-center text-xs text-gray-500 pt-8 border-t border-gray-800">
            Copyright ©{{ date('Y') }} All rights reserved
        </div>
    </footer>

</body>

</html>
