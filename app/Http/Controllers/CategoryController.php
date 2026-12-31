<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function showCategory(){
        return view('category.list_category');
    }

    public function getCategorybyid(Request $request, $id){
        // Implementation for retrieving category by ID
        return view('category.list_category')->with('categoryid', $id);
    }
}
