<?php

namespace App\Http\Controllers;

use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->with(['activeDishes' => fn ($q) => $q->orderBy('sort_order')])
            ->get()
            ->filter(fn (Category $category) => $category->activeDishes->isNotEmpty());

        return view('menu.index', compact('categories'));
    }
}
