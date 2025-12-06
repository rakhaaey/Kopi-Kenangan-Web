<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class OrderController extends Controller
{
  public function index()
  {
    $products = Product::all();
    return view('order', compact('products'));
  }

  public function submit(Request $req)
  {
    // Demo: dump order payload (replace with real order flow)
    $data = $req->all();
    // Simpan ke DB atau session: (contoh sederhana)
    // Order::create([...]);
    return redirect()->route('home')->with('success', 'Order placed (demo). Data: ' . json_encode($data));
  }
}
