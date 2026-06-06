@extends('layouts.admin')

@section('title', 'Блюда')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold">Блюда</h2>
        <a href="{{ route('admin.dishes.create') }}" class="px-4 py-2 bg-mos-orange text-white rounded-lg text-sm font-medium hover:bg-mos-orange-light transition-colors">
            + Добавить
        </a>
    </div>

    @if($dishes->isEmpty())
        <p class="text-mos-gray">Блюд пока нет.</p>
    @else
        <div class="space-y-2">
            @foreach($dishes as $dish)
                <div class="bg-mos-card border border-mos-border rounded-xl p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium truncate {{ $dish->is_active ? '' : 'text-mos-gray line-through' }}">
                            {{ $dish->name }}
                        </p>
                        <p class="text-mos-gray text-xs mt-0.5">
                            {{ $dish->category->name }} · {{ $dish->formattedPrice() }}@if($dish->portion) · {{ $dish->portion }}@endif
                        </p>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('admin.dishes.edit', $dish) }}"
                           class="px-3 py-1.5 bg-mos-dark border border-mos-border rounded-lg text-xs hover:border-mos-orange transition-colors">
                            Изменить
                        </a>
                        <form method="POST" action="{{ route('admin.dishes.destroy', $dish) }}" onsubmit="return confirm('Удалить блюдо?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 bg-red-900/30 border border-red-800 rounded-lg text-xs text-red-300 hover:bg-red-900/50 transition-colors">
                                Удалить
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
