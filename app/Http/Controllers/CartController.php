<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Show cart page
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart_index', compact('cart', 'total'));
    }

    // Add product to cart
    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        // Check if product has stock
        if ($product->stock < 1) {
            return redirect()->back()->with('error', 'Product is out of stock!');
        }

        // Get cart from session
        $cart = session()->get('cart', []);

        // If product already in cart, increase quantity
        if (isset($cart[$productId])) {
            // Check if we have enough stock
            if ($cart[$productId]['quantity'] >= $product->stock) {
                return redirect()->back()->with('error', 'Cannot add more. Only ' . $product->stock . ' items available!');
            }
            $cart[$productId]['quantity']++;
        } else {
            // Add new product to cart
            $cart[$productId] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
                'image' => $product->image,
                'stock' => $product->stock
            ];
        }

        // Save cart to session
        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    // Update quantity
    public function update(Request $request, $productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $quantity = $request->quantity;

            // Check stock
            if ($quantity > $cart[$productId]['stock']) {
                return redirect()->back()->with('error', 'Only ' . $cart[$productId]['stock'] . ' items available!');
            }

            if ($quantity > 0) {
                $cart[$productId]['quantity'] = $quantity;
            } else {
                unset($cart[$productId]);
            }

            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    // Remove item from cart
    public function remove($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Item removed from cart!');
    }
}
