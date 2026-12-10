@extends('admin.layout')
@section('title', 'Dashboard')
@section('admin_content')
<div class="page-heading"><p class="eyebrow">ADMINISTRATION</p><h1>Chào mừng bạn đến với trang quản trị</h1></div>
<div class="stats-grid">
    <div class="stat-card"><span>01</span><strong>Quản lý danh mục</strong><p>Thêm, sửa, xóa và ẩn/hiện danh mục.</p><a href="{{ route('category.index') }}">Mở quản lý →</a></div>
    <div class="stat-card"><span>02</span><strong>Quản lý thương hiệu</strong><p>Thêm, sửa, xóa và ẩn/hiện thương hiệu.</p><a href="{{ route('brand.index') }}">Mở quản lý →</a></div>
</div>
@endsection
