<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
      
        $products = DB::select("SELECT * FROM products");

        $totalProducts = count($products);

        return view('home', compact('products', 'totalProducts'));
    }
}