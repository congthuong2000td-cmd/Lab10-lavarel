@extends('layouts.app')
@section('title', $heading . ' | Shop Laravel')
@section('content')
<div class="content-grid listing">
    @include('elements.sidebar')
    <section class="panel listing-panel">
        <p class="eyebrow">SHOP LARAVEL</p>
        <h1>{{ $heading }}</h1>
        <p>{{ $description ?: 'Thông tin đang được cập nhật.' }}</p>
        <p class="muted">Trang này hiển thị thông tin danh mục/thương hiệu theo nội dung bài thực hành. Chức năng quản lý sản phẩm chưa nằm trong các tài liệu được gửi.</p>
        <a href="{{ route('home') }}" class="btn">Quay về trang chủ</a>
    </section>
</div>
@endsection
