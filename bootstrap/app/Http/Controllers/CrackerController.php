<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CrackerController extends Controller
{
    public function index()
    {
        // Unga products table-la irundhu data-vah edukkum
        $products = DB::table('products')->get();
        return view('layouts.price_list', compact('products'));
    }

}