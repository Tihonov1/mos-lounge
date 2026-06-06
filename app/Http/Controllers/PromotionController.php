<?php

namespace App\Http\Controllers;

use App\Models\Promotion;

class PromotionController extends Controller
{
    public function index()
    {
        $promotions = Promotion::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('promotions.index', compact('promotions'));
    }
}
