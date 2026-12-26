<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderHistoryController extends Controller
{
    public function index()
    {
        $orders = Order::with([
            'customer',
            'items.flavor',
            'addOns',
        ])
        ->where('is_picked_up', true)
        ->where('is_archived', false)
        ->orderByDesc('order_date')
        ->orderByDesc('created_at')
        ->get()
        ->groupBy(function ($order){
            return $order->order_date->format('d-m-Y');
        });
        return view('orders.history', compact('orders'));
    }
    public function clear()
    {
        Order::where('is_picked_up', true)
            ->where('is_archived', false)
            ->update(['is_archived' => true]);

        return redirect()->route('orders.history')
            ->with('success', 'Order history cleared successfully.');
    }
}
