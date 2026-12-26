<nav x-data="{ open: false }" class="bg-[#171717] border-b border-[#333333]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">

                {{-- Logo --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-11 w-auto fill-current text-white" /> </a>
                </div>

                {{-- Desktop Navigation --}}
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex items-center">

                    {{-- Dashboard --}}
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>


                    {{-- Expenses --}}
                    <x-nav-link :href="route('expenses.index')" :active="request()->routeIs('expenses.*')">
                        Expenses
                    </x-nav-link>

                    {{-- Orders Dropdown --}}
                    <div class="hidden sm:flex sm:items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-3 py-2 border border-[#383838] text-sm leading-4 font-medium rounded-md bg-[#242424] hover:text-orange-400 hover:border-orange-500 focus:outline-none transition {{ request()->routeIs('orders.*', 'pickups.*') ? 'text-white border-red-500' : 'text-gray-300' }}">
                                    Orders
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('pickups.index')">
                                    Pickups
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('orders.history')">
                                    Order History
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    {{-- Management Dropdown --}}
                    <div class="hidden sm:flex sm:items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">
                                <button
                                    class="inline-flex items-center px-3 py-2 border border-[#383838] text-sm leading-4 font-medium rounded-md bg-[#242424] hover:text-orange-400 hover:border-orange-500 focus:outline-none transition {{ request()->routeIs('flavors.*', 'pricing.*') ? 'text-white border-red-500' : 'text-gray-300' }}">
                                    Management
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('flavors.index')">
                                    Manage Flavors
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('pricing.index')">
                                    Pricing
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>


                    {{-- Reports Dropdown --}}
                    <div class="hidden sm:flex sm:items-center">
                        <x-dropdown align="left" width="48">
                            <x-slot name="trigger">

                                <button
                                    class="inline-flex items-center px-3 py-2 border border-[#383838] text-sm leading-4 font-medium rounded-md bg-[#242424] hover:text-orange-400 hover:border-orange-500 focus:outline-none transition {{ request()->routeIs('reports.*') ? 'text-white border-red-500' : 'text-gray-300' }}">
                                    Reports
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>

                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('reports.daily')">
                                    Daily Report
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('reports.monthly')">
                                    Monthly Report
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('reports.yearly')">
                                    Yearly Report
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>

                </div>
            </div>

            {{-- Profile Dropdown --}}
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-[#383838] text-sm leading-4 font-medium rounded-md text-gray-300 bg-[#242424] hover:text-orange-400 hover:border-orange-500 focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- Hamburger --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button x-on:click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-300 hover:text-orange-400 hover:bg-[#333333] focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('expenses.index')" :active="request()->routeIs('expenses.*')">
                Expenses
            </x-responsive-nav-link>

            <div class="px-4 pt-3 pb-1 text-xs font-semibold uppercase text-gray-400">
                Orders
            </div>

            <x-responsive-nav-link :href="route('pickups.index')" :active="request()->routeIs('pickups.*')">
                Pickups
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('orders.history')" :active="request()->routeIs('orders.history')">
                Order History
            </x-responsive-nav-link>

            <div class="px-4 pt-3 pb-1 text-xs font-semibold uppercase text-gray-400">
                Management
            </div>

            <x-responsive-nav-link :href="route('flavors.index')" :active="request()->routeIs('flavors.*')">
                Manage Flavors
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('pricing.index')" :active="request()->routeIs('pricing.*')">
                Pricing
            </x-responsive-nav-link>

            <div class="px-4 pt-3 pb-1 text-xs font-semibold uppercase text-gray-400">
                Reports
            </div>

            <x-responsive-nav-link :href="route('reports.daily')" :active="request()->routeIs('reports.daily')">
                Daily Report
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('reports.monthly')" :active="request()->routeIs('reports.monthly')">
                Monthly Report
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('reports.yearly')" :active="request()->routeIs('reports.yearly')">
                Yearly Report
            </x-responsive-nav-link>

        </div>

        {{-- Mobile Profile --}}
        <div class="pt-4 pb-1 border-t border-[#383838]">
            <div class="px-4">
                <div class="font-medium text-base text-white">
                    {{ Auth::user()->name }}
                </div>

                <div class="font-medium text-sm text-gray-400">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>

    </div>
</nav>
