@extends('layouts.layout')

@section('content')
    <div class="min-h-screen bg-gray-100 p-8">

        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold">Admin Dashboard</h1>
            <p class="text-gray-500">Welcome back, Admin 👋</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid md:grid-cols-4 gap-6 mb-10">

            <!-- Total Products -->
            <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Total Products</p>
                        <h2 class="text-2xl font-bold mt-2">
                            {{ $totalProducts }}
                        </h2>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-xl text-blue-600 text-xl">
                        📦
                    </div>
                </div>
            </div>

            <!-- Total Categories -->
            <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Categories</p>
                        <h2 class="text-2xl font-bold mt-2">
                            {{ $totalCategories }}
                        </h2>
                    </div>
                    <div class="bg-green-100 p-3 rounded-xl text-green-600 text-xl">
                        🗂
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Orders</p>
                        <h2 class="text-2xl font-bold mt-2">
                            {{ $totalOrders }}
                        </h2>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-xl text-purple-600 text-xl">
                        🛒
                    </div>
                </div>
            </div>

            <!-- Total Customers -->
            <div class="bg-white p-6 rounded-2xl shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-500 text-sm">Customers</p>
                        <h2 class="text-2xl font-bold mt-2">
                            {{ $totalCustomers }}
                        </h2>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-xl text-yellow-600 text-xl">
                        👥
                    </div>
                </div>
            </div>

        </div>

        <!-- Recent Orders Table -->
        <div class="bg-white rounded-2xl shadow-sm p-6">

            <h2 class="text-xl font-semibold mb-6">Recent Orders</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="border-b text-gray-500 text-sm">
                            <th class="py-3">Order ID</th>
                            <th class="py-3">Customer</th>
                            <th class="py-3">Total</th>
                            <th class="py-3">Status</th>
                            <th class="py-3">Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="py-4 font-medium">
                                    #{{ $order->id }}
                                </td>
                                <td class="py-4">
                                    {{ $order->user->name }}
                                </td>
                                <td class="py-4">
                                    ₱{{ number_format($order->total_price, 2) }}
                                </td>
                                <td class="py-4">
                                    <span
                                        class="px-3 py-1 text-xs rounded-full
                                    @if ($order->status == 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status == 'completed') bg-green-100 text-green-700
                                    @else bg-gray-200 text-gray-700 @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="py-4 text-gray-500 text-sm">
                                    {{ $order->created_at->format('M d, Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-400">
                                    No recent orders found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>

    </div>
@endsection
