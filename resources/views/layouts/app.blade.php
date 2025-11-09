<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventory Dashboard')</title>
    <script src="//unpkg.com/alpinejs" defer></script>
    @vite('resources/css/app.css')
</head>

<body class="bg-linear-to-br from-gray-50 to-blue-50 min-h-screen">

    <div class="container mx-auto px-4 py-8 max-w-7xl">

        <!-- Navigation -->
        <nav class="mb-8 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center space-x-1">
                <a href="{{ route('purchases.index') }}"
                    class="px-6 py-3 rounded-xl font-semibold transition-all duration-200 {{ Request::is('purchases*') ? 'bg-linear-to-r from-blue-600 to-indigo-600 text-white shadow-md' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                    Purchases
                </a>
                <a href="{{ route('sales.index') }}"
                    class="px-6 py-3 rounded-xl font-semibold transition-all duration-200 {{ Request::is('sales*') ? 'bg-linear-to-r from-blue-600 to-indigo-600 text-white shadow-md' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-600' }}">
                    Sales
                </a>
            </div>

        </nav>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-6 py-4 rounded-r-lg mb-6 shadow-sm animate-fadeIn"
                role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-3 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Main Content -->
        @yield('content')

    </div>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 0.3s ease-out;
        }
    </style>

</body>

</html>
