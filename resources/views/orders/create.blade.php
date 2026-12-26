<x-app-layout>
    <div class="mx-auto py-8 px-4" style="max-width: 800px;">

        <h1 class="text-2xl font-bold text-white mb-6">
            Add New Order
        </h1>

        @if (session('success'))
            <div class="bg-[#1f1f1f] text-green-400 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-[#1f1f1f] text-red-400 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('orders.store') }}" method="POST" class="bg-[#1f1f1f] p-6 rounded-xl shadow space-y-6">

            @csrf

            <!-- Customer -->
            <div>
                <label class="block font-semibold mb-2 text-white">
                    Customer
                </label>

                <div>
                    <label for="customer_name" class="block text-sm font-medium mb-1 text-gray-300">
                        Customer Name
                    </label>

                    <input type="text" name="customer_name" id="customer_name" list="customers-list" required
                        autocomplete="off" placeholder="Enter customer name" class="w-full rounded-lg border-[#383838] bg-[#292929] text-white">

                    <datalist id="customers-list">
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->name }}">
                        @endforeach
                    </datalist>
                </div>
            </div>


            <!-- Flavors -->
            <div>
                <div class="flex justify-between items-center mb-3">
                    <h2 class="font-bold text-lg text-white">Shisha Flavors</h2>

                    <button type="button" id="add-flavor"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2 rounded-lg shadow-sm"
                        style="background-color: #DC2626; color: white;">
                        + Add Flavor
                    </button>
                </div>

                <div id="flavors-container" class="space-y-3">

                    <div class="flavor-row bg-[#292929] p-4 rounded-lg border border-[#383838]"
                        style="display: grid; grid-template-columns: 2fr 1fr; gap: 16px; align-items: end;">
                        <div>
                            <label class="block text-sm mb-1 text-gray-300">Flavor</label>

                            <select name="flavors[0][id]" required class="w-full rounded-lg border-[#383838] bg-[#292929] text-white">
                                <option value="">Select Flavor</option>

                                @foreach ($flavors as $flavor)
                                    <option value="{{ $flavor->id }}">
                                        {{ $flavor->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm mb-1 text-gray-300">Quantity</label>

                            <input type="number" name="flavors[0][quantity]" min="1" value="1" required
                                class="w-full rounded-lg border-[#383838] bg-[#292929] text-white">
                        </div>

                    </div>

                </div>
            </div>


            <!-- Add-ons -->
            <div>
                <h2 class="font-bold text-lg mb-3 text-white">Add-ons</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block mb-1 text-gray-300">Charcoal Quantity</label>
                        <input type="number" name="charcoal_quantity" min="0"
                            value="{{ old('charcoal_quantity', 0) }}" class="w-full rounded-lg border-[#383838] bg-[#292929] text-white">
                    </div>

                    <div>
                        <label class="block mb-1 text-gray-300">Extra Head Quantity</label>
                        <input type="number" name="extra_head_quantity" min="0"
                            value="{{ old('extra_head_quantity', 0) }}" class="w-full rounded-lg border-[#383838] bg-[#292929] text-white">
                    </div>

                </div>
            </div>

            <!-- Delivery -->
            <div class="flex items-center gap-3 bg-[#292929] border border-[#383838] rounded-lg p-4">
                <input type="checkbox" name="has_delivery" value="1" class="rounded border-[#383838] text-red-600">

                <label class="font-semibold text-gray-300">
                    Long-distance delivery
                </label>
            </div>

            <!-- Submit -->
            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-3 rounded-lg shadow-md border border-red-700"
                    style="background-color: #DC2626; color: white;">
                    Save Order
                </button>
            </div>

        </form>
    </div>
</x-app-layout>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        let flavorIndex = 1;

        const container = document.getElementById('flavors-container');
        const addButton = document.getElementById('add-flavor');

        addButton.addEventListener('click', function() {

            const firstSelect = container.querySelector('select');
            const options = firstSelect.innerHTML;

            const row = document.createElement('div');

            row.className = 'flavor-row items-end bg-[#292929] p-4 rounded-lg border border-[#383838]';
            row.style.display = 'grid';
            row.style.gridTemplateColumns = '2fr 1fr';
            row.style.gap = '16px';
            row.style.alignItems = 'end';
            row.innerHTML = `
    <div>
        <label class="block text-sm mb-1">Flavor</label>

        <select name="flavors[${flavorIndex}][id]"
                required
                class="w-full rounded-lg border-[#383838] bg-[#292929] text-white">
            ${options}
        </select>
    </div>

    <div>
        <label class="block text-sm mb-1">Quantity</label>

        <input type="number"
               name="flavors[${flavorIndex}][quantity]"
               min="1"
               value="1"
               required
               class="w-full rounded-lg border-[#383838] bg-[#292929] text-white">
    </div>

    <div style="grid-column: 1 / -1;">
        <button type="button"
                class="remove-flavor text-red-600 hover:text-red-800 text-sm font-semibold">
            Remove
        </button>
    </div>
`;

            container.appendChild(row);

            flavorIndex++;
        });

        container.addEventListener('click', function(event) {

            if (event.target.classList.contains('remove-flavor')) {
                event.target.closest('.flavor-row').remove();
            }

        });

    });
</script>
