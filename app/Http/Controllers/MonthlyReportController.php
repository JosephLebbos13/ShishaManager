<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\DailyIncome;
use App\Models\Expense;
use Illuminate\Http\Request;
use Carbon\Carbon;

class MonthlyReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'month' => 'nullable|date_format:Y-m',
        ]);

        $month = $validated['month'] ?? now()->format('Y-m');

        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();

        // Get monthly orders.
        $orders = Order::with(['customer', 'items.flavor', 'addOns'])
            ->whereBetween('order_date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ])
            ->orderBy('order_date')
            ->orderBy('created_at')
            ->get();

        // Count shishas delivered.
        $shishasDelivered = OrderItem::whereHas('order', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('order_date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ]);
        })->sum('quantity');

        // Get saved daily income records.
        $dailyIncomes = DailyIncome::whereBetween('income_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])->get()->keyBy(function ($income) {
            return $income->income_date->format('Y-m-d');
        });

        $usdIncome = $dailyIncomes->sum('amount_usd');
        $lbpIncome = $dailyIncomes->sum('amount_lbp');

        // Get order totals grouped by date.
        $orderTotalsByDate = Order::whereBetween('order_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])
            ->selectRaw('DATE(order_date) as report_date, SUM(total_lbp) as total_lbp')
            ->groupBy('report_date')
            ->pluck('total_lbp', 'report_date');

        // Use order totals for dates without saved daily income.
        foreach ($orderTotalsByDate as $date => $total) {
            if (!$dailyIncomes->has($date)) {
                $lbpIncome += $total;
            }
        }

        // Calculate monthly expenses.
        $expensesUsd = Expense::whereBetween('expense_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])->sum('amount_usd');

        $expensesLbp = Expense::whereBetween('expense_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])->sum('amount_lbp');

        // Get daily expenses grouped by date.
        $expensesByDate = Expense::whereBetween('expense_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])
            ->selectRaw('DATE(expense_date) as report_date, SUM(amount_usd) as total_usd, SUM(amount_lbp) as total_lbp')
            ->groupBy('report_date')
            ->get()
            ->keyBy('report_date');

        // Prepare daily chart data.
        $chartLabels = [];
        $dailyUsdIncome = [];
        $dailyUsdExpenses = [];
        $dailyLbpIncome = [];
        $dailyLbpExpenses = [];

        for ($day = 1; $day <= $startDate->daysInMonth; $day++) {
            $date = $startDate->copy()->day($day);
            $dateKey = $date->format('Y-m-d');

            $chartLabels[] = $date->format('d-m');

            $dailyUsdIncome[] = (float) ($dailyIncomes[$dateKey]->amount_usd ?? 0);

            $dailyLbpIncome[] = (float) (
                $dailyIncomes->has($dateKey)
                    ? $dailyIncomes[$dateKey]->amount_lbp
                    : ($orderTotalsByDate[$dateKey] ?? 0)
            );

            $dailyUsdExpenses[] = (float) ($expensesByDate[$dateKey]->total_usd ?? 0);
            $dailyLbpExpenses[] = (float) ($expensesByDate[$dateKey]->total_lbp ?? 0);
        }

        // Get popular flavors for the selected month.
        $popularFlavors = OrderItem::whereHas('order', function ($query) use ($startDate, $endDate) {
            $query->whereBetween('order_date', [
                $startDate->toDateString(),
                $endDate->toDateString()
            ]);
        })
            ->selectRaw('flavor_id, SUM(quantity) as total_quantity')
            ->with('flavor')
            ->groupBy('flavor_id')
            ->get()
            ->sortByDesc('total_quantity');

        $flavorLabels = $popularFlavors->map(function ($item) {
            return $item->flavor->name;
        })->values();

        $flavorQuantities = $popularFlavors->pluck('total_quantity')->values();

        // Calculate net income.
        $netIncomeUsd = $usdIncome - $expensesUsd;
        $netIncomeLbp = $lbpIncome - $expensesLbp;

        return view('reports.monthly', compact(
            'month',
            'orders',
            'shishasDelivered',
            'usdIncome',
            'lbpIncome',
            'expensesUsd',
            'expensesLbp',
            'netIncomeUsd',
            'netIncomeLbp',
            'chartLabels',
            'dailyUsdIncome',
            'dailyUsdExpenses',
            'dailyLbpIncome',
            'dailyLbpExpenses',
            'flavorLabels',
            'flavorQuantities'
        ));
    }
}