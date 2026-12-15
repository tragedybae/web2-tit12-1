<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/products.css') }}">
</head>
<body>
    <div class="page-shell">
        <nav class="page-nav">
            <a href="{{ route('products.index') }}">หน้าแรก</a>
            <a href="{{ route('products.create') }}">เพิ่มสินค้า</a>
        </nav>

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
