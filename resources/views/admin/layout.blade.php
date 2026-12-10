<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quản trị Shop Laravel')</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body class="admin-body">
<header class="admin-top">
    <a class="logo" href="{{ route('admin.dashboard') }}">SHOP<span>ADMIN</span></a>
    <div class="admin-user">
        Xin chào, {{ session('admin_name') }}
        <form method="POST" action="{{ route('admin.logout') }}">@csrf
            <button class="btn btn-light" type="submit">Đăng xuất</button>
        </form>
    </div>
</header>
<div class="admin-shell">
    <aside class="admin-nav">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <div class="nav-heading">Danh mục sản phẩm</div>
        <a href="{{ route('category.create') }}">Thêm danh mục</a>
        <a href="{{ route('category.index') }}">Liệt kê danh mục</a>
        <div class="nav-heading">Thương hiệu sản phẩm</div>
        <a href="{{ route('brand.create') }}">Thêm thương hiệu</a>
        <a href="{{ route('brand.index') }}">Liệt kê thương hiệu</a>
        <a href="{{ route('home') }}">Xem trang chủ</a>
    </aside>
    <main class="admin-main">
        @if(session('success')) <div class="alert success">{{ session('success') }}</div> @endif
        @if(session('error')) <div class="alert error">{{ session('error') }}</div> @endif
        @if($errors->any())
            <div class="alert error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @yield('admin_content')
    </main>
</div>
</body>
</html>
