<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingredients;


class CartController extends Controller
{
    public function showCart()
    {

        return view('user.cart');
    }

}
