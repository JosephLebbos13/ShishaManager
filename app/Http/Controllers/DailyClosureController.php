<?php

namespace App\Http\Controllers;

use App\Models\DailyClosure;
use Illuminate\Http\Request;

class DailyClosureController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
        ]);

        DailyClosure::firstOrCreate([
            'closure_date' => $validated['date'],
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Business day closed successfully!');
    }
}