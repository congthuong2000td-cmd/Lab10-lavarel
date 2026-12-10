<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Shop Laravel')</title>
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
</head>
<body>
    @include('elements.top')
    <main class="container">
        @yield('content')
    </main>
    @include('elements.footer')
</body>
</html>
