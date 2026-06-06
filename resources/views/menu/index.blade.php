@extends('layouts.app')

@section('title', 'Меню — MOS Lounge & Bar')

@section('content')
    @if($categories->isEmpty())
        <div class="empty">
            <p class="empty-title">Меню скоро появится</p>
            <p class="empty-sub">Следите за обновлениями</p>
        </div>
    @else
        <div class="cat-scroll-wrap" id="cat-scroll-wrap">
            <nav class="cat-scroll" id="category-nav" aria-label="Категории">
                @foreach($categories as $category)
                    <a href="#section-{{ $category->slug }}"
                       data-category="{{ $category->slug }}"
                       class="cat-tile {{ $loop->first ? 'cat-tile--active' : '' }}">
                        <span class="cat-tile-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="cat-tile-name">{{ $category->name }}</span>
                    </a>
                @endforeach
            </nav>
        </div>

        @foreach($categories as $category)
            <section class="menu-section" id="section-{{ $category->slug }}" data-section="{{ $category->slug }}">
                <div class="menu-section-head">
                    <span class="menu-section-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <h2 class="menu-section-title">{{ $category->name }}</h2>
                    <span class="menu-section-count">{{ $category->activeDishes->count() }}</span>
                </div>

                <div class="dish-list">
                    @foreach($category->activeDishes as $dish)
                        <div class="dish-item" data-dish>
                            <button type="button" class="dish-trigger" aria-expanded="false">
                                <span class="dish-name">{{ $dish->name }}</span>
                                <div class="dish-price-wrap">
                                    <span class="dish-price">{{ $dish->formattedPrice() }}</span>
                                    @if($dish->portion)
                                        <span class="dish-portion">{{ $dish->portion }}</span>
                                    @endif
                                </div>
                                @if($dish->description)
                                    <svg class="dish-toggle-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                @endif
                            </button>
                            @if($dish->description)
                                <div class="dish-body">
                                    <div class="dish-body-inner">
                                        <p class="dish-desc">{{ $dish->description }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    @endif
@endsection
