<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Dish;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menu = require __DIR__ . '/data/menu.php';

        foreach ($menu as $index => $categoryData) {
            $category = Category::create([
                'name' => $categoryData['name'],
                'slug' => $categoryData['slug'],
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);

            foreach ($categoryData['items'] as $itemIndex => $item) {
                Dish::create([
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'] ?? null,
                    'price' => $item['price'],
                    'portion' => $item['portion'] ?? null,
                    'sort_order' => $itemIndex + 1,
                    'is_active' => true,
                ]);
            }
        }

        Promotion::create([
            'title' => 'День рождения −20%',
            'description' => 'Скидка 20% в день рождения, а также за 1 день до и 6 дней после. Необходимо предъявить паспорт.',
            'valid_until' => null,
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }
}
