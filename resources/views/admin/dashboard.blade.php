@extends('layouts.admin')

@section('title', 'Главная')

@section('content')
    <h2 class="text-xl font-semibold mb-6">Панель управления</h2>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <a href="{{ route('admin.dishes.index') }}" class="bg-mos-card border border-mos-border rounded-xl p-5 hover:border-mos-orange/50 transition-colors">
            <p class="text-3xl font-bold text-mos-orange">{{ $dishesCount }}</p>
            <p class="text-mos-gray text-sm mt-1">Блюд в меню</p>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="bg-mos-card border border-mos-border rounded-xl p-5 hover:border-mos-orange/50 transition-colors">
            <p class="text-3xl font-bold text-mos-orange">{{ $categoriesCount }}</p>
            <p class="text-mos-gray text-sm mt-1">Категорий</p>
        </a>
        <a href="{{ route('admin.promotions.index') }}" class="bg-mos-card border border-mos-border rounded-xl p-5 hover:border-mos-orange/50 transition-colors">
            <p class="text-3xl font-bold text-mos-orange">{{ $promotionsCount }}</p>
            <p class="text-mos-gray text-sm mt-1">Акций</p>
        </a>
    </div>

    <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('admin.dishes.create') }}" class="px-4 py-2 bg-mos-orange text-white rounded-lg text-sm font-medium hover:bg-mos-orange-light transition-colors">
            + Добавить блюдо
        </a>
        <a href="{{ route('admin.promotions.create') }}" class="px-4 py-2 bg-mos-card border border-mos-border text-mos-text rounded-lg text-sm font-medium hover:border-mos-orange transition-colors">
            + Добавить акцию
        </a>
    </div>
@endsection
