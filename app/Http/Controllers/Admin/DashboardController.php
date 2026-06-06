<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use App\Models\Promotion;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'dishesCount' => Dish::count(),
            'categoriesCount' => Category::count(),
            'promotionsCount' => Promotion::count(),
        ]);
    }
}
