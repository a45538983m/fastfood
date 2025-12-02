<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Корзина пуста');
        }
        $total = collect($cart)->reduce(fn($s, $i) => $s + $i['price'] * $i['qty'], 0);
        return view('checkout', compact('cart', 'total'));
    }

    public function store(Request $request)
    {


        $data = $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone' => 'required|string|max:30',
            'address' => 'nullable|string|max:255',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/')->with('error', 'Корзина пуста');
        }

        $total = 0;
        foreach ($cart as $productId => $item) {
            $p = Product::find($productId);
            if (!$p || !$p->available) {
                return redirect('/cart')->with('error', 'В корзине есть недоступный товар');
            }
            $total += (float)$p->price * (int)$item['qty'];
        }

        DB::transaction(function () use ($data, $cart, $total, &$order) {
            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
                'total' => $total,
                'status' => 'new',
            ]);

            dd($order); // ВРЕМЕННО, только для проверки

            foreach ($cart as $productId => $item) {
                $p = Product::findOrFail($productId);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $p->id,
                    'quantity' => (int)$item['qty'],
                    'price' => (float)$p->price,
                ]);
            }
        });

    }
}
