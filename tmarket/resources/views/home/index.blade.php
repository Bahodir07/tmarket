@extends('layouts.user')
@section('title', 'Главная страница')

@section('content')
    <div class="bg-blue-600 rounded-lg p-12 mb-10 text-center text-white shadow-lg">
        <h1 class="text-4xl font-bold mb-4">Добро пожаловать в TMarket! 🚀</h1>
    </div>

    <h2 class="text-2xl font-bold text-gray-800 mb-6">Новинки каталога</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($products as $product)
            <a href="{{ route('product.show', $product) }}"
               class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 block">

                <div class="h-48 overflow-hidden bg-gray-100 flex items-center justify-center">
                    @if($product->thumbnail)
                        <img src="{{ asset('storage/' . $product->thumbnail) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-gray-400">Нет фото</span>
                    @endif
                </div>

                <div class="p-4">
                    <div class="text-xs text-gray-500 mb-1">
                        {{ $product->category->name }}
                    </div>

                    <h3 class="font-bold text-lg text-gray-800 truncate">
                        {{ $product->name }}
                    </h3>

                    <div class="flex justify-between items-center mt-4">
                <span class="text-blue-600 font-bold text-xl">
                    {{ number_format($product->price, 0, '.', ' ') }} ₸
                </span>
                        <form action="{{ route('cart.add', $product) }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-full transition z-10 relative">
                                <i class="fas fa-shopping-cart"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center text-gray-500 py-12">
                Товаров пока нет. Загляните позже!
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $products->links() }}
    </div>
@endsection
