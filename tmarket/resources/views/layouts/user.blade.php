<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TMarket')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans leading-normal tracking-normal text-gray-800">

<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">

        <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600 hover:text-blue-800 transition">
            <i class="fas fa-shopping-bag mr-2"></i>TMarket
        </a>

        <div class="flex items-center space-x-6">

            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-blue-600 font-medium">
                        <i class="fas fa-tools"></i> Админка
                    </a>
                @endif
            @endauth

            <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-blue-600">
                <i class="fas fa-shopping-cart text-xl"></i>
                <span
                    class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center">
                    {{ $totalQuantity }}
                </span>
            </a>

                @auth
                    <div class="relative" x-data="{ open: false }">

                        <button @click="open = !open" class="flex items-center text-gray-600 hover:text-blue-600 focus:outline-none">
                            <span class="mr-1">{{ auth()->user()->name }}</span>
                            <i class="fas fa-caret-down transition-transform duration-200" :class="{'rotate-180': open}"></i>
                        </button>

                        <div x-show="open"
                             @click.outside="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 border z-50"
                             style="display: none;"> <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Выход
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium">Войти</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-full font-medium transition">
                        Регистрация
                    </a>
                @endauth

        </div>
    </div>
</nav>

<main class="container mx-auto px-6 py-8">
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif
    @yield('content')
</main>

<footer class="bg-gray-800 text-white py-8">
    <div class="container mx-auto px-6 text-center">
        <p class="mb-2">&copy; {{ date('Y') }} TMarket. Все права защищены.</p>
        <div class="space-x-4">
            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram"></i></a>
            <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
        </div>
    </div>
</footer>

</body>
</html>
