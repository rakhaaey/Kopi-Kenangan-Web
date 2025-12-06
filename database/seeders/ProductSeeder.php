<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder {
  public function run() {
    $items = [
      ['name'=>'Kopi Kenangan Mantan','slug'=>'kopi-mantan','price'=>28000,'category'=>'Signature','image'=>'https://images.unsplash.com/photo-1470337458703-46ad1756a187?auto=format&fit=crop&w=800&q=80','featured'=>true],
      ['name'=>'Es Kopi Susu','slug'=>'es-kopi-susu','price'=>20000,'category'=>'Iced','image'=>'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80','featured'=>true],
      ['name'=>'Americano','slug'=>'americano','price'=>15000,'category'=>'Hot','image'=>'https://images.unsplash.com/photo-1558874781-3e0b46aaf0c1?auto=format&fit=crop&w=800&q=80','featured'=>false],
      ['name'=>'Hazelnut Latte','slug'=>'hazelnut-latte','price'=>28000,'category'=>'Hot','image'=>'https://images.unsplash.com/photo-1536520002442-39764a41e138?auto=format&fit=crop&w=800&q=80','featured'=>false],
      ['name'=>'Caramel Macchiato','slug'=>'caramel-macchiato','price'=>29000,'category'=>'Hot','image'=>'https://images.unsplash.com/photo-1497551060073-4c5ab6435f12?auto=format&fit=crop&w=800&q=80','featured'=>false],
      ['name'=>'Vanilla Latte','slug'=>'vanilla-latte','price'=>26000,'category'=>'Hot','image'=>'https://images.unsplash.com/photo-1524758631624-e2822e304c36?auto=format&fit=crop&w=800&q=80','featured'=>false],
      ['name'=>'Choco Cream','slug'=>'choco-cream','price'=>22000,'category'=>'Dessert','image'=>'https://images.unsplash.com/photo-1512643027874-4e5c8b14e9ef?auto=format&fit=crop&w=800&q=80','featured'=>false],
      ['name'=>'Mocha','slug'=>'mocha','price'=>26000,'category'=>'Hot','image'=>'https://images.unsplash.com/photo-1541167760496-1628856ab772?auto=format&fit=crop&w=800&q=80','featured'=>false],
      ['name'=>'Matcha Latte','slug'=>'matcha-latte','price'=>30000,'category'=>'Special','image'=>'https://images.unsplash.com/photo-1527168027773-0cc890c4f42e?auto=format&fit=crop&w=800&q=80','featured'=>false],
      ['name'=>'Cappuccino','slug'=>'cappuccino','price'=>23000,'category'=>'Hot','image'=>'https://images.unsplash.com/photo-1511920170033-f8396924c348?auto=format&fit=crop&w=800&q=80','featured'=>false],
      ['name'=>'Latte Signature','slug'=>'latte-signature','price'=>25000,'category'=>'Signature','image'=>'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=800&q=80','featured'=>true],
      ['name'=>'Irish Cream Coffee','slug'=>'irish-cream-coffee','price'=>32000,'category'=>'Special','image'=>'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=800&q=80','featured'=>false]
    ];

    foreach ($items as $i) Product::create($i);
  }
}
