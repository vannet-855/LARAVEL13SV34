<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpParser\Node\Stmt\Return_;

class CustomerController extends Controller
{
    //1. Create funtion() return Text
    public function contact(){
        return "Add Customer Services";
    }
    // 2. create function about() return view
    public function about(){
        return view('contact');
    }
}
