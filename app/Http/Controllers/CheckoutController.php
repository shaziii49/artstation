<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Show checkout page
    public function index()
    {
        $cart = session()->get('cart', []);

        // Redirect if cart is empty
        if (count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout_index', compact('cart', 'total'));
    }

    // Process checkout and create order
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'phone' => 'required|numeric|digits_between:10,15',
            'address' => 'required|string|max:500'
        ]);

        $cart = session()->get('cart', []);

        // Check if cart is empty
        if (count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        // Calculate total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Use database transaction for safety
        DB::beginTransaction();

        try {
            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'status' => 'pending',
                'phone' => $request->phone,
                'address' => $request->address
            ]);

            // Create order items and reduce stock
            foreach ($cart as $id => $item) {
                $product = Product::findOrFail($id);

                // Check if enough stock
                if ($product->stock < $item['quantity']) {
                    DB::rollBack();
                    return redirect()->back()->with('error', $product->name . ' does not have enough stock!');
                }

                // Create order item
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);

                // Reduce product stock
                $product->decrement('stock', $item['quantity']);
            }

            // Clear cart
            session()->forget('cart');

            // Commit transaction
            DB::commit();

            // Redirect to success page
            return redirect()->route('checkout.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Show order success page
    public function success($orderId)
    {
        $order = Order::with('items.product')->where('user_id', auth()->id())->findOrFail($orderId);
        return view('checkout_success', compact('order'));
    }
}
