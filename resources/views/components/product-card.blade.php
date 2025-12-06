@props(['product'])

<a href="/products/{{ $product['id'] }}" class="block bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition duration-300 overflow-hidden group">
    <div class="relative aspect-[4/5] overflow-hidden">
        {{-- Gambar Produk --}}
        <img 
            src="{{ asset($product['image_url']) }}" 
            alt="{{ $product['name'] }}" 
            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
        >
        
        {{-- Label Popular --}}
        @if ($product['is_popular'])
            <span class="absolute top-3 left-3 bg-yellow-500 text-gray-900 text-xs font-semibold px-3 py-1 rounded-full shadow-md">
                Popular
            </span>
        @endif
    </div>

    <div class="p-4">
        <h3 class="text-base font-semibold text-gray-900 dark:text-white truncate">
            {{ $product['name'] }}
        </h3>
        <p class="mt-1 text-sm font-bold text-indigo-600">
            IDR {{ number_format($product['price'], 0, ',', '.') }}
        </p>
    </div>
</a>