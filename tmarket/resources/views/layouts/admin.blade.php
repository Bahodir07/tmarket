<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - TMarket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

<nav class="bg-gray-800 text-white p-4 shadow-lg fixed w-full z-10 top-0">
    <div class="container mx-auto flex justify-between items-center">
        <div class="font-bold text-xl">🚀 TMarket Admin</div>
        <div class="relative" x-data="{ open: false }">

            <button @click="open = !open"
                    class="flex items-center text-gray-300 hover:text-white focus:outline-none transition">
                <span class="mr-2 font-medium">{{ auth()->user()->name }}</span>
                <i class="fas fa-chevron-down text-xs transition-transform duration-200"
                   :class="{'rotate-180': open}"></i>
            </button>

            <div x-show="open"
                 @click.outside="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="transform opacity-0 scale-95"
                 x-transition:enter-end="transform opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="transform opacity-100 scale-100"
                 x-transition:leave-end="transform opacity-0 scale-95"
                 class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 text-gray-800"
                 style="display: none;">

                <a href="{{ route('home') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 transition">
                    <i class="fas fa-external-link-alt mr-2 text-gray-400"></i> На сайт
                </a>

                <div class="border-t border-gray-100 my-1"></div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i> Выход
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="flex flex-col md:flex-row pt-16 min-h-screen">

    <aside class="bg-gray-700 w-full md:w-64 text-gray-200">
        <ul class="list-reset py-4">
            <li class="px-4 py-2 hover:bg-gray-600 border-l-4 border-transparent hover:border-blue-500">
                <a href="{{ route('admin.dashboard') }}" class="block"><i class="fas fa-tachometer-alt mr-2"></i>
                    Дашборд</a>
            </li>
            <li class="px-4 py-2 hover:bg-gray-600 border-l-4 border-transparent hover:border-blue-500">
                <a href="{{ route('admin.categories.index') }}" class="block"><i class="fas fa-list mr-2"></i> Категории</a>
            </li>
            <li class="px-4 py-2 hover:bg-gray-600 border-l-4 border-transparent hover:border-blue-500">
                <a href="{{ route('admin.products.index') }}" class="block"><i class="fas fa-list mr-2"></i> Товары </a>
            </li>
        </ul>
    </aside>

    <main class="w-full p-6">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        @yield('content')
    </main>
</div>

</body>
</html>
