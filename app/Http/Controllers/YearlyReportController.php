<?php

namespace App\Http\Controllers;

use App\Models\Flavor;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pricing;
use App\Models\DailyIncome;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;

class YearlyReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'year' => 'nullable|integer|min:2000|max:2100',
        ]);

        $year = $validated['year'] ?? now()->year;

        $startDate = Carbon::create((int) $year, 1, 1)->startOfYear();
        $endDate = Carbon::create((int) $year, 1, 1)->endOfYear();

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

        // If no daily income was saved, use the order total in LBP.
        foreach ($orderTotalsByDate as $date => $total) {
            if (!$dailyIncomes->has($date)) {
                $lbpIncome += $total;
            }
        }

        // Calculate yearly expenses.
        $expensesUsd = Expense::whereBetween('expense_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])->sum('amount_usd');

        $expensesLbp = Expense::whereBetween('expense_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])->sum('amount_lbp');

        // Get monthly expenses grouped by month.
        $expensesByMonth = Expense::whereBetween('expense_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])
            ->selectRaw('MONTH(expense_date) as report_month, SUM(amount_usd) as total_usd, SUM(amount_lbp) as total_lbp')
            ->groupBy('report_month')
            ->get()
            ->keyBy('report_month');

        // Prepare monthly chart data.
        $chartLabels = [];
        $monthlyUsdIncome = [];
        $monthlyUsdExpenses = [];
        $monthlyLbpIncome = [];
        $monthlyLbpExpenses = [];

        for ($month = 1; $month <= 12; $month++) {
            $chartLabels[] = Carbon::create((int) $year, $month, 1)->format('M');

            $monthlyUsdIncome[] = (float) $dailyIncomes
                ->filter(fn ($income) => $income->income_date->month === $month)
                ->sum('amount_usd');

            $monthlyLbpIncome[] = (float) (
                $dailyIncomes
                    ->filter(fn ($income) => $income->income_date->month === $month)
                    ->sum('amount_lbp')
                + collect($orderTotalsByDate)
                    ->filter(fn ($total, $date) => Carbon::parse($date)->month === $month
                        && !$dailyIncomes->has($date))
                    ->sum()
            );

            $monthlyUsdExpenses[] = (float) ($expensesByMonth[$month]->total_usd ?? 0);
            $monthlyLbpExpenses[] = (float) ($expensesByMonth[$month]->total_lbp ?? 0);
        }

        // Get popular flavors for the selected year.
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

        $flavorLabels = $popularFlavors->map(fn ($item) => $item->flavor->name)->values();
        $flavorQuantities = $popularFlavors->pluck('total_quantity')->values();

        // Calculate net income.
        $netIncomeUsd = $usdIncome - $expensesUsd;
        $netIncomeLbp = $lbpIncome - $expensesLbp;

        return view('reports.yearly', compact(
            'year',
            'shishasDelivered',
            'usdIncome',
            'lbpIncome',
            'expensesUsd',
            'expensesLbp',
            'netIncomeUsd',
            'netIncomeLbp',
            'chartLabels',
            'monthlyUsdIncome',
            'monthlyUsdExpenses',
            'monthlyLbpIncome',
            'monthlyLbpExpenses',
            'flavorLabels',
            'flavorQuantities'
        ));
    }
}