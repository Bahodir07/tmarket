@extends('layouts.admin')

@section('title', 'Дашборд')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Дашборд</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase">Категории</p>
                    <h2 class="text-3xl font-bold text-gray-800">{{ $stats['categories'] }}</h2>
                </div>
                <div class="text-blue-500 text-4xl">
                    <i class="fas fa-list"></i>
                </div>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="text-blue-500 text-sm hover:underline mt-4 block">Перейти к списку &rarr;</a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase">Товары</p>
                    <h2 class="text-3xl font-bold text-gray-800">{{ $stats['products'] }}</h2>
                </div>
                <div class="text-green-500 text-4xl">
                    <i class="fas fa-box"></i>
                </div>
            </div>
            <a href="{{ route('admin.products.index') }}" class="text-blue-500 text-sm hover:underline mt-4 block">Перейти к списку &rarr;</a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-gray-500 text-sm font-medium uppercase">Пользователи</p>
                    <h2 class="text-3xl font-bold text-gray-800">{{ $stats['users'] }}</h2>
                </div>
                <div class="text-purple-500 text-4xl">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="mt-8 bg-white p-6 rounded-lg shadow-md">
        <h3 class="text-xl font-bold text-gray-800">Добро пожаловать в панель управления TMarket!</h3>
        <p class="text-gray-600 mt-2">Здесь вы можете управлять магазином, отслеживать заказы и редактировать контент.</p>
    </div>
@endsection
