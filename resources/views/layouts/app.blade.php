<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة الإدارة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    {{-- Sidebar --}}
    <div class="bg-dark text-white p-3" style="width:220px; min-height:100vh;">
        <h4>لوحة الإدارة</h4>
        <ul class="nav flex-column">
            <li class="nav-item"><a href="{{ route('admin.products.index') }}" class="nav-link text-white">📦 المنتجات</a></li>
            <li class="nav-item"><a href="{{ route('admin.orders.index') }}" class="nav-link text-white">🛒 الطلبات</a></li>
        </ul>
    </div>

    {{-- محتوى الصفحات --}}
    <div class="flex-grow-1 p-4">
        @yield('content')
    </div>
</div>
</body>
</html>
