<?php

namespace App\Http\Controllers;

use App\Models\DailyIncome;
use App\Models\DailyClosure;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pricing;
use Illuminate\Http\Request;

class DailyReportController extends Controller
{
    public function index()
    {
        $date = request('date', now()->toDateString());

        // Check whether this day is closed.
        $isClosed = DailyClosure::whereDate('closure_date', $date)->exists();

        $orders = Order::with([
            'customer',
            'items.flavor',
            'addOns',
        ])
            ->whereDate('order_date', $date)
            ->orderBy('created_at')
            ->get();

        $calculatedIncomeLbp = $orders->sum('total_lbp');

        $shishaDelivered = OrderItem::whereHas('order', function ($query) use ($date) {
            $query->whereDate('order_date', $date);
        })->sum('quantity');

        $dailyIncome = DailyIncome::where('income_date', $date)->first();

        $usdIncome = $dailyIncome?->amount_usd ?? 0;

        $exchangeRate = Pricing::first()->usd_exchange_rate;

        $lbpIncome = $dailyIncome
            ? $dailyIncome->amount_lbp
            : max(0, $calculatedIncomeLbp - ($usdIncome * $exchangeRate));

        $expensesUsd = Expense::whereDate('expense_date', $date)
            ->sum('amount_usd');

        $expensesLbp = Expense::whereDate('expense_date', $date)
            ->sum('amount_lbp');

        $netIncomeUsd = $usdIncome - $expensesUsd;
        $netIncomeLbp = $lbpIncome - $expensesLbp;

        return view('reports.daily', compact(
            'date',
            'orders',
            'calculatedIncomeLbp',
            'shishaDelivered',
            'dailyIncome',
            'usdIncome',
            'lbpIncome',
            'expensesUsd',
            'expensesLbp',
            'netIncomeUsd',
            'netIncomeLbp',
            'exchangeRate',
            'isClosed'
        ));
    }

    public function updateIncome(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'amount_usd' => 'required|numeric|min:0',
        ]);

        $date = $validated['date'];

        // Prevent editing income after the day is closed.
        if (DailyClosure::whereDate('closure_date', $date)->exists()) {
            return back()->withErrors([
                'amount_usd' => 'This day is already closed. Its income cannot be changed.',
            ]);
        }

        $usdIncome = $validated['amount_usd'];

        $calculatedIncomeLbp = Order::whereDate('order_date', $date)
            ->sum('total_lbp');

        $exchangeRate = Pricing::first()->usd_exchange_rate;

        $remainingLbp = $calculatedIncomeLbp - ($usdIncome * $exchangeRate);

        if ($remainingLbp < 0) {
            return back()->withErrors([
                'amount_usd' => 'The USD amount cannot exceed the total income.',
            ]);
        }

        DailyIncome::updateOrCreate(
            ['income_date' => $date],
            [
                'amount_usd' => $usdIncome,
                'amount_lbp' => $remainingLbp,
            ]
        );

        return redirect()
            ->route('dashboard')
            ->with('success', 'Daily income updated successfully!');
    }
}