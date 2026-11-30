<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
class ProductController extends Controller
{
    public function fetchOfDatabase(){
        $products=Product::all();
        return view('db',compact('products'));
    }
}
