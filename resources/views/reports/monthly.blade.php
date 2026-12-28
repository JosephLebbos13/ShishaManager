<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            Monthly Report
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Month selector --}}
            <form method="GET" action="{{ route('reports.monthly') }}"
                class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838] mb-4"> <label for="month"
                    class="block font-medium mb-2 text-gray-300">
                    Select Month
                </label>

                <input type="month" name="month" id="month" value="{{ $month }}"
                    onchange="this.form.submit()" class="border-[#383838] bg-[#292929] text-white rounded-md shadow-sm">
            </form>

            {{-- Report totals --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                    <h3 class="font-semibold text-white">Shishas Delivered</h3>
                    <p class="text-2xl font-bold mt-2 text-white">
                        {{ $shishasDelivered }}
                    </p>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                    <h3 class="font-semibold text-white">USD Income</h3>
                    <p class="text-2xl font-bold mt-2 text-white">
                        ${{ number_format($usdIncome, 2) }}
                    </p>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                    <h3 class="font-semibold text-white">LBP Income</h3>
                    <p class="text-2xl font-bold mt-2 text-white">
                        {{ number_format($lbpIncome, 0) }} LBP
                    </p>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                    <h3 class="font-semibold text-white">USD Expenses</h3>
                    <p class="text-2xl font-bold mt-2 text-white">
                        ${{ number_format($expensesUsd, 2) }}
                    </p>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                    <h3 class="font-semibold text-white">LBP Expenses</h3>
                    <p class="text-2xl font-bold mt-2 text-white">
                        {{ number_format($expensesLbp, 0) }} LBP
                    </p>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl shadow-sm border border-[#383838]">
                    <h3 class="font-semibold text-white">Net Income</h3>
                    <p class="text-lg font-bold mt-2 text-white">
                        ${{ number_format($netIncomeUsd, 2) }}
                    </p>
                    <p class="text-lg font-bold text-white">
                        {{ number_format($netIncomeLbp, 0) }} LBP
                    </p>
                </div>

            </div>

            {{-- Financial Charts --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-6">

                <div class="bg-[#1f1f1f] p-6 rounded-xl border border-[#383838]">
                    <h3 class="font-semibold text-white mb-4">
                        Daily USD Income vs Expenses
                    </h3>
                    <div class="relative h-72">
                        <canvas id="usdChart"></canvas>
                    </div>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl border border-[#383838]">
                    <h3 class="font-semibold text-white mb-4">
                        Daily LBP Income vs Expenses
                    </h3>
                    <div class="relative h-72">
                        <canvas id="lbpChart"></canvas>
                    </div>
                </div>

                <div class="bg-[#1f1f1f] p-6 rounded-xl border border-[#383838] lg:col-span-2">
                    <h3 class="font-semibold text-white mb-4">
                        Most Popular Shisha Flavors
                    </h3>
                    <div class="relative h-80">
                        <canvas id="flavorsChart"></canvas>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const labels = @json($chartLabels);

            const chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#ffffff'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            color: '#cccccc'
                        },
                        grid: {
                            color: '#383838'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#cccccc'
                        },
                        grid: {
                            color: '#383838'
                        }
                    }
                }
            };

            // USD Income vs Expenses
            new window.Chart(document.getElementById('usdChart'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                            label: 'Income ($)',
                            data: @json($dailyUsdIncome),
                            borderColor: '#22c55e',
                            backgroundColor: '#22c55e',
                            tension: 0.3
                        },
                        {
                            label: 'Expenses ($)',
                            data: @json($dailyUsdExpenses),
                            borderColor: '#ef4444',
                            backgroundColor: '#ef4444',
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    ...chartOptions,
                    scales: {
                        ...chartOptions.scales,
                        y: {
                            beginAtZero: true,
                            min: 0,
                            max: 150,
                            ticks: {
                                color: '#cccccc',
                                stepSize: 15
                            },
                            grid: {
                                color: '#383838'
                            }
                        }
                    }
                }
            });

            // LBP Income vs Expenses
            new window.Chart(document.getElementById('lbpChart'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                            label: 'Income (Millions LBP)',
                            data: @json($dailyLbpIncome).map(value => value / 1000000),
                            borderColor: '#22c55e',
                            backgroundColor: '#22c55e',
                            tension: 0.3
                        },
                        {
                            label: 'Expenses (Millions LBP)',
                            data: @json($dailyLbpExpenses).map(value => value / 1000000),
                            borderColor: '#ef4444',
                            backgroundColor: '#ef4444',
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    ...chartOptions,
                    scales: {
                        ...chartOptions.scales,
                        y: {
                            beginAtZero: true,
                            min: 0,
                            max: 15,
                            ticks: {
                                color: '#cccccc',
                                stepSize: 1.5
                            },
                            grid: {
                                color: '#383838'
                            }
                        }
                    }
                }
            });
            // Most Popular Shisha Flavors
            new window.Chart(document.getElementById('flavorsChart'), {
                type: 'bar',
                data: {
                    labels: @json($flavorLabels),
                    datasets: [{
                        data: @json($flavorQuantities),
                        backgroundColor: @json($flavorLabels).map(flavor => {
                            const flavorColors = {
                                'حامض و نعنع': '#3b82f6',
                                'تفاحتين': '#ef4444',
                                'عنب': '#22c55e',
                                'بطيخ و نعنع': '#000000',
                                'لوف': '#eab308'
                            };

                            return flavorColors[flavor] ?? '#f97316';
                        }),
                        borderRadius: 6
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                color: '#cccccc',
                                precision: 0
                            },
                            grid: {
                                color: '#383838'
                            }
                        },
                        y: {
                            ticks: {
                                color: '#ffffff'
                            },
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

        });
    </script>
</x-app-layout>
