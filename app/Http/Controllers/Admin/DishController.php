<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function index()
    {
        $dishes = Dish::with('category')
            ->orderBy('category_id')
            ->orderBy('sort_order')
            ->get();

        return view('admin.dishes.index', compact('dishes'));
    }

    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.dishes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Dish::create($data);

        return redirect()->route('admin.dishes.index')
            ->with('success', 'Блюдо добавлено.');
    }

    public function edit(Dish $dish)
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.dishes.edit', compact('dish', 'categories'));
    }

    public function update(Request $request, Dish $dish)
    {
        $dish->update($this->validated($request));

        return redirect()->route('admin.dishes.index')
            ->with('success', 'Блюдо обновлено.');
    }

    public function destroy(Dish $dish)
    {
        $dish->delete();

        return redirect()->route('admin.dishes.index')
            ->with('success', 'Блюдо удалено.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'portion' => ['nullable', 'string', 'max:32'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
