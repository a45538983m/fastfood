<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        $products = Product::where('available',true)->orderBy('id')->get();
        return view('menu',compact('products'));
    }
}
