<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Daily Report
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="p-4 bg-[#1f1f1f] text-green-400 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if ($isClosed)
                <div class="p-4 bg-[#1f1f1f] text-white rounded-lg border border-[#383838]">
                    <strong>Day Closed</strong>
                    <p>This business day has already been finalized.</p>
                </div>
            @endif

            <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] mb-4">
                <form method="GET" action="{{ route('reports.daily') }}">
                    <label for="date" class="block font-medium mb-2 text-gray-300">
                        Select Date
                    </label>

                    <input type="date" name="date" id="date" value="{{ $date }}"
                        class="rounded-lg border-[#383838] bg-[#292929] text-white">

                    <button type="submit" class="ml-2 px-4 py-2 rounded-lg text-white"
                        style="background-color: #DC2626;">
                        View Report
                    </button>
                </form>
            </div>

            {{-- Income and expenses --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                    <p class="text-gray-400">USD Income</p>
                    <h3 class="text-2xl font-bold text-white">
                        ${{ number_format($usdIncome, 2) }}
                    </h3>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                    <p class="text-gray-400">Remaining LBP Income</p>
                    <h3 class="text-2xl font-bold text-white">
                        {{ number_format($lbpIncome) }} LBP
                    </h3>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                    <h3 class="text-lg font-bold mb-4 text-white">Daily Expenses</h3>
                    <p class="text-gray-300">Expenses (USD): ${{ number_format($expensesUsd, 2) }}</p>
                    <p class="text-gray-300">Expenses (LBP): {{ number_format($expensesLbp) }} LBP</p>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] mb-4">
                    <h3 class="text-lg font-bold mb-4 text-white">Net Income</h3>
                    <p class="text-gray-300">Net Income (USD): ${{ number_format($netIncomeUsd, 2) }}</p>
                    <p class="text-gray-300">Net Income (LBP): {{ number_format($netIncomeLbp) }} LBP</p>
                </div>

            </div>

            {{-- Adjust income --}}
            <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] mb-4">
                <h3 class="text-lg font-bold mb-4 text-white">
                    Adjust Daily Income
                </h3>

                <p class="text-sm text-gray-400 mb-4">
                    Exchange rate: {{ number_format($exchangeRate) }} LBP = $1
                </p>

                @if (!$isClosed)
                    <form method="POST" action="{{ route('reports.daily.income') }}">
                        @csrf

                        <input type="hidden" name="date" value="{{ $date }}">

                        <label for="amount_usd" class="block font-medium mb-2 text-gray-300">
                            USD Income
                        </label>

                        <input type="number" name="amount_usd" id="amount_usd" step="0.01" min="0"
                            value="{{ old('amount_usd', '') }}" class="w-full md:w-1/2 rounded-lg border-[#383838] bg-[#292929] text-white"
                            required>

                        @error('amount_usd')
                            <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                        @enderror

                        <button type="submit" class="mt-4 px-5 py-2 rounded-lg text-white"
                            style="background-color: #DC2626;">
                            Save Income
                        </button>
                    </form>
                @else
                    <p class="text-gray-400">
                        Income adjustments are disabled because this day is closed.
                    </p>
                @endif
            </div>

            {{-- Shishas delivered --}}
            <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] mb-4">
                <h3 class="text-lg font-bold text-white">Shishas Delivered</h3>
                <p class="text-3xl font-bold mt-2 text-white">
                    {{ $shishaDelivered }}
                </p>
            </div>

            {{-- Customer orders --}}
            <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] mb-4">
                <h3 class="text-lg font-bold text-white mb-4 pb-3 border-b border-[#383838]">Customer Orders</h3>
                @php
                    $orderNumbers = $orders->values()->mapWithKeys(function ($order, $index) {
                        return [$order->id => $index + 1];
                    });
                @endphp

                @forelse ($orders->groupBy('customer_id') as $customerOrders)

                    <div class="mb-6">
                        <h4 class="font-bold text-lg text-white mb-3 pb-2 border-b border-[#383838]">
                            {{ $customerOrders->first()->customer->name }}

                            @if ($customerOrders->count() > 1)
                                <span class="text-sm text-gray-400">
                                    ({{ $customerOrders->count() }} orders)
                                </span>
                            @endif
                        </h4>

                        @foreach ($customerOrders as $order)
                            <div
                                class="bg-[#292929] border border-[#383838] rounded-xl p-5 mb-3 shadow-sm hover:shadow-md transition">
                                <h5 class="font-semibold mb-2 text-white">
                                    Order #{{ $orderNumbers[$order->id] }}
                                </h5>

                                <p class="font-medium text-gray-300">Flavors:</p>

                                @foreach ($order->items as $item)
                                    <p>
                                        {{ $item->flavor->name }} × {{ $item->quantity }}
                                    </p>
                                @endforeach

                                <p class="mt-2 font-medium text-gray-300">Add-ons:</p>

                                @forelse ($order->addOns as $addOn)
                                    <p>
                                        {{ ucfirst(str_replace('_', ' ', $addOn->type)) }}
                                        × {{ $addOn->quantity }}
                                    </p>
                                @empty
                                    <p class="text-gray-400">No add-ons</p>
                                @endforelse

                                <p class="mt-2 text-gray-300">
                                    Delivery:
                                    {{ $order->has_delivery ? number_format($order->delivery_fee) . ' LBP' : 'No delivery' }}
                                </p>

                                <p class="font-bold mt-3 text-orange-400">
                                    Total: {{ number_format($order->total_lbp) }} LBP
                                </p>
                            </div>
                        @endforeach
                    </div>

                    @empty
                        <p class="text-gray-400">No orders for this date.</p>
                    @endforelse
                </div>

                {{-- End day --}}
                @if (!$isClosed)
                    <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                        <h3 class="text-lg font-bold mb-2 text-white">
                            End Business Day
                        </h3>

                        <p class="text-gray-400 mb-4">
                            Make sure you have reviewed your orders, income and expenses.
                            Once closed, this day's income cannot be adjusted.
                        </p>

                        <form method="POST" action="{{ route('daily-closure.store') }}"
                            onsubmit="return confirm('Are you sure you want to close this business day?');">
                            @csrf

                            <input type="hidden" name="date" value="{{ $date }}">

                            <button type="submit" class="px-5 py-3 rounded-lg text-white font-semibold"
                                style="background-color: #dc2626;">
                                End Day
                            </button>
                        </form>
                    </div>
                @endif

            </div>
        </div>
    </x-app-layout>
