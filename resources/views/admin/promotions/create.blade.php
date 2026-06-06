@extends('layouts.admin')

@section('title', 'Новая акция')

@section('content')
    <h2 class="text-xl font-semibold mb-6">Добавить акцию</h2>

    <form method="POST" action="{{ route('admin.promotions.store') }}" class="bg-mos-card border border-mos-border rounded-xl p-6 max-w-lg">
        @csrf
        @include('admin.promotions._form', ['promotion' => null])
        <div class="mt-6 flex gap-3">
            <button type="submit" class="px-5 py-2 bg-mos-orange text-white rounded-lg text-sm font-medium hover:bg-mos-orange-light transition-colors">
                Сохранить
            </button>
            <a href="{{ route('admin.promotions.index') }}" class="px-5 py-2 text-mos-gray text-sm hover:text-mos-text transition-colors">Отмена</a>
        </div>
    </form>
@endsection
