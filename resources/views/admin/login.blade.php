<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập quản trị</title><link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body class="login-body">
<div class="login-card">
    <a class="logo" href="{{ route('home') }}">SHOP<span>ADMIN</span></a>
    <h1>Đăng nhập quản trị</h1>
    @if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif
    @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <label>Email quản trị</label>
        <input type="email" name="admin_email" value="{{ old('admin_email') }}" required autofocus>
        <label>Mật khẩu</label>
        <input type="password" name="admin_password" required>
        <button class="btn btn-full" type="submit">Đăng nhập</button>
    </form>
    <a class="back-link" href="{{ route('home') }}">← Về trang chủ</a>
</div>
</body>
</html>
