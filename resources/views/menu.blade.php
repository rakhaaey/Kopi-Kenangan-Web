@extends('layouts.app')
@section('title','Menu')
@section('content')

<div class="container mx-auto px-4 md:px-8 py-10">

    <h2 class="text-3xl font-bold mb-6">Menu Kopi</h2>

    @php
        $menu = [
            [
                'name' => 'Kopi Kenangan Mantan',
                'category' => 'Signature',
                'price' => 28000,
                'best' => true,
                'img' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80'
            ],
            [
                'name' => 'Es Kopi Susu',
                'category' => 'Iced',
                'price' => 20000,
                'best' => true,
                'img' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1200&q=80'
            ],
            [
                'name' => 'Americano',
                'category' => 'Hot',
                'price' => 15000,
                'best' => false,
                'img' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=1200&q=80'
            ],
            [
                'name' => 'Hazelnut Latte',
                'category' => 'Hot',
                'price' => 28000,
                'best' => false,
                'img' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=1200&q=80'
            ],
            [
                'name' => 'Caramel Macchiato',
                'category' => 'Hot',
                'price' => 29000,
                'best' => false,
                'img' => 'https://images.unsplash.com/photo-1504593811423-6dd665756598?auto=format&fit=crop&w=1200&q=80'
            ],
            [
                'name' => 'Vanilla Latte',
                'category' => 'Hot',
                'price' => 26000,
                'best' => false,
                'img' => 'https://images.unsplash.com/photo-1520880867055-1e30d1cb001c?auto=format&fit=crop&w=1200&q=80'
            ],
            [
                'name' => 'Choco Cream',
                'category' => 'Dessert',
                'price' => 22000,
                'best' => false,
                'img' => 'https://images.unsplash.com/photo-1590080875692-2eaf7e3b9ec1?auto=format&fit=crop&w=1200&q=80'
            ],
            [
                'name' => 'Mocha',
                'category' => 'Hot',
                'price' => 26000,
                'best' => false,
                'img' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80'
            ],
        ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        @foreach($menu as $item)
            <div class="card p-3 shadow rounded-2xl bg-white">
                
                <div class="relative">
                    <img src="{{ $item['img'] }}" 
                         class="w-full h-40 object-cover rounded-xl"
                         alt="{{ $item['name'] }}">
                    
                    @if($item['best'])
                        <span class="absolute top-3 left-3 bg-yellow-400 text-black px-3 py-1 rounded-full text-xs font-semibold">
                            Best
                        </span>
                    @endif
                </div>

                <div class="mt-3">
                    <div class="font-semibold text-lg">{{ $item['name'] }}</div>
                    <div class="text-sm text-gray-500">{{ $item['category'] }}</div>
                </div>

                <div class="mt-2 flex items-center justify-between">
                    <div class="font-semibold">IDR {{ number_format($item['price'],0) }}</div>
                    <a href="{{ route('order') }}" class="text-[var(--primary)] font-semibold">Order</a>
                </div>
            </div>
        @endforeach

    </div>

</div>

@endsection
