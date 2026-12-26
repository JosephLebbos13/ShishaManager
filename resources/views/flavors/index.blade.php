<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Manage Shisha Flavors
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

            {{-- Add Flavor Form --}}
            <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] mb-6">
                <h3 class="text-lg font-bold text-white mb-4 pb-3 border-b border-[#383838]">Add New Flavor</h3>
                <form method="POST" action="{{ route('flavors.store') }}">
                    @csrf

                    <div class="flex gap-3">
                        <input type="text" name="name" placeholder="Enter flavor name" required
                            class="flex-1 rounded-lg border-[#383838] bg-[#292929] text-white placeholder-gray-400 focus:border-red-600 focus:ring-red-600">

                        <button type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white font-bold px-6 py-3 rounded-lg shadow-md border border-red-700"
                            style="background-color: #DC2626; color: white;">
                            Add Flavor
                        </button>
                    </div>

                    @error('name')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </form>
            </div>

            {{-- Flavors List --}}
            <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                <h3 class="text-lg font-bold text-white mb-4 pb-3 border-b border-[#383838]">Saved Flavors</h3>
                @forelse ($flavors as $flavor)
                    <div
                        class="flex justify-between items-center bg-[#292929] border border-[#383838] rounded-lg px-4 py-3 mb-2">
                        <span class="text-white">{{ $flavor->name }}</span>

                        <form method="POST" action="{{ route('flavors.destroy', $flavor) }}"
                            onsubmit="return confirm('Are you sure you want to delete this flavor?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white text-xs font-bold px-3 py-2 rounded-lg transition">
                                Delete
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-400">
                        No flavors added yet.
                    </p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
