<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    //1. Product function createJ()-> Open view product
    public function create()
    {
        return view('products.createproduct');
    }
}
