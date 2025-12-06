@extends('layouts.app')
@section('title','Keranjang')
@section('content')
<div class="max-w-4xl mx-auto py-8">
  <h1 class="text-2xl font-bold mb-4">Keranjang</h1>

  @if(empty($cart))
    <div class="card">Keranjang Anda kosong.</div>
  @else
    <div class="space-y-4">
      @foreach($cart as $key => $item)
        <div class="card flex items-center gap-4">
          <div class="flex-1">
            <div class="flex justify-between items-center">
              <div>
                <div class="font-semibold">{{ $item['name'] }}</div>
                <div class="text-sm text-gray-500">Ukuran: {{ $item['size'] ?? '-' }}</div>
                @if(!empty($item['meta']))
                  <div class="text-sm text-gray-500">Notes: {{ json_encode($item['meta']) }}</div>
                @endif
              </div>
              <div class="text-right">
                <div class="font-bold">IDR {{ number_format($item['price'],0) }}</div>
                <div class="text-sm text-gray-500">x{{ $item['quantity'] }}</div>
              </div>
            </div>

            <div class="mt-3 flex items-center gap-2">
              <form action="{{ route('cart.update', $key) }}" method="POST">
                @csrf
                <input type="number" min="0" name="quantity" value="{{ $item['quantity'] }}" class="w-20 rounded border px-2 py-1" />
                <button class="ml-2 px-3 py-1 rounded-2xl border">Update</button>
              </form>

              <form action="{{ route('cart.remove', $key) }}" method="POST">
                @csrf
                <button class="ml-2 px-3 py-1 rounded-2xl border text-red-600">Hapus</button>
              </form>
            </div>
          </div>
        </div>
      @endforeach

      <div class="text-right">
        <div class="text-lg">Subtotal: <span class="font-semibold">IDR {{ number_format($subtotal,0) }}</span></div>
        <div class="mt-3">
          @auth
            <form action="{{ route('checkout') }}" method="POST">
              @csrf
              <input type="text" name="pickup_location" placeholder="Lokasi ambil (opsional)" class="rounded border px-3 py-2 w-1/2" />
              <button class="btn-primary ml-3">Checkout</button>
            </form>
          @else
            <a href="{{ route('login') }}" class="btn-primary">Login untuk Checkout</a>
          @endauth
        </div>
      </div>
    </div>
  @endif
</div>
@endsection
