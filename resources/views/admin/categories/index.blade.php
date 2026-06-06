@extends('layouts.admin')

@section('title', 'Категории')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold">Категории</h2>
        <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-mos-orange text-white rounded-lg text-sm font-medium hover:bg-mos-orange-light transition-colors">
            + Добавить
        </a>
    </div>

    @if($categories->isEmpty())
        <p class="text-mos-gray">Категорий пока нет.</p>
    @else
        <div class="space-y-2">
            @foreach($categories as $category)
                <div class="bg-mos-card border border-mos-border rounded-xl p-4 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-medium {{ $category->is_active ? '' : 'text-mos-gray line-through' }}">
                            {{ $category->name }}
                        </p>
                        <p class="text-mos-gray text-xs mt-0.5">{{ $category->dishes_count }} блюд · порядок {{ $category->sort_order }}</p>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           class="px-3 py-1.5 bg-mos-dark border border-mos-border rounded-lg text-xs hover:border-mos-orange transition-colors">
                            Изменить
                        </a>
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Удалить категорию и все блюда в ней?')">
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
