@extends('layouts.app')

@section('title', 'Акции — MOS Lounge & Bar')

@section('content')
    <div class="page-intro">
        <h2 class="page-intro-title">Акции</h2>
        <p class="page-intro-sub">Специальные предложения для гостей</p>
    </div>

    @if($promotions->isEmpty())
        <div class="empty">
            <p class="empty-title">Активных акций нет</p>
            <p class="empty-sub">Загляните позже</p>
        </div>
    @else
        <div class="promo-list">
            @foreach($promotions as $promotion)
                <div class="promo-ticket" data-promo>
                    <button type="button" class="promo-ticket-trigger" aria-expanded="false">
                        <div>
                            <p class="promo-ticket-label">Спецпредложение</p>
                            <p class="promo-ticket-title">{{ $promotion->title }}</p>
                        </div>
                        <svg class="dish-toggle-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="promo-ticket-body">
                        <div class="promo-ticket-content">
                            <div class="promo-ticket-desc">
                                {{ $promotion->description }}
                                @if($promotion->valid_until)
                                    <span class="promo-ticket-date">до {{ $promotion->valid_until->format('d.m.Y') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
