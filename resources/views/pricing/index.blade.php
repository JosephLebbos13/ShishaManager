<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Manage Pricing
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
                <div class="bg-[#1f1f1f] text-green-400 p-4 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pricing Form --}}
            <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">

                <h3 class="text-lg font-bold text-white mb-4 pb-3 border-b border-[#383838]">
                    Update Prices
                </h3>

                <form method="POST" action="{{ route('pricing.update') }}">
                    @csrf

                    <div class="space-y-4">

                        {{-- Shisha Price --}}
                        <div>
                            <label class="block text-white font-medium mb-2">
                                Shisha Price (LBP)
                            </label>
                            <input type="number" name="shisha_price"
                                value="{{ old('shisha_price', $pricing->shisha_price) }}"
                                min="0" step="0.01" required
                                class="w-full rounded-lg border-[#383838] bg-[#292929] text-white placeholder-gray-400 focus:border-red-600 focus:ring-red-600">
                            @error('shisha_price')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Charcoal Price --}}
                        <div>
                            <label class="block text-white font-medium mb-2">
                                Charcoal Price (LBP)
                            </label>
                            <input type="number" name="charcoal_price"
                                value="{{ old('charcoal_price', $pricing->charcoal_price) }}"
                                min="0" step="0.01" required
                                class="w-full rounded-lg border-[#383838] bg-[#292929] text-white focus:border-red-600 focus:ring-red-600">
                            @error('charcoal_price')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Extra Head Price --}}
                        <div>
                            <label class="block text-white font-medium mb-2">
                                Extra Head Price (LBP)
                            </label>
                            <input type="number" name="extra_head_price"
                                value="{{ old('extra_head_price', $pricing->extra_head_price) }}"
                                min="0" step="0.01" required
                                class="w-full rounded-lg border-[#383838] bg-[#292929] text-white focus:border-red-600 focus:ring-red-600">
                            @error('extra_head_price')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Delivery Fee --}}
                        <div>
                            <label class="block text-white font-medium mb-2">
                                Delivery Fee (LBP)
                            </label>
                            <input type="number" name="delivery_fee"
                                value="{{ old('delivery_fee', $pricing->delivery_fee) }}"
                                min="0" step="0.01" required
                                class="w-full rounded-lg border-[#383838] bg-[#292929] text-white focus:border-red-600 focus:ring-red-600">
                            @error('delivery_fee')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- USD Exchange Rate --}}
                        <div>
                            <label class="block text-white font-medium mb-2">
                                USD Exchange Rate (LBP)
                            </label>
                            <input type="number" name="usd_exchange_rate"
                                value="{{ old('usd_exchange_rate', $pricing->usd_exchange_rate) }}"
                                min="0.01" step="0.01" required
                                class="w-full rounded-lg border-[#383838] bg-[#292929] text-white focus:border-red-600 focus:ring-red-600">
                            @error('usd_exchange_rate')
                                <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div class="mt-6">
                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-lg shadow-md border border-red-700"
                            style="background-color: #DC2626; color: white;">
                            Save Prices
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
