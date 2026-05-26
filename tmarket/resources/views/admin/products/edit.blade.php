@extends('layouts.admin')

@section('title', 'Редактировать товар')

@section('content')
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Редактировать: {{ $product->name }}</h2>

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Название</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Категория</label>
                <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Изображение</label>

                @if($product->thumbnail)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $product->thumbnail) }}" class="w-32 h-32 object-cover rounded border">
                        <p class="text-gray-500 text-xs mt-1">Текущее изображение</p>
                    </div>
                @endif

                <input type="file" name="thumbnail" class="w-full px-3 py-2 border border-gray-300 rounded">
                <p class="text-gray-500 text-xs mt-1">Оставьте пустым, если не хотите менять</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Цена</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Количество</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-6">
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Отмена</a>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Обновить</button>
            </div>
        </form>
    </div>
@endsection
