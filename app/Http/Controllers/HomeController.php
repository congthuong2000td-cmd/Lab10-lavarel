<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use App\Models\Brand;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = CategoryProduct::where('category_status', 1)->orderByDesc('category_id')->get();
        $brands = Brand::where('brand_status', 1)->orderByDesc('brand_id')->get();

        return view('pages.home', compact('categories', 'brands'));
    }

    public function category(string $slug)
    {
        $categories = CategoryProduct::where('category_status', 1)->orderByDesc('category_id')->get();
        $brands = Brand::where('brand_status', 1)->orderByDesc('brand_id')->get();
        $selected = CategoryProduct::where('slug_category_product', $slug)
            ->where('category_status', 1)->firstOrFail();

        return view('pages.listing', [
            'categories' => $categories,
            'brands' => $brands,
            'heading' => 'Danh mục: ' . $selected->category_name,
            'description' => $selected->category_desc,
        ]);
    }

    public function brand(string $slug)
    {
        $categories = CategoryProduct::where('category_status', 1)->orderByDesc('category_id')->get();
        $brands = Brand::where('brand_status', 1)->orderByDesc('brand_id')->get();
        $selected = Brand::where('brand_slug', $slug)->where('brand_status', 1)->firstOrFail();

        return view('pages.listing', [
            'categories' => $categories,
            'brands' => $brands,
            'heading' => 'Thương hiệu: ' . $selected->brand_name,
            'description' => $selected->brand_desc,
        ]);
    }
}
