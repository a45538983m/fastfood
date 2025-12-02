<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(){
        $cart = session('cart',[]);
        $total = collect($cart)->reduce(fn($s,$i)=>$s + $i['price']*$i['qty'],0);
        return view('cart',compact('cart','total'));
    }
     public function add(Request $request, Product $product){
        if (!$product->available){
        return back()->with('error','Товар не доступен');
        }
        $cart = session('cart', []);
        $cart[$product->id]=[
            'name' => $product ->name,
            'price' => (float)$product->price,
            'qty' => ($cart[$product->id]['qty'] ?? 0)+max(1, (int)$request->input('qty',1)),
        ];
        session(['cart' => $cart]);
        return back()->with('Success','Добавлена в корзину');
     }
     public function update(Request $request, Product $product){
        $qty = max(1, (int)$request->input('qty',1));
        $cart = session('cart',[]);
        if (isset($cart[$product->id])){
            $cart[$product->id]['qty'] = $qty;
            session(['cart' => $cart]);
        }
        return back()->with('success','Количество обновлено');
     }
     public function remove(Product $product){
        $cart = session('cart',[]);
        unset($cart[$product->id]);
        session(['cart'=>$cart]);
        return back()->with('success','Товарб удален.');
     }
     public function clear(){
        session()->forget('cart');
        return back()->with('success','Корзина очищена');
     }
}
