<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\DailyIncome;
use App\Models\DailyClosure;
use App\Models\Pricing;

class DashboardController extends Controller
{
    public function index()
    {
        $date = now()->toDateString();

        // Get today's orders with all their details.
        $orders = Order::with([
            'customer',
            'items.flavor',
            'addOns',
        ])
            ->whereDate('order_date', $date)
            ->orderBy('created_at')
            ->get();

        // Calculate today's order income.
        $calculatedIncomeLbp = $orders->sum('total_lbp');

        // Count today's shishas delivered.
        $shishasDelivered = OrderItem::whereHas('order', function ($query) use ($date) {
            $query->whereDate('order_date', $date);
        })->sum('quantity');

        // Get manually saved daily income, if available.
        $dailyIncome = DailyIncome::where('income_date', $date)->first();

        $usdIncome = $dailyIncome
            ? $dailyIncome->amount_usd
            : 0;

        $exchangeRate = Pricing::first()->usd_exchange_rate;

        $lbpIncome = max(0, $calculatedIncomeLbp - ($usdIncome * $exchangeRate));

        // Check whether today's business day is closed.
        $isClosed = DailyClosure::whereDate('closure_date', $date)->exists();

        return view('dashboard', compact(
            'date',
            'usdIncome',
            'lbpIncome',
            'shishasDelivered',
            'orders',
            'isClosed'
        ));
    }
}
