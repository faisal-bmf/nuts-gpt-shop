<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <div class="flex">

        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow min-h-screen p-4">
            <h2 class="text-xl font-bold mb-4">Admin Panel</h2>

            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" 
                   class="block p-2 rounded hover:bg-gray-200">
                   Dashboard
                </a>

                <!-- More links coming soon -->
                <a href="{{ route('admin.categories.index')}}" class="block p-2 rounded hover:bg-gray-200">Categories</a>
                <a href="{{ route('admin.products.index')}}" class="block p-2 rounded hover:bg-gray-200">Products</a>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>
        
    </div>

</body>
</html>