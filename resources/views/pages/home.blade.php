@extends('layouts.app')
@section('title', 'Trang chủ | Shop Laravel')
@section('content')
<div class="hero">
    <div>
        <p class="eyebrow">WELCOME TO OUR SHOP</p>
        <h1>Khám phá danh mục và thương hiệu</h1>
        <p>Website thực hành Laravel – quản lý danh mục và thương hiệu sản phẩm.</p>
        <a class="btn" href="#catalog">Khám phá ngay</a>
    </div>
</div>
<div class="content-grid" id="catalog">
    @include('elements.sidebar')
    <section>
        <h2 class="section-title">Danh mục sản phẩm</h2>
        <div class="tile-grid">
            @forelse($categories as $category)
                <a class="tile" href="{{ route('category.show', $category->slug_category_product) }}">
                    <span class="tile-icon">▦</span>
                    <strong>{{ $category->category_name }}</strong>
                    <small>{{ $category->category_desc ?: 'Khám phá danh mục' }}</small>
                </a>
            @empty
                <p class="empty">Chưa có danh mục. Đăng nhập quản trị để thêm danh mục mới.</p>
            @endforelse
        </div>
        <h2 class="section-title space-top">Thương hiệu sản phẩm</h2>
        <div class="brand-grid">
            @forelse($brands as $brand)
                <a class="brand-chip" href="{{ route('brand.show', $brand->brand_slug) }}">{{ $brand->brand_name }}</a>
            @empty
                <p class="empty">Chưa có thương hiệu.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
