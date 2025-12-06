@extends('layouts.app')
@section('title','Admin - Products')
@section('content')
<div class="max-w-6xl mx-auto py-8">
  <div class="flex justify-between items-center">
    <h1 class="text-2xl font-bold">Products</h1>
    <a href="{{ route('admin.products.create') }}" class="btn-primary">Tambah Product</a>
  </div>

  <div class="mt-6 grid md:grid-cols-3 gap-6">
    @foreach($products as $p)
      <div class="card">
        <img src="{{ $p->image }}" class="w-full h-40 object-cover rounded-lg">
        <h3 class="mt-2 font-semibold">{{ $p->name }}</h3>
        <div class="mt-2 flex justify-between">
          <a href="{{ route('admin.products.edit', $p) }}" class="px-3 py-1 rounded border">Edit</a>
          <form action="{{ route('admin.products.destroy', $p) }}" method="POST">@csrf @method('DELETE')<button class="px-3 py-1 rounded border text-red-600">Hapus</button></form>
        </div>
      </div>
    @endforeach
  </div>

  <div class="mt-6">{{ $products->links() }}</div>
</div>
@endsection
