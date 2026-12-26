<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use ArPHP\I18N\Arabic;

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
    public function downloadPdf()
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
        ->groupBy('customer_id');
        $allOrders = $orders->flatten();
        $orderNumbers = $allOrders->values()->mapWithKeys(function ($order, $index) {
            return [$order->id => $index + 1];
        });
        $html = view('pickups.pdf', compact('orders', 'orderNumbers'))->render();
        $arabic = new Arabic();
        $positions = $arabic->arIdentify($html);
        for ($i = count($positions) - 1; $i >= 0; $i -= 2) {
            $start = $positions[$i - 1];
            $length = $positions[$i] - $positions[$i - 1];
            $text = substr($html, $start, $length);
            $shapedText = $arabic->utf8Glyphs($text);
            $html = substr_replace($html, $shapedText, $start, $length);
        }
        $pdf = Pdf::loadHTML($html);
        return $pdf->download('pending-pickups.pdf');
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
