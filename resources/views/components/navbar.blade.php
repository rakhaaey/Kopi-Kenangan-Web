<header class="sticky top-0 z-50 bg-white shadow-sm dark:bg-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">

        {{-- Logo Kopi Kenangan (dengan Ikon) --}}
        <div class="flex items-center space-x-2">
            {{-- Placeholder Ikon Kopi (Bisa diganti dengan SVG Logo Anda) --}}
            <svg class="h-6 w-6 text-gray-900" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 15v2m1-16a2 2 0 012 2h3a2 2 0 012 2v10a2 2 0 01-2 2h-3a2 2 0 01-2-2V4m0 0a2 2 0 01-2-2H4a2 2 0 00-2 2v10a2 2 0 002 2h3a2 2 0 002-2V4m0 0H7m2 0H7"/>
            </svg>
            <span class="text-xl font-bold text-gray-900 dark:text-white">KopiKenangan</span>
        </div>

        {{-- Navigasi Utama (Tengah) --}}
        <nav class="hidden md:flex space-x-8 text-sm font-medium">
            <a href="/menu" class="text-gray-600 hover:text-indigo-600 transition duration-150">Menu</a>
            <a href="/order" class="text-gray-600 hover:text-indigo-600 transition duration-150">Order</a>
            <a href="/cart" class="text-gray-600 hover:text-indigo-600 transition duration-150">Keranjang</a>
        </nav>

        {{-- Tombol Order (Kanan) --}}
        <div>
            <a href="/order" class="px-5 py-2 text-sm font-medium rounded-full text-white bg-indigo-600 hover:bg-indigo-700 shadow-md transition duration-150">
                Order
            </a>
        </div>

    </div>
</header>