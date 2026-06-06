@extends('layouts.admin')

@section('title', 'Редактировать категорию')

@section('content')
    <h2 class="text-xl font-semibold mb-6">Редактировать: {{ $category->name }}</h2>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="bg-mos-card border border-mos-border rounded-xl p-6 max-w-lg">
        @csrf
        @method('PUT')
        @include('admin.categories._form')
        <div class="mt-6 flex gap-3">
            <button type="submit" class="px-5 py-2 bg-mos-orange text-white rounded-lg text-sm font-medium hover:bg-mos-orange-light transition-colors">
                Сохранить
            </button>
            <a href="{{ route('admin.categories.index') }}" class="px-5 py-2 text-mos-gray text-sm hover:text-mos-text transition-colors">Отмена</a>
        </div>
    </form>
@endsection
