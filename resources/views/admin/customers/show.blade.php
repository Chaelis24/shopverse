@extends('layouts.layout')

@section('content')
    <div class="p-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">Customer Details</h1>
                <p class="text-gray-500">View customer information and order history</p>
            </div>

            <a href="{{ route('admin.customers.index') }}" class="bg-gray-200 px-4 py-2 rounded-lg hover:bg-gray-300">
                Back
            </a>
        </div>

        <!-- Customer Info Card -->
        <div class="bg-white rounded-xl shadow p-6 mb-8">

            <div class="flex items-center gap-6">

                <!-- Avatar -->
                <div
                    class="w-20 h-20 bg-indigo-100 text-indigo-600
                        flex items-center justify-center
                        rounded-full text-2xl font-bold">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>

                <!-- Basic Info -->
                <div>
                    <h2 class="text-xl font-semibold">
                        {{ $customer->name }}
                    </h2>
                    <p class="text-gray-500">{{ $customer->email }}</p>

                    <span
                        class="inline-block mt-2 px-3 py-1 text-xs rounded-full
                    {{ $customer->role == 'admin' ? 'bg-red-100 text-red-600' : 'bg-green-100 text-green-600' }}">
                        {{ ucfirst($customer->role) }}
                    </span>
                </div>

            </div>

            <!-- Contact & Address -->
            <div class="grid md:grid-cols-2 gap-6 mt-6">

                <div>
                    <h3 class="font-semibold mb-2">Contact Information</h3>
                    <p><strong>Phone:</strong> {{ $customer->phone ?? '-' }}</p>
                    <p><strong>Joined:</strong> {{ $customer->created_at->format('F d, Y') }}</p>
                </div>

                <div>
                    <h3 class="font-semibold mb-2">Address</h3>
                    <p>{{ $customer->address ?? 'No address provided' }}</p>
                    <p>Postal Code: {{ $customer->postal_code ?? '-' }}</p>
                </div>

            </div>

        </div>

        <!-- Stats -->
        <div class="grid md:grid-cols-3 gap-6 mb-8">

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Total Orders</p>
                <h2 class="text-2xl font-bold">{{ $customer->orders->count() }}</h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Total Spent</p>
                <h2 class="text-2xl font-bold">
                    ₱{{ number_format($customer->orders->sum('total_price'), 2) }}
                </h2>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <p class="text-gray-500 text-sm">Last Order</p>
                <h2 class="text-lg font-semibold">
                    {{ optional($customer->orders->last())->created_at?->format('M d, Y') ?? 'No orders yet' }}
                </h2>
            </div>

        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-xl shadow p-6">

            <h3 class="font-semibold mb-4">Order History</h3>

            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="p-3">Order ID</th>
                        <th class="p-3">Date</th>
                        <th class="p-3">Total</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customer->orders as $order)
                        <tr class="border-t">
                            <td class="p-3">#{{ $order->id }}</td>
                            <td class="p-3">{{ $order->created_at->format('M d, Y') }}</td>
                            <td class="p-3">₱{{ number_format($order->total_price, 2) }}</td>
                            <td class="p-3">
                                <span
                                    class="px-3 py-1 text-xs rounded-full
                            @if ($order->status == 'Pending') bg-yellow-100 text-yellow-600
                            @elseif($order->status == 'Completed') bg-green-100 text-green-600
                            @else bg-red-100 text-red-600 @endif">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-3">
                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                    class="text-blue-600 hover:underline">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-4 text-center text-gray-500">
                                No orders found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>
@endsection
