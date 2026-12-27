<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Shisha Pickup
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-[#1f1f1f] text-green-400 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-[#1f1f1f] text-red-400 p-4 rounded-lg mb-5">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-5 flex justify-end">
                <a href="{{ route('pickups.pdf') }}"
                   id="download-pickups-pdf"
                   class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-lg shadow-md border border-red-700 transition"
                   style="background-color: #DC2626; color: white;">
                    Download PDF
                </a>
            </div>

            <form method="POST" action="{{ route('pickups.store') }}">
                @csrf

                @php
                    $allOrders = $orders->flatten();

                    $orderNumbers = $allOrders->values()->mapWithKeys(function ($order, $index) {
                        return [$order->id => $index + 1];
                    });
                @endphp

                @forelse ($orders as $customerOrders)

                    @php
                        $customer = $customerOrders->first()->customer;
                    @endphp

                    <div class="bg-[#1f1f1f] rounded-xl shadow-sm border border-[#383838] mb-5 p-6">
                        <h3 class="text-lg font-bold text-white mb-4 pb-3 border-b border-[#383838]">
                            {{ $customer->name }}
                        </h3>

                        @foreach ($customerOrders as $order)
                            <div
                                class="bg-[#292929] border border-[#383838] rounded-xl p-5 mb-3 shadow-sm hover:shadow-md transition">
                                <div class="flex justify-between items-center mb-3">
                                    <div>
                                        <p class="font-bold text-white text-base">
                                            Order #{{ $orderNumbers[$order->id] }}
                                        </p>

                                        <p class="text-sm text-gray-400">
                                            {{ $order->order_date->format('d-m-Y') }}
                                        </p>
                                    </div>

                                    <label class="flex items-center gap-2 text-gray-300 cursor-pointer select-none">
                                        <input type="checkbox" name="orders[]" value="{{ $order->id }}"
                                            class="rounded border-[#383838] text-red-600">
                                        <span class="text-sm font-medium">
                                            Picked up
                                        </span>
                                    </label>
                                </div>

                                <div
                                    class="bg-[#1f1f1f] rounded-lg border border-[#383838] p-3 space-y-2 text-sm text-gray-300">
                                    @foreach ($order->items as $item)
                                        <p>
                                            {{ $item->flavor->name }}
                                            × {{ $item->quantity }}
                                        </p>
                                    @endforeach

                                    @foreach ($order->addOns as $addOn)
                                        <p>
                                            {{ ucfirst(str_replace('_', ' ', $addOn->type)) }}
                                            × {{ $addOn->quantity }}
                                        </p>
                                    @endforeach
                                </div>

                            </div>
                        @endforeach

                    </div>

                @empty

                    <div class="bg-[#1f1f1f] rounded-xl shadow-sm border border-[#383838] p-10 text-center">
                        <p class="text-gray-400">
                            No pending pickups!
                        </p>
                    </div>

                @endforelse

                @if ($orders->isNotEmpty())
                    <div class="pt-2">
                        <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-lg shadow-md border border-red-700"
                            style="background-color: #DC2626; color: white;">
                            Submit Pickup
                        </button>
                    </div>
                @endif

            </form>

        </div>
    </div>

    <script>
        document.getElementById('download-pickups-pdf')?.addEventListener('click', async function (event) {
            if (!navigator.share || !navigator.canShare) {
                return;
            }
            event.preventDefault();
            const button = this;
            const originalText = button.textContent;
            try {
                button.textContent = 'Preparing PDF...';
                const response = await fetch(button.href);
                if (!response.ok) {
                    throw new Error('PDF generation failed.');
                }
                const blob = await response.blob();
                const file = new File(
                    [blob],
                    'pending-pickups.pdf',
                    { type: 'application/pdf' }
                );
                if (navigator.canShare({ files: [file] })) {
                    await navigator.share({
                        files: [file],
                        title: 'Pending Pickups'
                    });
                } else {
                    window.location.href = button.href;
                }
            } catch (error) {
                if (error.name !== 'AbortError') {
                    alert('Could not share the PDF. Please try again.');
                    console.error(error);
                }
            } finally {
                button.textContent = originalText;
            }
        });
    </script>
</x-app-layout>
