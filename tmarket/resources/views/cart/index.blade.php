@extends('layouts.user')

@section('title', 'Корзина')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Корзина покупок</h1>

    @if(count($cart) > 0)

        <div class="flex flex-col md:flex-row gap-6">
            <div class="md:w-3/4">
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                        <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                            <th class="py-3 px-6">Товар</th>
                            <th class="py-3 px-6 text-center">Цена</th>
                            <th class="py-3 px-6 text-center">Кол-во</th>
                            <th class="py-3 px-6 text-center">Сумма</th>
                            <th class="py-3 px-6 text-center">Удалить</th>
                        </tr>
                        </thead>
                        <tbody class="text-gray-600 text-sm font-light">
                        @foreach($cart as $id => $item)
                            <tr class="border-b border-gray-200 hover:bg-gray-50">
                                <td class="py-3 px-6 text-left whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="mr-3">
                                            @if($item['thumbnail'])
                                                <img class="w-12 h-12 rounded border object-cover"
                                                     src="{{ asset('storage/' . $item['thumbnail']) }}"/>
                                            @else
                                                <div
                                                    class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center text-gray-500">
                                                    <i class="fas fa-camera"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <span class="font-medium">{{ $item['name'] }}</span>
                                    </div>
                                </td>

                                <td class="py-3 px-6 text-center">
                                    {{ number_format($item['price'], 0, '.', ' ') }} ₸
                                </td>

                                <td class="py-3 px-6 text-center">
                                        <span class="bg-gray-200 text-gray-700 py-1 px-3 rounded text-xs font-bold">
                                            {{ $item['quantity'] }}
                                        </span>
                                </td>

                                <td class="py-3 px-6 text-center font-bold">
                                    {{ number_format($item['price'] * $item['quantity'], 0, '.', ' ') }} ₸
                                </td>

                                <td class="py-3 px-6 text-center">
                                    <form action="{{ route('cart.remove', $id )}}" method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="text-red-500 hover:text-red-700 transform hover:scale-110 transition">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="md:w-1/4">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-lg font-bold mb-4">Итого</h2>

                    <div class="flex justify-between mb-2 text-lg font-bold">
                        <span>К оплате:</span>
                        <span class="text-blue-600">{{ number_format($totalPrice, 0, '.', ' ') }} ₸</span>
                    </div>

                    <p class="text-gray-500 text-sm mb-6">Включая налоги и доставку</p>

                    <button
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition">
                        Оформить заказ
                    </button>

                    <a href="{{ route('home') }}" class="block text-center mt-4 text-blue-500 hover:underline text-sm">
                        Продолжить покупки
                    </a>
                </div>
            </div>
        </div>

    @else
        <div class="text-center py-20 bg-white rounded-lg shadow-md">
            <div class="text-gray-300 mb-4">
                <i class="fas fa-shopping-cart text-6xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">Ваша корзина пуста</h2>
            <p class="text-gray-500 mb-8">Но это легко исправить!</p>
            <a href="{{ route('home') }}"
               class="bg-blue-600 text-white px-6 py-3 rounded-full font-bold hover:bg-blue-700 transition">
                Перейти в каталог
            </a>
        </div>
    @endif

@endsection
