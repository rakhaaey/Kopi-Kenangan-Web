<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Kopi Kenangan - Modern') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
    </head>
    
    {{-- Background Body Modern: Abu-abu Muda (#F9FAFB) --}}
    <body class="bg-gray-50 dark:bg-gray-900 antialiased font-sans">
        
        {{-- 1. Navbar Modern --}}
        <x-navbar /> 

        <main>
            {{-- 2. Hero Section Modern --}}
            <x-hero-section /> 

            {{-- --- Section: Best Sellers --- --}}
            <section class="max-w-7xl mx-auto mt-28 px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-10">🔥 Best Sellers</h2>

                {{-- Data produk dummy (hanya untuk tampilan) --}}
                @php
                    $bestSellers = [
                        ['id' => 1, 'name' => 'Kopi Kenangan Mantan', 'price' => 28000, 'image_url' => 'images/kopi-mantan.jpg', 'is_popular' => true],
                        ['id' => 2, 'name' => 'Kenangan Latte', 'price' => 25000, 'image_url' => 'images/kenangan-latte.jpg', 'is_popular' => true],
                        ['id' => 3, 'name' => 'Teh Tarik Manis', 'price' => 18000, 'image_url' => 'images/teh-tarik.jpg', 'is_popular' => false],
                        ['id' => 4, 'name' => 'Salted Caramel', 'price' => 30000, 'image_url' => 'images/salted-caramel.jpg', 'is_popular' => true],
                    ];
                @endphp

                {{-- Menggunakan Product Card Component (Asumsikan Anda sudah buat x-product-card) --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-8">
                    @foreach ($bestSellers as $product)
                        {{-- Gunakan kode Product Card yang saya berikan sebelumnya --}}
                        <x-product-card :product="$product" /> 
                    @endforeach
                </div>
            </section>
            
        </main>
        
        {{-- Footer Sederhana --}}
        <footer class="mt-24 py-8 border-t border-gray-200 dark:border-gray-700 w-full">
            <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-500 dark:text-gray-400">
                &copy; {{ date('Y') }} KopiKenangan. All rights reserved. | <a href="#" class="hover:underline">Privacy Policy</a>
            </div>
        </footer>

    </body>
</html>