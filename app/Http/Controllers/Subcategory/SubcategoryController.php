<?php

namespace App\Http\Controllers\Subcategory;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Inertia\Inertia;

class SubcategoryController extends Controller
{
    public function index(Category $category)
    {

        // Формируем breadcrumbs, который описывали в AppServiceProvider
        request()->attributes->set('breadcrumbs', [
        ['label' => 'Главная', 'route' => 'welcome'],
        ['label' => 'Категории', 'route' => 'category'],
        ['label' => $category->title],
        ]);


        $subcategories = $category->subcategories;

        return Inertia::render('Subcategory/Subcategory', [
            'category' => $category,
            'subcategories' => $subcategories
        ]);
    }
}
