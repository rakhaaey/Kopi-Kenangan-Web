<?php
namespace App\Http\Controllers;

use App\Models\Product;

class MenuController extends Controller
{
  public function index()
  {
    $products = Product::orderBy('category')->get();
    return view('menu', compact('products'));
  }
}
