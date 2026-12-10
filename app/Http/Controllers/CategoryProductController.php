<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryProductController extends Controller
{
    public function index()
    {
        $categories = CategoryProduct::orderByDesc('category_id')->paginate(12);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new CategoryProduct()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug_category_product'] = $this->uniqueSlug($data['slug_category_product'] ?: $data['category_name']);
        CategoryProduct::create($data);

        return redirect()->route('category.index')->with('success', 'Thêm danh mục sản phẩm thành công.');
    }

    public function edit(int $id)
    {
        $category = CategoryProduct::findOrFail($id);
        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, int $id)
    {
        $category = CategoryProduct::findOrFail($id);
        $data = $this->validated($request);
        $data['slug_category_product'] = $this->uniqueSlug(
            $data['slug_category_product'] ?: $data['category_name'], $id
        );
        $category->update($data);

        return redirect()->route('category.index')->with('success', 'Cập nhật danh mục thành công.');
    }

    public function destroy(int $id)
    {
        CategoryProduct::findOrFail($id)->delete();
        return redirect()->route('category.index')->with('success', 'Xóa danh mục thành công.');
    }

    public function toggle(int $id)
    {
        $category = CategoryProduct::findOrFail($id);
        $category->category_status = $category->category_status ? 0 : 1;
        $category->save();

        return redirect()->route('category.index')->with('success', 'Đã cập nhật trạng thái danh mục.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_name' => ['required', 'string', 'max:255'],
            'category_product_keywords' => ['nullable', 'string', 'max:255'],
            'slug_category_product' => ['nullable', 'string', 'max:255'],
            'category_desc' => ['nullable', 'string'],
            'category_status' => ['required', 'in:0,1'],
        ]);
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'danh-muc';
        $slug = $base;
        $counter = 1;

        while (CategoryProduct::where('slug_category_product', $slug)
            ->when($ignoreId, fn ($query) => $query->where('category_id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
