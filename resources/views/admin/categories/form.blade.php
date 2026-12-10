@extends('admin.layout')
@section('title', $category->exists ? 'Sửa danh mục' : 'Thêm danh mục')
@section('admin_content')
<div class="page-heading"><p class="eyebrow">DANH MỤC SẢN PHẨM</p><h1>{{ $category->exists ? 'Cập nhật danh mục' : 'Thêm danh mục sản phẩm' }}</h1></div>
<div class="form-card">
<form method="POST" action="{{ $category->exists ? route('category.update', $category->category_id) : route('category.store') }}">
    @csrf
    @if($category->exists) @method('PUT') @endif
    <label>Tên danh mục</label>
    <input name="category_name" value="{{ old('category_name', $category->category_name) }}" required>
    <label>Từ khóa</label>
    <input name="category_product_keywords" value="{{ old('category_product_keywords', $category->category_product_keywords) }}">
    <label>Slug</label>
    <input name="slug_category_product" value="{{ old('slug_category_product', $category->slug_category_product) }}" placeholder="Tự tạo nếu để trống">
    <label>Mô tả danh mục</label>
    <textarea name="category_desc" rows="5">{{ old('category_desc', $category->category_desc) }}</textarea>
    <label>Hiển thị</label>
    <select name="category_status">
        <option value="1" @selected((string)old('category_status', $category->exists ? $category->category_status : 1) === '1')>Hiển thị</option>
        <option value="0" @selected((string)old('category_status', $category->exists ? $category->category_status : 1) === '0')>Ẩn</option>
    </select>
    <div class="form-actions"><button class="btn" type="submit">Lưu danh mục</button><a class="btn btn-light" href="{{ route('category.index') }}">Quay lại</a></div>
</form>
</div>
@endsection
