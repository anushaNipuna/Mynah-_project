<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function add(Request $request, Product $product)
    {
        $quantity = max(1, (int) $request->input('quantity', 1));

        $cart = Cart::firstOrNew([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        $cart->quantity = $cart->exists ? $cart->quantity + $quantity : $quantity;
        $cart->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Product added to cart.']);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart.');
    }

    public function index()
    {
        $items = Cart::with('product')->where('user_id', Auth::id())->get();
        $total = $items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        return view('cart', compact('items', 'total'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'quantities' => ['array'],
        ]);

        foreach ($request->input('quantities', []) as $id => $quantity) {
            $cartItem = Cart::where('id', $id)->where('user_id', Auth::id())->first();

            if ($cartItem && is_numeric($quantity) && $quantity > 0) {
                $cartItem->update(['quantity' => (int) $quantity]);
            } elseif ($cartItem && is_numeric($quantity) && $quantity <= 0) {
                $cartItem->delete();
            }
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }

    public function remove($id)
    {
        $cartItem = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $cartItem->delete();

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function adminIndex()
    {
        $items = Cart::with(['user', 'product.category'])->latest()->paginate(15);

        return view('admin.carts.index', compact('items'));
    }
}
