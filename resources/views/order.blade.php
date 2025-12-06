@extends('layouts.app')
@section('title','Order')
@section('content')

<div class="grid gap-6 md:grid-cols-3">

  <div class="md:col-span-2">
    <h1 class="text-2xl font-bold">Buat Pesanan</h1>
    <p class="text-gray-500 mt-1">Pilih ukuran, topping, dan jumlah seperti di aplikasi.</p>

    <div class="mt-6 space-y-6">
      @foreach($products as $p)
      <div class="card order-item flex gap-4" data-price="{{ $p->price }}" id="product-{{ $p->id }}">
        
        <img src="{{ $p->image }}" class="w-28 h-28 object-cover rounded-lg">

        <div class="flex-1">

          <div class="flex justify-between items-start">
            <div>
              <h3 class="font-semibold">{{ $p->name }}</h3>
              <div class="text-sm text-gray-500">{{ $p->category }}</div>
            </div>
            <div class="text-lg font-bold">
              IDR {{ number_format($p->price,0) }}
            </div>
          </div>

          {{-- FORM ADD TO CART --}}
          <form action="{{ route('cart.add') }}" method="POST" class="mt-3 flex flex-col md:flex-row md:items-center gap-3 add-form">
            @csrf

            {{-- Hidden input to send correct data --}}
            <input type="hidden" name="product_id" value="{{ $p->id }}">
            <input type="hidden" name="size" value="regular" class="size-input">
            <input type="hidden" name="multiplier" value="1" class="multiplier-input">
            <input type="hidden" name="meta" value="{}">
            <input type="hidden" name="price" value="{{ $p->price }}">

            {{-- SIZE SELECTOR --}}
            <select class="size-select rounded-full border px-3 py-2">
              <option value="regular" data-multiplier="1">Regular</option>
              <option value="large" data-multiplier="1.25">Large (+25%)</option>
              <option value="xlarge" data-multiplier="1.5">X-Large (+50%)</option>
            </select>

            {{-- QTY CONTROLLER --}}
            <div class="qty-control flex items-center gap-2">
              <button type="button" class="dec px-3 py-1 rounded-full border">-</button>

              <input type="number" 
                     name="quantity"
                     class="qty-input w-14 text-center rounded-lg border" 
                     value="1" 
                     min="1">

              <button type="button" class="inc px-3 py-1 rounded-full border">+</button>
            </div>

            {{-- SUBMIT BUTTON --}}
            <button type="submit" class="add-to-cart px-3 py-2 rounded-2xl border">
              Tambah
            </button>

          </form>
          {{-- END FORM --}}

        </div>
      </div>
      @endforeach
    </div>
  </div>

  <div class="hidden md:block">
    @include('partials.order-summary')
  </div>

</div>

<!-- Mobile sticky summary -->
<div class="fixed bottom-4 left-1/2 transform -translate-x-1/2 w-11/12 md:hidden">
  <div class="card flex items-center justify-between">
    <div>
      <div class="text-sm">Subtotal</div>
      <div class="font-semibold">IDR <span id="summary-total">0</span></div>
    </div>
    <div>
      <a href="/cart" class="btn-primary px-4 py-2">Checkout</a>
    </div>
  </div>
</div>

@endsection
