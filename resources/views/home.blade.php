@extends('layouts.app')
@section('title','Home')
@section('content')

<!-- HERO -->
<section class="relative">
  <div class="bg-white">
    <div class="container mx-auto px-4 md:px-8 grid md:grid-cols-2 items-center gap-8 py-20">
      <div class="space-y-6">
        <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">Nikmati Kopi Terbaik — <span class="text-[var(--accent)]">Pesan & Ambil</span></h1>
        <p class="text-gray-600 max-w-xl">Koleksi signature, minuman es, dan cemilan untuk menemani harimu. Racikan barista, biji pilihan, dan proses roasting yang teliti.</p>

        <div class="flex gap-4">
          <a href="{{ route('menu') }}" class="btn-primary">Lihat Menu</a>
          <a href="{{ route('order') }}" class="px-4 py-2 rounded-2xl border">Order Sekarang</a>
        </div>

        <div class="mt-6 grid grid-cols-2 gap-4">
          <!-- two feature cards -->
          <div class="card flex items-center gap-4">
            <img src="https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=120&q=60" class="w-16 h-16 rounded-lg object-cover" alt="signature">
            <div>
              <div class="font-semibold">Signature Blend</div>
              <div class="text-sm text-gray-500">Rasa seimbang & konsisten.</div>
            </div>
          </div>

          <div class="card flex items-center gap-4">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=120&q=60" class="w-16 h-16 rounded-lg object-cover" alt="pickup">
            <div>
              <div class="font-semibold">Pickup & Delivery</div>
              <div class="text-sm text-gray-500">Cepat, aman, dan hangat.</div>
            </div>
          </div>
        </div>
      </div>

      <div class="relative">
        <img src="https://images.unsplash.com/photo-1512446733611-9099a758e4f2?auto=format&fit=crop&w=1200&q=80" class="w-full h-96 object-cover rounded-3xl shadow-lg" alt="hero coffee">
        <div class="absolute -bottom-10 left-6 right-6">
          <div class="bg-white rounded-3xl shadow p-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
              <img src="https://images.unsplash.com/photo-1526318472351-c75fcf0706b8?auto=format&fit=crop&w=80&q=60" class="w-14 h-14 rounded-lg object-cover">
              <div>
                <div class="font-semibold">Kopi Kenangan Mantan</div>
                <div class="text-sm text-gray-500">IDR 28.000</div>
              </div>
            </div>
            <a href="{{ route('order') }}#product-1" class="btn-primary">Order</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BEST SELLERS -->
<section class="mt-16">
  <div class="container mx-auto px-4 md:px-8">
    <h2 class="text-2xl font-bold mb-6">Best Sellers</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
      @php
        $best = [
          ['name'=>'Kopi Kenangan Mantan','price'=>28000,'image'=>'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=800&q=80'],
          ['name'=>'Es Kopi Susu','price'=>20000,'image'=>'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80'],
          ['name'=>'Latte Hazelnut','price'=>26000,'image'=>'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=800&q=80'],
          ['name'=>'Caramel Macchiato','price'=>29000,'image'=>'https://images.unsplash.com/photo-1497551060073-4c5ab6435f12?auto=format&fit=crop&w=800&q=80']
        ];
      @endphp

      @foreach($best as $b)
      <div class="card hover:shadow-2xl transition">
        <div class="relative">
          <img src="{{ $b['image'] }}" class="w-full h-40 object-cover rounded-lg" alt="{{ $b['name'] }}">
          <span class="absolute top-3 left-3 bg-yellow-400 text-black px-2 py-1 rounded-full text-xs font-semibold">Popular</span>
        </div>
        <div class="mt-3 flex items-center justify-between">
          <div>
            <div class="font-semibold">{{ $b['name'] }}</div>
            <div class="text-sm text-gray-500">IDR {{ number_format($b['price'],0) }}</div>
          </div>
          <a href="{{ route('order') }}" class="text-sm text-[var(--primary)] font-semibold">Order</a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<!-- SEASONAL -->
<section class="mt-16 bg-gray-50 py-10">
  <div class="container mx-auto px-4 md:px-8">
    <h2 class="text-2xl font-bold mb-6">Seasonal Drinks</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="card">
        <img src="https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=900&q=80" class="w-full h-48 object-cover rounded-lg" alt="affogato">
        <h3 class="mt-3 font-semibold">Affogato</h3>
        <p class="text-sm text-gray-500">Espresso + Vanilla Ice Cream</p>
      </div>
      <div class="card">
        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=900&q=80" class="w-full h-48 object-cover rounded-lg" alt="iced">
        <h3 class="mt-3 font-semibold">Es Kopi Cincau</h3>
        <p class="text-sm text-gray-500">Cincau lembut & kopi dingin</p>
      </div>
      <div class="card">
        <img src="https://images.unsplash.com/photo-1527168027773-0cc890c4f42e?auto=format&fit=crop&w=900&q=80" class="w-full h-48 object-cover rounded-lg" alt="matcha">
        <h3 class="mt-3 font-semibold">Matcha Latte</h3>
        <p class="text-sm text-gray-500">Matcha premium dari Jepang</p>
      </div>
    </div>
  </div>
</section>

<!-- SNACKS -->
<section class="mt-16">
  <div class="container mx-auto px-4 md:px-8">
    <h2 class="text-2xl font-bold mb-6">Snacks & Cakes</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
      @php
        $snacks = [
          ['name'=>'Brownie Lava','price'=>18000,'img'=>'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=900&q=80'],
          ['name'=>'Cheese Cake','price'=>22000,'img'=>'https://images.unsplash.com/photo-1526318472351-c75fcf0706b8?auto=format&fit=crop&w=900&q=80'],
          ['name'=>'Pisang Goreng','price'=>12000,'img'=>'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=900&q=80'],
          ['name'=>'Croissant','price'=>16000,'img'=>'https://images.unsplash.com/photo-1504754524776-8f4f37790ca0?auto=format&fit=crop&w=900&q=80']
        ];
      @endphp

      @foreach($snacks as $s)
        <div class="card">
          <img src="{{ $s['img'] }}" class="w-full h-36 object-cover rounded-lg" alt="{{ $s['name'] }}">
          <div class="mt-3">
            <div class="font-semibold">{{ $s['name'] }}</div>
            <div class="text-sm text-gray-500">IDR {{ number_format($s['price'],0) }}</div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- ABOUT -->
<section class="mt-20 mb-20 bg-gradient-to-r from-white to-gray-50">
  <div class="container mx-auto px-4 md:px-8 grid md:grid-cols-2 gap-8 items-center">
    <div>
      <h2 class="text-3xl font-bold">Mengapa Kopi Kami?</h2>
      <p class="text-gray-600 mt-4">Kami memproses biji kopi terbaik, memanggangnya secara teliti, dan menyajikan dengan racikan barista terlatih. Tujuan kami: konsistensi rasa setiap hari.</p>

      <ul class="mt-6 space-y-3">
        <li class="flex items-start gap-3">
          <div class="w-10 h-10 bg-[var(--primary)] rounded-full flex items-center justify-center text-white font-semibold">1</div>
          <div>
            <div class="font-semibold">Biji Pilihan</div>
            <div class="text-sm text-gray-500">Sourcing langsung dari petani terpilih.</div>
          </div>
        </li>
        <li class="flex items-start gap-3">
          <div class="w-10 h-10 bg-[var(--primary)] rounded-full flex items-center justify-center text-white font-semibold">2</div>
          <div>
            <div class="font-semibold">Racikan Konsisten</div>
            <div class="text-sm text-gray-500">Standarisasi setiap gerai.</div>
          </div>
        </li>
      </ul>
    </div>

    <div>
      <img src="https://images.unsplash.com/photo-1521305916504-4a1121188589?auto=format&fit=crop&w=900&q=80" class="w-full h-72 object-cover rounded-3xl shadow-lg" alt="about coffee">
    </div>
  </div>
</section>

@endsection
