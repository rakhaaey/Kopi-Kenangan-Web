<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Show cart page
    public function index(Request $req)
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        return view('cart.index', compact('cart','subtotal'));
    }

    // Add item to cart (POST)
    public function add(Request $req)
    {
        $req->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);
        $product = Product::find($req->product_id);
        $size = $req->input('size', 'regular');
        $mult = (float)$req->input('multiplier', 1);
        $price = $product->price * $mult;

        $cart = session()->get('cart', []);
        $key = $product->id . '|' . $size . '|' . md5(json_encode($req->input('meta', [])));
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $req->quantity;
        } else {
            $cart[$key] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $price,
                'quantity' => $req->quantity,
                'meta' => $req->input('meta', []),
                'size' => $size,
            ];
        }
        session()->put('cart', $cart);
        return back()->with('success','Item ditambahkan ke keranjang');
    }

    // Update qty
    public function update(Request $req, $key)
    {
        $qty = (int)$req->quantity;
        $cart = session()->get('cart', []);
        if (isset($cart[$key])) {
            if ($qty <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['quantity'] = $qty;
            }
            session()->put('cart', $cart);
        }
        return back();
    }

    // Remove item
    public function remove(Request $req, $key)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }
        return back()->with('success','Item dihapus');
    }

    // Checkout (create Order)
    public function checkout(Request $req)
    {
        $req->validate([
            'pickup_location' => 'nullable|string|max:255'
        ]);
        $cart = session()->get('cart', []);
        if (empty($cart)) return back()->with('error','Keranjang kosong');

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $tax = round($subtotal * 0.11, 2); // contoh PPN 11%
        $total = $subtotal + $tax;

        $order = Order::create([
            'user_id' => Auth::id(),
            'status' => 'pending',
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'pickup_location' => $req->pickup_location
        ]);

        foreach ($cart as $item) {
            $order->items()->create([
                'product_id' => $item['product_id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'meta' => $item['meta'] ?? [],
                'subtotal' => $item['price'] * $item['quantity']
            ]);
        }

        // kosongkan cart
        session()->forget('cart');

        // redirect ke order success
        return redirect()->route('order.success', $order->id)->with('success','Order berhasil dibuat');
    }

    public function success($orderId)
    {
        $order = Order::with('items')->findOrFail($orderId);
        return view('order.success', compact('order'));
    }
}
