<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $data = $request->validate([
           'product_id' => ['required', 'exists:products,id',],
            'name'=>['required', 'string'],
            'image'=>['required', 'string'],
            'price'=>['required', 'numeric', 'min:0'],
            'size'=>['required', 'string'],
            'color'=>['required', 'string'],
           'category'=>['required', 'string'],
           'quantity' => ['required', 'integer', 'min:1']
        ]);

       $user = $request->user();

        $cart = Cart::where('user_id', $user->id)
        ->where('product_id', $data['product_id'])
            ->where('size', $data['size'])
            ->where('color', $data['color'])
            ->first();

        if($cart){
            $cart->increment('quantity', $data['quantity']);
        }
        else{
            $data['user_id'] = $user->id;
            $cart = Cart::create($data);
        }



        return response()->json($cart, 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Cart $cart)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cart $cart)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cart $cart)
    {
        //
    }
}
