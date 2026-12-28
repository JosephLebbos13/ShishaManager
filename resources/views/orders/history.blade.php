<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Order History
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-900 text-green-200 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if ($orders->isNotEmpty())
                <div class="flex justify-end mb-6">
                    <form method="POST"
                        action="{{ route('orders.history.clear') }}"
                        onsubmit="return confirm('Are you sure you want to clear the Order History? Old orders will remain available in reports.')">
                        @csrf

                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-5 rounded-lg transition">
                            Clear History
                        </button>
                    </form>
                </div>
            @endif

            @forelse ($orders as $date => $dailyOrders)

                <div class="bg-[#1f1f1f] rounded-lg shadow mb-6 overflow-hidden">

                    {{-- Date Header --}}
                    <div class="bg-[#292929] px-6 py-4 border-b border-[#383838]">
                        <h3 class="text-lg font-bold text-orange-400">
                            {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
                        </h3>
                    </div>

                    <div class="p-6 space-y-5">

                        @foreach ($dailyOrders as $index => $order)
                            <div class="bg-[#292929] border border-[#383838] rounded-x1 p-5 shadow-sm hover:shadow-md transition">

                                <div class="flex justify-between items-center mb-3">
                                    <div>
                                        <h4 class="font-bold text-lg text-white">
                                            Order #{{ $index + 1 }}
                                        </h4>

                                        <p class="text-gray-300 font-medium mt-1">
                                            {{ $order->customer->name }}
                                        </p>
                                    </div>

                                    <span class="font-bold text-orange-400">
                                        {{ number_format($order->total_lbp) }} LBP
                                    </span>
                                </div>

                                {{-- Shisha Flavors --}}
                                <div class="mb-3">
                                    <p class="font-bold text-sm text-gray-300 mb-2">
                                        Shisha Flavors
                                    </p>

                                    @foreach ($order->items as $item)
                                        <p class="text-gray-400">
                                            {{ $item->flavor->name }}
                                            × {{ $item->quantity }}
                                        </p>
                                    @endforeach
                                </div>

                                {{-- Add-ons --}}
                                <div class="text-sm text-gray-400 space-y-1 border-t border-[#383838] pt-3">

                                    @foreach ($order->addOns as $addOn)
                                        <p>
                                            {{ ucfirst(str_replace('_', ' ', $addOn->type)) }}
                                            × {{ $addOn->quantity }}
                                        </p>
                                    @endforeach

                                    @if ($order->has_delivery)
                                        <p>
                                            Delivery: Long Distance
                                        </p>
                                    @else
                                        <p>
                                            Delivery: No delivery
                                        </p>
                                    @endif

                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>

            @empty

                <div class="bg-[#1f1f1f] p-8 rounded-lg shadow text-center">
                    <p class="text-gray-400">
                        No orders have been recorded yet.
                    </p>
                </div>

            @endforelse

        </div>
    </div>
</x-app-layout>
