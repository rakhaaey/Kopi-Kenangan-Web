@extends('layouts.app')
@section('title','Order Success')
@section('content')
<div class="max-w-3xl mx-auto py-8">
  <div class="card">
    <h2 class="text-2xl font-bold">Terima kasih! Pesanan Anda diterima.</h2>
    <p class="mt-2">Order ID: <strong>#{{ $order->id }}</strong></p>
    <p>Status: <strong>{{ ucfirst($order->status) }}</strong></p>
    <div class="mt-4">
      <h3 class="font-semibold">Rincian:</h3>
      <ul class="mt-2 space-y-2">
        @foreach($order->items as $it)
          <li>{{ $it->quantity }} x {{ $it->name }} — IDR {{ number_format($it->subtotal,0) }}</li>
        @endforeach
      </ul>
      <div class="mt-3 text-right">
        <div>Subtotal: IDR {{ number_format($order->subtotal,0) }}</div>
        <div>Tax: IDR {{ number_format($order->tax,0) }}</div>
        <div class="font-bold text-lg">Total: IDR {{ number_format($order->total,0) }}</div>
      </div>
    </div>
  </div>
</div>
@endsection
