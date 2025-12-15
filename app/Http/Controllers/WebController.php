<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MajorCategory;
use App\Models\Product;

class WebController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $major_categories = MajorCategory::all();

        // ⭐ 新着商品（平均評価つき）
        $recently_products = Product::withAvg('reviews', 'score')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        // ⭐ おすすめ商品（平均評価つき）
        $recommend_products = Product::withAvg('reviews', 'score')
            ->where('recommend_flag', true)
            ->take(3)
            ->get();

        return view('web.index', compact(
            'major_categories',
            'categories',
            'recently_products',
            'recommend_products'
        ));
    }
}
