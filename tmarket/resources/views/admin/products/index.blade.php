@extends('layouts.admin')

@section('title', 'Список товаров')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Товары</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition">
            <i class="fas fa-plus mr-2"></i> Добавить товар
        </a>
    </div>

    <div class="bg-white shadow-md rounded my-6 overflow-x-auto">
        <table class="min-w-full w-full table-auto">
            <thead>
            <tr class="bg-gray-200 text-gray-600 uppercase text-sm leading-normal">
                <th class="py-3 px-6 text-left">ID</th>
                <th class="py-3 px-6 text-left">Фото</th> <th class="py-3 px-6 text-left">Название</th>
                <th class="py-3 px-6 text-left">Цена</th>
                <th class="py-3 px-6 text-left">Категория</th>
                <th class="py-3 px-6 text-center">Действия</th>
            </tr>
            </thead>
            <tbody class="text-gray-600 text-sm font-light">
            @forelse($products as $product)
                <tr class="border-b border-gray-200 hover:bg-gray-100">
                    <td class="py-3 px-6 text-left font-bold">{{ $product->id }}</td>
                    <td class="py-3 px-6 text-left">
                        @if($product->thumbnail)
                            <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}" class="w-10 h-10 rounded object-cover border">
                        @else
                            <span class="text-gray-400 text-xs">Нет фото</span>
                        @endif
                    </td>
                    <td class="py-3 px-6 text-left">
                        <div class="font-medium">{{ $product->name }}</div>
                        <div class="text-xs text-gray-500">SKU: {{ $product->sku }}</div>
                    </td>
                    <td class="py-3 px-6 text-left">
                        {{ number_format($product->price, 2) }} ₸
                    </td>
                    <td class="py-3 px-6 text-left">
                            <span class="bg-purple-100 text-purple-800 py-1 px-3 rounded-full text-xs">
                                {{ $product->category->name }}
                            </span>
                    </td>
                    <td class="py-3 px-6 text-center">
                        <div class="flex item-center justify-center">
                            <a href="{{ route('admin.products.edit', $product) }}" class="w-4 mr-2 transform hover:text-purple-500 hover:scale-110">
                                <i class="fas fa-edit"></i>
                            </a>

                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Вы уверены?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-4 mr-2 transform hover:text-red-500 hover:scale-110">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-6 px-6 text-center text-gray-500">
                        Товаров пока нет.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection
