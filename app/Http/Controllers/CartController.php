<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;


class CartController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $userId = Auth::id();

        if (!$userId) {
            return redirect()->back()->with('error', 'Please login first');
        }

        $productId = $request->product_id;

        $cartItem = Cart::where('user_id', $userId)
                        ->where('product_id', $productId)
                        ->first();

        if ($cartItem) {
            $cartItem->quantity++;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => 1
            ]);
        }

        return redirect()->back()->with('success', true);
    }

public function index()
{
    $cart = Cart::with('product')
                ->where('user_id', auth()->id())
                ->get();

    return view('cart.index', compact('cart'));
}

    public function increase($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
            session()->put('cart', $cart);
        }

        return back();
    }

    public function decrease($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']--;

            if ($cart[$id]['quantity'] <= 0) {
                unset($cart[$id]);
            }

            session()->put('cart', $cart);
        }

        return back();
    }

public function destroy($id)
{
    $cart = session()->get('cart', []);

    foreach ($cart as $key => $item) {
        if ($item['product_id'] == $id) {
            unset($cart[$key]);
        }
    }

    session()->put('cart', $cart);

    return back();
}

    public function clear()
    {
        session()->forget('cart');
        return back();
    }
}