<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        <aside class="w-64 bg-indigo-700 text-white p-6 space-y-6">
            <h2 class="text-2xl font-bold">Admin Panel</h2>

            <nav class="space-y-3">
                <a href="{{ route('admin.dashboard') }}" class="block hover:bg-indigo-600 p-2 rounded">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="block hover:bg-indigo-600 p-2 rounded">Products</a>
                <a href="{{ route('admin.categories.index') }}"
                    class="block hover:bg-indigo-600 p-2 rounded">Categories</a>
                <a href="{{ route('admin.orders.index') }}" class="block hover:bg-indigo-600 p-2 rounded">Orders</a>
                <a href="{{ route('admin.customers.index') }}"
                    class="block hover:bg-indigo-600 p-2 rounded">Customers</a>
                <a href="{{ route('admin.settings.index') }}" class="block hover:bg-indigo-600 p-2 rounded">Settings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="block hover:bg-indigo-600 p-2 rounded">
                        Log Out
                    </button>
                </form>
            </nav>
        </aside>

        {{-- Main --}}
        <main class="flex-1 p-10">
            @yield('content')
        </main>

    </div>

</body>

</html>
