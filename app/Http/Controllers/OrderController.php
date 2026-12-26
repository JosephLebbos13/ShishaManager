<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Flavor;
use App\Models\DailyClosure;
use App\Models\DailyIncome;
use App\Services\OrderCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $flavors = Flavor::orderBy('name')->get();

        return view('orders.create', compact('customers', 'flavors'));
    }

    public function store(Request $request, OrderCalculator $calculator)
    {
        // Check whether today's business day is already closed.
        $today = now()->toDateString();

        if (DailyClosure::whereDate('closure_date', $today)->exists()) {
            return back()
                ->withErrors([
                    'customer_name' => 'Today is already closed. You cannot add more orders.',
                ])
                ->withInput();
        }

        // Validate order information.
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',

            'flavors' => 'required|array|min:1',
            'flavors.*.id' => 'required|exists:flavors,id',
            'flavors.*.quantity' => 'required|integer|min:1',

            'charcoal_quantity' => 'required|integer|min:0',
            'extra_head_quantity' => 'required|integer|min:0',
            'has_delivery' => 'nullable|boolean',
        ]);

        $items = collect($validated['flavors'])
            ->filter(fn ($item) => (int) $item['quantity'] > 0)
            ->values();

        if ($items->isEmpty()) {
            return back()
                ->withErrors(['flavors' => 'Add at least one shisha.'])
                ->withInput();
        }

        $hasDelivery = $request->boolean('has_delivery');

        // Calculate the order total.
        $calculation = $calculator->calculate(
            $items->map(function ($item) {
                return [
                    'quantity' => (int) $item['quantity'],
                ];
            })->all(),
            (int) $validated['charcoal_quantity'],
            (int) $validated['extra_head_quantity'],
            $hasDelivery
        );

        // Save the order and its details.
        DB::transaction(function () use (
            $validated,
            $items,
            $hasDelivery,
            $calculation
        ) {
            // Find the customer or create a new one automatically.
            $customer = Customer::firstOrCreate([
                'name' => trim($validated['customer_name']),
            ]);

            // Create the order with today's date.
            $order = Order::create([
                'customer_id' => $customer->id,
                'order_date' => now()->toDateString(),
                'has_delivery' => $hasDelivery,
                'delivery_fee' => $calculation['delivery_fee'],
                'total_lbp' => $calculation['total_lbp'],
            ]);

            // Save the selected flavors.
            foreach ($items as $item) {
                $order->items()->create([
                    'flavor_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'unit_price_lbp' => $calculation['shisha_unit_price'],
                ]);
            }

            // Save charcoal quantity.
            if ($validated['charcoal_quantity'] > 0) {
                $order->addOns()->create([
                    'type' => 'charcoal',
                    'quantity' => $validated['charcoal_quantity'],
                    'unit_price_lbp' => $calculation['charcoal_unit_price'],
                ]);
            }

            // Save extra-head quantity.
            if ($validated['extra_head_quantity'] > 0) {
                $order->addOns()->create([
                    'type' => 'extra_head',
                    'quantity' => $validated['extra_head_quantity'],
                    'unit_price_lbp' => $calculation['extra_head_unit_price'],
                ]);
            }
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Order created successfully!');
    }

    public function destroy(Order $order)
    {
        DB::transaction(function () use ($order) {
            $date = $order->order_date;

            $order->items()->delete();
            $order->addOns()->delete();
            $order->delete();

            // Check if any orders remain for this day.
            $remainingOrders = Order::whereDate('order_date', $date)->exists();

            // Reset income if this was the last order.
            if (!$remainingOrders) {
                DailyIncome::whereDate('income_date', $date)->delete();
            }
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Order deleted successfully.');
    }
}
