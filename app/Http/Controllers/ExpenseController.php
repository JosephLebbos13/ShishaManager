<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::whereDate('expense_date', today())
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(function ($expense) {
                return $expense->expense_date->format('d-m-Y');
            });

        return view('expenses.index', compact('expenses'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount_usd' => 'required|numeric|min:0',
            'amount_lbp' => 'required|numeric|min:0',
        ]);
        if ($validated['amount_usd'] == 0 && $validated['amount_lbp'] == 0) {
            return back()
                ->withErrors([
                    'amount_usd' => 'At least one amount (USD or LBP) must be greater than 0.',
                ])
                ->withInput();
        }
        $expense = new Expense();

        $expense->description = $validated['description'];
        $expense->amount_usd = $validated['amount_usd'];
        $expense->amount_lbp = $validated['amount_lbp'];
        $expense->expense_date = now()->toDateString();

        $expense->save();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Expense added successfully!');
    }
    public function destroy (Expense $expense)
    {
        $expense->delete();
        return redirect()
            ->route('dashboard')
            ->with('success', 'Expense deleted successfully!');
    }
}
