<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;

class DashboardController extends Controller
{
    /**
     * Exibe o dashboard do painel administrativo
     */
    public function index()
    {
        $categoriesCount = Category::count();
        $itemsCount = MenuItem::count();
        $activeCategoriesCount = Category::where('is_active', true)->count();
        $activeItemsCount = MenuItem::where('is_active', true)->count();

        return view('admin.dashboard', compact(
            'categoriesCount',
            'itemsCount',
            'activeCategoriesCount',
            'activeItemsCount'
        ));
    }
}
