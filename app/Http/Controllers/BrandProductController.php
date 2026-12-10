<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BrandProductController extends Controller
{
    public function index()
    {
        $brands = Brand::orderByDesc('brand_id')->paginate(12);
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.form', ['brand' => new Brand()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['brand_slug'] = $this->uniqueSlug($data['brand_slug'] ?: $data['brand_name']);
        Brand::create($data);

        return redirect()->route('brand.index')->with('success', 'Thêm thương hiệu sản phẩm thành công.');
    }

    public function edit(int $id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brands.form', compact('brand'));
    }

    public function update(Request $request, int $id)
    {
        $brand = Brand::findOrFail($id);
        $data = $this->validated($request);
        $data['brand_slug'] = $this->uniqueSlug($data['brand_slug'] ?: $data['brand_name'], $id);
        $brand->update($data);

        return redirect()->route('brand.index')->with('success', 'Cập nhật thương hiệu thành công.');
    }

    public function destroy(int $id)
    {
        Brand::findOrFail($id)->delete();
        return redirect()->route('brand.index')->with('success', 'Xóa thương hiệu thành công.');
    }

    public function toggle(int $id)
    {
        $brand = Brand::findOrFail($id);
        $brand->brand_status = $brand->brand_status ? 0 : 1;
        $brand->save();

        return redirect()->route('brand.index')->with('success', 'Đã cập nhật trạng thái thương hiệu.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'brand_slug' => ['nullable', 'string', 'max:255'],
            'brand_desc' => ['nullable', 'string'],
            'brand_status' => ['required', 'in:0,1'],
        ]);
    }

    private function uniqueSlug(string $value, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'thuong-hieu';
        $slug = $base;
        $counter = 1;

        while (Brand::where('brand_slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('brand_id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
