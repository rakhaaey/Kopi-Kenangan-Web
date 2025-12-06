<nav class="bg-white/70 backdrop-blur-md border-b shadow-sm sticky top-0 z-50">
  <div class="container mx-auto px-4 md:px-8 py-3 flex items-center justify-between">
    <a href="{{ route('home') }}" class="flex items-center gap-3">
      <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=80&q=80" class="w-10 h-10 rounded-full object-cover" alt="logo">
      <span class="font-semibold text-lg">KopiKenangan</span>
    </a>

    <div class="hidden md:flex items-center gap-8">
      <a href="{{ route('menu') }}" class="text-gray-700 hover:text-gray-900">Menu</a>
      <a href="{{ route('order') }}" class="text-gray-700 hover:text-gray-900">Order</a>
      <a href="{{ route('cart.index') }}" class="text-gray-700 hover:text-gray-900">Keranjang</a>
      <a href="#" class="ml-4 inline-flex items-center gap-2 bg-primary text-white px-4 py-2 rounded-2xl shadow">Order</a>
    </div>

    <div class="md:hidden">
      <a href="{{ route('order') }}" class="inline-flex items-center gap-2 bg-primary text-white px-3 py-2 rounded-full shadow">Order</a>
    </div>
  </div>
</nav>
