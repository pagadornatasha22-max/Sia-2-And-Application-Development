<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CakeOrderController extends Controller
{
    public function create()
    {
        return view('cake.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|min:3',
            'email' => 'required|email',
            'phone' => 'required',
            'event_date' => 'required|date',
            'occasion' => 'required',
            'cake_color' => 'required',
            'cake_flavor' => 'required',
            'cake_size' => 'required',
            'quantity' => 'required|numeric|min:1',
        ]);

        return redirect('/cake-order')->with('success','Cake order submitted successfully!');
    }
}