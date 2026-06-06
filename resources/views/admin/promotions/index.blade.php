@extends('layouts.admin')

@section('title', 'Акции')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold">Акции</h2>
        <a href="{{ route('admin.promotions.create') }}" class="px-4 py-2 bg-mos-orange text-white rounded-lg text-sm font-medium hover:bg-mos-orange-light transition-colors">
            + Добавить
        </a>
    </div>

    @if($promotions->isEmpty())
        <p class="text-mos-gray">Акций пока нет.</p>
    @else
        <div class="space-y-2">
            @foreach($promotions as $promotion)
                <div class="bg-mos-card border border-mos-border rounded-xl p-4 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-medium truncate {{ $promotion->is_active ? '' : 'text-mos-gray line-through' }}">
                            {{ $promotion->title }}
                        </p>
                        @if($promotion->valid_until)
                            <p class="text-mos-gray text-xs mt-0.5">до {{ $promotion->valid_until->format('d.m.Y') }}</p>
                        @endif
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('admin.promotions.edit', $promotion) }}"
                           class="px-3 py-1.5 bg-mos-dark border border-mos-border rounded-lg text-xs hover:border-mos-orange transition-colors">
                            Изменить
                        </a>
                        <form method="POST" action="{{ route('admin.promotions.destroy', $promotion) }}" onsubmit="return confirm('Удалить акцию?')">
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
