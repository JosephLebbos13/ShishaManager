<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8 bg-[#111111] min-h-screen">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">

            {{-- Success message --}}
            @if (session('success'))
                <div class="p-4 bg-[#1f1f1f] border border-[#383838] text-green-400 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif


            {{-- Dashboard Header --}}
            <div class="grid grid-cols-3 items-center mb-4">

                {{-- Left: Title --}}
                <div>
                    <h3 class="text-2xl font-bold text-white">
                        Today's Overview
                    </h3>

                    @if ($isClosed)
                        <p class="text-sm font-semibold text-red-600 mt-2">
                            This business day is closed.
                        </p>
                    @endif
                </div>

                {{-- Middle: Date --}}
                <div class="text-center">
                    <p class="text-base font-semibold text-gray-300">
                        {{ \Carbon\Carbon::parse($date)->format('l, d F Y') }}
                    </p>
                </div>

                {{-- Right: Add New Order --}}
                <div class="flex justify-end">
                    @unless ($isClosed)
                        <a href="{{ route('orders.create') }}"
                            class="px-6 py-3 rounded-xl font-semibold text-white shadow-md hover:opacity-90 transition"
                            style="background-color: #DC2626;">
                            + Add New Order
                        </a>
                    @endunless
                </div>

            </div>



            {{-- Daily Summary --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-0">
                {{-- USD Income --}}
                <div class="bg-[#1f1f1f] rounded-2xl shadow-sm border border-[#383838] p-6">
                    <p class="text-sm font-medium text-gray-400">
                        Today's Income (USD)
                    </p>

                    <p class="text-3xl font-bold text-white mt-3">
                        ${{ number_format($usdIncome, 2) }}
                    </p>
                </div>

                {{-- LBP Income --}}
                <div class="bg-[#1f1f1f] rounded-2xl shadow-sm border border-[#383838] p-6">
                    <p class="text-sm font-medium text-gray-400">
                        Today's Income (LBP)
                    </p>

                    <p class="text-3xl font-bold text-white mt-3">
                        {{ number_format($lbpIncome, 0) }} LBP
                    </p>
                </div>

                {{-- Shishas Delivered --}}
                <div class="bg-[#1f1f1f] rounded-2xl shadow-sm border border-[#383838] p-6">
                    <p class="text-sm font-medium text-gray-400">
                        Today's Shishas Delivered
                    </p>

                    <p class="text-3xl font-bold text-white mt-3">
                        {{ $shishasDelivered }}
                    </p>
                </div>

            </div>


            {{-- Today's Orders --}}
            <div class="bg-[#1f1f1f] rounded-2xl shadow-sm border border-[#383838] p-6 mt-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-white"> Today's Orders
                    </h3>

                    <span class="text-sm text-gray-400">
                        {{ $orders->count() }} orders
                    </span>
                </div>

                @php
                    $orderNumbers = $orders->values()->mapWithKeys(function ($order, $index) {
                        return [$order->id => $index + 1];
                    });
                @endphp

                @forelse ($orders->groupBy('customer_id') as $customerOrders)
                    <div class="mb-8 last:mb-0">

                        <div class="flex items-center gap-3 mb-4 pb-3 border-b border-[#383838]">
                            <h4 class="font-bold text-xl text-white">
                                {{ $customerOrders->first()->customer->name }}
                            </h4>

                            @if ($customerOrders->count() > 1)
                                <span
                                    class="text-xs font-semibold bg-[#3a2415] text-orange-400 px-3 py-1 rounded-full">
                                    {{ $customerOrders->count() }} orders
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 gap-4">
                            @foreach ($customerOrders as $order)
                                <div
                                    class="bg-[#292929] border border-[#383838] rounded-xl p-5 shadow-sm hover:shadow-md transition">
                                    <div class="flex justify-between items-center mb-4">
                                        <h5 class="font-bold text-white">
                                            Order #{{ $orderNumbers[$order->id] }}
                                        </h5>

                                        <div class="flex items-center gap-3">
                                            <span class="text-xs text-gray-400">
                                                {{ $order->created_at->format('h:i A') }}
                                            </span>

                                            <form method="POST"
                                                action="{{ route('orders.destroy', $order->id) }}"
                                                onsubmit="return confirm('Are you sure you want to delete this order?');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-3 py-2 rounded-lg">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="space-y-3 text-sm">

                                        <div>
                                            <p class="font-semibold text-gray-300 mb-1">
                                                Flavors
                                            </p>

                                            @foreach ($order->items as $item)
                                                <p class="text-gray-400">
                                                    {{ $item->flavor->name }} × {{ $item->quantity }}
                                                </p>
                                            @endforeach
                                        </div>

                                        <div>
                                            <p class="font-semibold text-gray-300 mb-1">
                                                Add-ons
                                            </p>

                                            @forelse ($order->addOns as $addOn)
                                                <p class="text-gray-400">
                                                    {{ ucfirst(str_replace('_', ' ', $addOn->type)) }}
                                                    × {{ $addOn->quantity }}
                                                </p>
                                            @empty
                                                <p class="text-gray-400">
                                                    No add-ons
                                                </p>
                                            @endforelse
                                        </div>

                                        <div class="border-t border-[#383838] pt-3">
                                            <p class="text-gray-400">
                                                Delivery:
                                                <span class="font-medium">
                                                    {{ $order->has_delivery ? number_format($order->delivery_fee) . ' LBP' : 'No delivery' }}
                                                </span>
                                            </p>
                                        </div>

                                        <div
                                            class="flex justify-between items-center mt-3 pt-4 border-t border-[#383838]">
                                            <span class="font-bold text-white">
                                                Order Total
                                            </span>

                                            <span class="font-bold text-lg text-orange-500">
                                                {{ number_format($order->total_lbp) }} LBP
                                            </span>
                                        </div>

                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>

                    @empty
                        <div class="text-center py-10">
                            <p class="text-gray-500">
                                No orders have been added today.
                            </p>
                        </div>
                    @endforelse

                </div>

                {{-- End Day --}}
                <div class="bg-[#1f1f1f] rounded-2xl shadow-sm border border-[#383838] p-6">

                    @if ($isClosed)
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-full bg-green-100 flex items-center justify-center">
                                <span class="text-green-700 text-xl">✓</span>
                            </div>

                            <div>
                                <h3 class="text-lg font-bold text-white">
                                    Business Day Closed
                                </h3>

                                <p class="text-sm text-gray-400 mt-1">
                                    Today's business day has already been finalized.
                                    The next calendar day will start automatically.
                                </p>
                            </div>
                        </div>
                    @else
                        <h3 class="text-lg font-bold text-white">
                            End Business Day
                        </h3>

                        <p class="text-gray-400 mt-2 mb-5">
                            Review today's orders, income and expenses before closing the day.
                        </p>

                        <a href="{{ route('reports.daily', ['date' => $date]) }}"
                            class="inline-block px-6 py-3 rounded-xl text-white font-semibold shadow-sm hover:opacity-90 transition"
                            style="background-color: #dc2626;">
                            End Day
                        </a>
                    @endif

                </div>

            </div>
        </div>
    </x-app-layout>
