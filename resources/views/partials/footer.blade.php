<footer class="mt-16 border-t bg-white">
  <div class="container mx-auto px-4 md:px-8 py-10 grid md:grid-cols-3 gap-6">
    <div>
      <h4 class="font-semibold text-lg">KopiKenangan</h4>
      <p class="text-sm text-gray-600 mt-3">Nikmati kopi terbaik dengan racikan barista profesional. Pesan online atau ambil di gerai terdekat.</p>
    </div>

    <div>
      <h5 class="font-semibold">Menu Cepat</h5>
      <ul class="mt-3 text-sm text-gray-600 space-y-2">
        <li><a href="{{ route('menu') }}">Semua Menu</a></li>
        <li><a href="{{ route('order') }}">Order Sekarang</a></li>
        <li><a href="{{ route('cart.index') }}">Keranjang</a></li>
      </ul>
    </div>

    <div>
      <h5 class="font-semibold">Kontak</h5>
      <p class="text-sm text-gray-600 mt-3">support@kopikenangan.local</p>
      <p class="text-sm text-gray-600">+62 812 3456 7890</p>
    </div>
  </div>
  <div class="text-center py-4 text-sm text-gray-500">© {{ date('Y') }} KopiKenangan — All rights reserved</div>
</footer>
