<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow">
        <div class="p-4 font-bold text-xl">
            Admin Panel
        </div>

        <nav class="mt-4">
            <a href="/admin" class="block px-4 py-2 hover:bg-gray-200">Dashboard</a>
            <a href="/admin/categories" class="block px-4 py-2 hover:bg-gray-200">Categories</a>
            <a href="/admin/products" class="block px-4 py-2 hover:bg-gray-200">Products</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</div>

</body>
</html>