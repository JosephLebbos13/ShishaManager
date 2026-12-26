<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Expenses
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="p-4 bg-[#1f1f1f] text-green-400 rounded-lg mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-[#1f1f1f] text-red-400 rounded-lg mb-4">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] mb-4">
                <h3 class="text-lg font-bold mb-4 text-white">Add Expense</h3>

                <form method="POST" action="{{ route('expenses.store') }}">
                    @csrf

                    <div class="space-y-4">

                        <div>
                            <label class="block font-medium mb-1 text-gray-300">
                                Description
                            </label>
                            <input type="text" name="description" value="{{ old('description') }}"
                                class="w-full rounded-lg border-[#383838] bg-[#292929] text-white focus:bg-[#292929] focus:border-red-600 focus:ring-red-600"
                                placeholder="Enter expense description" required>
                        </div>

                        <div>
                            <label class="block font-medium mb-1 text-gray-300">
                                Amount in USD ($)
                            </label>
                            <input type="number" name="amount_usd" value="{{ old('amount_usd', 0) }}" min="0"
                                step="0.01" class="w-full rounded-lg border-[#383838] bg-[#292929] text-white"
                                required>
                        </div>

                        <div>
                            <label class="block font-medium mb-1 text-gray-300">
                                Amount in LBP
                            </label>
                            <input type="number" name="amount_lbp" value="{{ old('amount_lbp', 0) }}" min="0"
                                step="0.01" class="w-full rounded-lg border-[#383838] bg-[#292929] text-white"
                                required>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full md:w-auto px-5 py-2 rounded-lg text-white"
                                style="background-color: #DC2626;">
                                Save Expense
                            </button>
                        </div>

                    </div>
                </form>
            </div>
            @forelse ($expenses as $date => $dailyExpenses)

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] mb-4">
                    <h3 class="text-lg font-bold mb-4 text-orange-400">
                        {{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}
                    </h3>

                    <div class="space-y-4">

                        @foreach ($dailyExpenses as $expense)
                            <div
                                class="bg-[#292929] border border-[#383838] rounded-xl p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-3 shadow-sm hover:shadow-md transition">

                                <div
                                    class="bg-[#292929] border border-[#383838] rounded-xl p-5 flex flex-row items-center justify-between gap-3 shadow-sm hover:shadow-md transition">

                                    <div>
                                        <p class="font-semibold text-white">
                                            {{ $expense->description }}
                                        </p>

                                        <p class="text-sm text-gray-400">
                                            USD: ${{ number_format($expense->amount_usd, 2) }}
                                        </p>

                                        <p class="text-sm text-gray-400">
                                            LBP: {{ number_format($expense->amount_lbp) }}
                                        </p>
                                    </div>

                                    <form method="POST" action="{{ route('expenses.destroy', $expense) }}"
                                        class="self-center"
                                        onsubmit="return confirm('Are you sure you want to delete this expense?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-3 py-2 rounded-lg transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                    </div>

                </div>

            @empty

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] text-gray-400">
                    No expenses recorded yet.
                </div>

            @endforelse
        </div>
    </div>
</x-app-layout>
