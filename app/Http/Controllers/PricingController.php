<?php

namespace App\Http\Controllers;

use App\Models\Pricing;
use Illuminate\Http\Request;

class PricingController extends Controller
{
    public function index()
    {
        $pricing = Pricing::first();

        if (!$pricing) {
            $pricing = Pricing::create([
                'shisha_price' => config('pricing.shisha_price'),
                'charcoal_price' => config('pricing.charcoal_price'),
                'extra_head_price' => config('pricing.extra_head_price'),
                'delivery_fee' => config('pricing.delivery_fee'),
                'usd_exchange_rate' => config('pricing.usd_exchange_rate'),
            ]);
        }

        return view('pricing.index', compact('pricing'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'shisha_price' => 'required|numeric|min:0',
            'charcoal_price' => 'required|numeric|min:0',
            'extra_head_price' => 'required|numeric|min:0',
            'delivery_fee' => 'required|numeric|min:0',
            'usd_exchange_rate' => 'required|numeric|min:0.01',
        ]);

        $pricing = Pricing::first();

        if (!$pricing) {
            $pricing = new Pricing();
        }

        $pricing->fill($request->only([
            'shisha_price',
            'charcoal_price',
            'extra_head_price',
            'delivery_fee',
            'usd_exchange_rate',
        ]));
        $pricing->save();

        return redirect()->route('dashboard')
            ->with('success', 'Pricing updated successfully.');
    }
}