<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ShishaManager</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-[#111111] text-white">

    <div class="min-h-screen flex flex-col">

        <!-- Navigation -->
        <nav class="bg-[#171717] shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

                <h1 class="text-2xl font-bold text-white">
                    ShishaManager
                </h1>

                <div class="flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="px-5 py-2 rounded-lg text-white font-semibold"
                           style="background-color: #DC2626;">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-5 py-2 rounded-lg text-white font-semibold"
                           style="background-color: #DC2626;">
                            Log In
                        </a>
                    @endauth
                </div>

            </div>
        </nav>

        <!-- Main Content -->
        <main class="flex-1 flex items-center justify-center px-6 py-16">

            <div class="max-w-3xl text-center">

                <div class="mb-6">
                    <img src="{{ asset('images/shisha.jpg') }}" alt="Shisha Logo" class="w-[250px] h-[250px] object-contain mx-auto mb-6">
                </div>

                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                    Welcome to ShishaManager
                </h2>

                <p class="text-lg text-white leading-relaxed mb-10">
                    Manage your shisha orders, expenses, and daily income
                    in one simple and organized place.
                </p>

                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-block px-8 py-3 rounded-xl text-white font-semibold shadow-md"
                       style="background-color: #DC2626;">
                        Go to Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-block px-8 py-3 rounded-xl text-white font-semibold shadow-md"
                       style="background-color: #DC2626;">
                        Get Started
                    </a>
                @endauth

            </div>

        </main>

        <!-- Footer -->
        <footer class="text-center py-5 text-sm text-gray-400">
            © {{ date('Y') }} ShishaManager. All rights reserved.
        </footer>

    </div>

</body>
</html>
