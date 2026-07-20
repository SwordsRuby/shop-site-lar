<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Basket;
use App\Models\OrderItem;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::with('products')
            ->where('user_id', '=', auth()->user()->id)
            ->get();
        return view('users.profile', compact('orders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $order = new Order();
        $order->user_id = auth()->user()->id;
        $order->save();

        $items = Basket::with('product')
            ->where('user_id', '=', auth()->user()->id)
            ->get();

        foreach ($items as $item) {
            $order_item = new OrderItem();
            $order_item->order_id = $order->id;
            $order_item->product_id = $item->product_id;
            $order_item->quantity = $item->count;
            $order_item->price = $item->product->price;
            $order_item->save();
            $order->total_sum += $item->product->price;
            $item->delete();
        }

        $order->save();

        return redirect()->route('orders.index');
    }

    public function show(Request $request, Order $order)
    {
        return view('users.order-show', compact('order'));
    }
}
