@extends('admin.layout')
@section('title', $brand->exists ? 'Sửa thương hiệu' : 'Thêm thương hiệu')
@section('admin_content')
<div class="page-heading"><p class="eyebrow">THƯƠNG HIỆU SẢN PHẨM</p><h1>{{ $brand->exists ? 'Cập nhật thương hiệu' : 'Thêm thương hiệu sản phẩm' }}</h1></div>
<div class="form-card">
<form method="POST" action="{{ $brand->exists ? route('brand.update', $brand->brand_id) : route('brand.store') }}">
    @csrf
    @if($brand->exists) @method('PUT') @endif
    <label>Tên thương hiệu</label>
    <input name="brand_name" value="{{ old('brand_name', $brand->brand_name) }}" required>
    <label>Slug</label>
    <input name="brand_slug" value="{{ old('brand_slug', $brand->brand_slug) }}" placeholder="Tự tạo nếu để trống">
    <label>Mô tả thương hiệu</label>
    <textarea name="brand_desc" rows="5">{{ old('brand_desc', $brand->brand_desc) }}</textarea>
    <label>Hiển thị</label>
    <select name="brand_status">
        <option value="1" @selected((string)old('brand_status', $brand->exists ? $brand->brand_status : 1) === '1')>Hiển thị</option>
        <option value="0" @selected((string)old('brand_status', $brand->exists ? $brand->brand_status : 1) === '0')>Ẩn</option>
    </select>
    <div class="form-actions"><button class="btn" type="submit">Lưu thương hiệu</button><a class="btn btn-light" href="{{ route('brand.index') }}">Quay lại</a></div>
</form>
</div>
@endsection
