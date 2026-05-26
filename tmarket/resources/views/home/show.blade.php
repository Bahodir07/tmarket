@extends('layouts.user')

@section('title', $product->name)

@section('content')
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/2 bg-gray-100 flex items-center justify-center p-8">
                @if($product->thumbnail)
                    <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}"
                         class="max-h-96 object-contain rounded-lg shadow-sm">
                @else
                    <div class="text-gray-400 text-6xl"><i class="fas fa-image"></i></div>
                @endif
            </div>

            <div class="md:w-1/2 p-8">
                <div class="text-sm text-gray-500 mb-2 uppercase tracking-wide font-semibold">
                    {{ $product->category->name }} &bull; SKU: {{ $product->sku }}
                </div>

                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>

                <div class="text-4xl font-bold text-blue-600 mb-6">
                    {{ number_format($product->price, 0, '.', ' ') }} ₸
                </div>

                @if($product->quantity > 0)
                    <div class="inline-block bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full mb-6">
                        В наличии: {{ $product->quantity }} шт.
                    </div>
                @else
                    <div class="inline-block bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full mb-6">
                        Нет в наличии
                    </div>
                @endif

                <p class="text-gray-600 leading-relaxed mb-8">
                    {{ $product->description ?? 'Описание отсутствует.' }}
                </p>

                <div class="flex space-x-4">
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition transform hover:-translate-y-1 shadow-lg w-full">
                            <i class="fas fa-shopping-cart mr-2"></i> Купить
                        </button>
                    </form>
                    <a href="{{ route('home') }}"
                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-3 px-6 rounded-lg text-center transition">
                        Назад
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
