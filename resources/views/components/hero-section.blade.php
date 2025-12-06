@php
    $heroProduct = [
        'name' => 'Kopi Kenangan Mantan',
        'price' => 28000,
        'image_url' => 'images/kopi-mantan-thumb.png',
    ];
@endphp

<section class="bg-white pt-20 pb-28 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-start justify-between gap-16">

        {{-- KIRI --}}
        <div class="lg:w-5/12 text-center lg:text-left">

            <h1 class="text-5xl md:text-6xl font-sans tracking-tight text-gray-900 leading-tight">
                Nikmati Kopi Terbaik —
                <span class="text-yellow-500 font-extrabold">Pesan & Ambil</span>
            </h1>

            <p class="mt-4 text-lg text-gray-600 max-w-md mx-auto lg:mx-0">
                Koleksi signature, minuman es, dan cemilan untuk menemani harimu.
            </p>

            <div class="mt-10 flex justify-center lg:justify-start space-x-4">
                <a href="/menu" class="px-7 py-3 text-base font-medium rounded-lg text-white bg-indigo-700">Lihat Menu</a>
                <a href="/order-now" class="px-7 py-3 text-base font-medium rounded-lg text-indigo-700 border border-indigo-200">Order Sekarang</a>
            </div>

        </div>

        {{-- KANAN --}}
        <div class="w-full h-[350px] bg-white rounded-3xl shadow-md overflow-hidden">
    <img 
        src="{{ asset('img/hero-coffee.jpg') }}" 
        class="w-full h-full object-cover"
        alt="hero coffee"
    >
</div>


            {{-- PRODUCT CARD --}}
            <div class="absolute bottom-[-30px] left-1/2 transform -translate-x-1/2 w-11/12 p-4 bg-white rounded-xl shadow-xl flex items-center justify-between z-10">
                <div class="flex items-center space-x-3">
                    <img class="w-10 h-10 rounded-lg" src="{{ asset($heroProduct['image_url']) }}" alt="{{ $heroProduct['name'] }}">
                    <div>
                        <span class="font-semibold text-gray-900">{{ $heroProduct['name'] }}</span>
                        <p class="text-sm text-gray-500">IDR {{ number_format($heroProduct['price'], 0, ',', '.') }}</p>
                    </div>
                </div>
                <a href="/order/1" class="px-4 py-2 text-sm font-medium rounded-lg text-white bg-indigo-700">Order</a>
            </div>

        </div>

    </div>
</section>
