<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PickupController extends Controller
{
    public function index()
    {
        $orders = Order::with([
            'customer',
            'items.flavor',
            'addOns',
        ])
        ->where('is_picked_up', false)
        ->orderBy('order_date')
        ->orderBy('created_at')
        ->get()
        ->groupBy(function ($order) {
            return $order->customer_id;
        });
        return view('pickups.index', compact('orders'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'orders' => 'required|array|min:1',
            'orders.*' => 'required|integer|exists:orders,id',
        ]);
        DB::transaction(function () use ($validated) {
            Order::whereIn('id', $validated['orders'])
                ->where('is_picked_up',false)
                ->update(['is_picked_up' => true]);
        });
        return redirect()
            ->route('dashboard')
            ->with('success', 'Selected orders marked as picked up!');
    }
}
