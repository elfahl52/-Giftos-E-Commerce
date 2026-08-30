<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        return view('front.checkout', compact('cart'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:20',
            'customer_address' => 'required|string',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = null;

        DB::transaction(function () use ($cart, $request, $total, &$order) {
            $order = Order::create([
                'user_id'          => auth()->id(),
                'total_amount'     => $total,
                'customer_name'    => $request->customer_name,
                'customer_phone'   => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'payment_method'   => 'cod',
                'payment_status'   => 'pending',
                'status'           => 'pending',
            ]);

            foreach ($cart as $productId => $item) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'quantity'   => $item['quantity'],
                    'price'      => $item['price'],
                ]);

                $product = Product::find($productId);
                if ($product) {
                    $product->decrement('quantity', $item['quantity']);
                }
            }
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)
                         ->with('success', 'Your order has been placed successfully! Pay on delivery 💵');
    }

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
                       ->with('items.product')
                       ->latest()
                       ->get();

        return view('front.orders', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('user_id', auth()->id())
                      ->with('items.product')
                      ->findOrFail($id);

        return view('front.order_details', compact('order'));
    }
}
