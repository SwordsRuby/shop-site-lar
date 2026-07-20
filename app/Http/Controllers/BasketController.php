<?php

namespace App\Http\Controllers;

use App\Models\Basket;
use Illuminate\Http\Request;
use App\Models\Product;

class BasketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $carts = Basket::with('product')->where('user_id', '=', auth()->user()->id)->get();
        $carts->total_sum = 0;
        $carts->total_count = 0;

        foreach ($carts as $item) {
            $carts->total_sum += $item->product->price;
            $carts->total_count += $item->count;
        }

        return view('users.cart', compact('carts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $item = Basket::firstOrNew([
            'product_id' => $request->product_id,
            'user_id' => auth()->user()->id,
        ], [
            'product_id' => $request->product_id,
            'user_id' => auth()->user()->id,
        ]);
        if ($request->count == -1 && $item->count == 1) {
            $item->delete();
        } else {
            $item->count += $request->count ?? 1;
            $item->save();
        }

        return redirect()->route('basket.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Basket $cart)
    {
        $cart->delete();

        return redirect()->route('basket.index');
    }
}
