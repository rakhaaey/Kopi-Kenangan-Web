<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function __construct() {
        $this->middleware('auth'); // idealnya middleware is_admin
    }

    public function index() {
        $products = Product::orderBy('created_at','desc')->paginate(12);
        return view('admin.products.index', compact('products'));
    }

    public function create() {
        return view('admin.products.create');
    }

    public function store(Request $req) {
        $data = $req->validate([
            'name'=>'required|string',
            'slug'=>'required|unique:products,slug',
            'price'=>'required|numeric',
            'image'=>'nullable|url',
            'category'=>'nullable|string',
            'description'=>'nullable|string'
        ]);
        $data['featured'] = $req->has('featured');
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success','Product dibuat');
    }

    public function edit(Product $product) {
        return view('admin.products.edit', compact('product'));
    }

    public function update(Request $req, Product $product) {
        $data = $req->validate([
            'name'=>'required|string',
            'slug'=>"required|unique:products,slug,{$product->id}",
            'price'=>'required|numeric',
            'image'=>'nullable|url',
            'category'=>'nullable|string',
            'description'=>'nullable|string'
        ]);
        $data['featured'] = $req->has('featured');
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success','Product diupdate');
    }

    public function destroy(Product $product) {
        $product->delete();
        return back()->with('success','Product dihapus');
    }
}
