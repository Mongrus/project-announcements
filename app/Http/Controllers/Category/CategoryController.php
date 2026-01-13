<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        // Формируем breadcrumbs, который описывали в AppServiceProvider
        request()->attributes->set('breadcrumbs', [
        ['label' => 'Главная', 'route' => 'welcome'],
        ['label' => 'Категории'],
        ]);

        $categories = Category::all();

        return Inertia::render('Category/Category', [
            'categories' => $categories
        ]);
    }
}
