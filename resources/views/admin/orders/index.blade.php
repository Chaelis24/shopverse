@extends('layouts.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Order Management</h1>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <table class="w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4 text-left">Order ID</th>
                    <th class="p-4 text-left">Customer</th>
                    <th class="p-4 text-center">Total</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($orders as $order)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4">#{{ $order->id }}</td>
                        <td class="p-4">{{ $order->user->name ?? 'Guest' }}</td>
                        <td class="p-4 text-center font-semibold text-indigo-600">
                            ₱{{ number_format($order->total_price) }}
                        </td>

                        {{-- STATUS BADGE --}}
                        <td class="p-4 text-center">
                            <span
                                class="px-3 py-1 rounded-full text-sm font-medium
                                    @if ($order->status == 'Pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status == 'Processing') bg-blue-100 text-blue-700
                                    @elseif($order->status == 'Shipped') bg-indigo-100 text-indigo-700
                                    @elseif($order->status == 'Completed') bg-green-100 text-green-700
                                    @elseif($order->status == 'Cancelled') bg-red-100 text-red-700
                                    @elseif($order->status == 'Returned') bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>

                        <td class="p-4">
                            <div class="text-center">
                                <button data-bs-toggle="modal" data-bs-target="#editModal{{ $order->id }}"
                                    class="text-blue-600 hover:underline">
                                    View
                                </button>
                            </div>

                            <!-- ORDER MODAL -->
                            <div class="modal" id="editModal{{ $order->id }}">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <!-- Modal Header -->
                                        <div class="modal-header">
                                            <h2 class="text-xl font-bold mb-4">Order Details</h2>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <!-- Modal body -->
                                        <div class="modal-body">
                                            <!-- Order Card -->
                                            <div class="bg-white rounded-xl shadow p-6">
                                                <!-- Top Info -->
                                                <div class="flex justify-between items-start mb-6">

                                                    <div>
                                                        <h2 class="text-lg font-semibold">Order #{{ $order->id }}
                                                        </h2>
                                                        <p class="text-gray-500 text-sm">
                                                            Placed on
                                                            {{ $order->created_at ? $order->created_at->format('F d, Y') : 'Date not available' }}
                                                        </p>
                                                    </div>

                                                    <!-- Status Badge -->
                                                    <span
                                                        class="px-4 py-2 rounded-full text-sm font-medium
                                                    @if ($order->status == 'Pending') bg-yellow-100 text-yellow-700
                                                    @elseif($order->status == 'Completed') bg-green-100 text-green-700
                                                    @else bg-red-100 text-red-700 @endif">
                                                        {{ $order->status }}
                                                    </span>

                                                </div>

                                                <!-- Customer Info -->
                                                <div class="grid grid-cols-2 gap-6 mb-8">

                                                    <div>
                                                        <h3 class="font-semibold mb-2">Customer Information</h3>
                                                        <p><strong>Name:</strong> {{ $order->user->name ?? 'Guest' }}
                                                        </p>
                                                        <p><strong>Email:</strong> {{ $order->user->email ?? '-' }}
                                                        </p>
                                                        <p><strong>Phone:</strong> {{ $order->user->phone ?? '-' }}
                                                        </p>
                                                    </div>

                                                    <div>
                                                        <h3 class="font-semibold mb-2">Shipping Address</h3>
                                                        <p><strong>Address:</strong> {{ $order->user->address ?? '-' }}</p>
                                                        <p><strong>Postal Code:</strong>
                                                            {{ $order->user->postal_code ?? '-' }}</p>
                                                    </div>

                                                </div>

                                                <!-- Order Items -->
                                                <div class="mb-6">
                                                    <h3 class="font-semibold mb-4">Order Items</h3>

                                                    <table class="w-full border rounded-lg overflow-hidden">
                                                        <thead class="bg-gray-100 text-left text-sm">
                                                            <tr>
                                                                <th class="p-3">Product</th>
                                                                <th class="p-3">Price</th>
                                                                <th class="p-3">Quantity</th>
                                                                <th class="p-3">Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($order->products as $product)
                                                                <tr class="border-t text-sm">
                                                                    <td class="p-3">{{ $product->name }}</td>
                                                                    <td class="p-3">
                                                                        ₱{{ number_format($product->price, 2) }}</td>
                                                                    <td class="p-3">{{ $product->pivot->quantity }}</td>
                                                                    <td class="p-3">
                                                                        ₱{{ number_format($product->price * $product->pivot->quantity, 2) }}
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>

                                                <!-- Total -->
                                                <div class="text-right mb-6">
                                                    <h3 class="text-lg font-bold">
                                                        Total: ₱{{ number_format($order->total_price, 2) }}
                                                    </h3>
                                                </div>

                                                <!-- Action Buttons -->
                                                <div class="flex gap-4 justify-end">

                                                    {{-- Main Process Flow --}}
                                                    <form action="{{ route('admin.orders.update', $order->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        @if ($order->status == 'Pending')
                                                            <input type="hidden" name="status" value="Processing">
                                                            <button type="submit"
                                                                class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                                                                Prepare to Ship
                                                            </button>
                                                        @elseif($order->status == 'Processing')
                                                            <input type="hidden" name="status" value="Shipped">
                                                            <button type="submit"
                                                                class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700">
                                                                Mark as Shipped
                                                            </button>
                                                        @elseif($order->status == 'Shipped')
                                                            <input type="hidden" name="status" value="Completed">
                                                            <button type="submit"
                                                                class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">
                                                                Mark as Completed
                                                            </button>
                                                        @elseif($order->status == 'Completed')
                                                            <input type="hidden" name="status" value="Returned">
                                                            <button
                                                                onclick="return confirm('Mark this order as Returned/Refunded?')"
                                                                class="bg-gray-600 text-white px-5 py-2 rounded-lg hover:bg-gray-700">
                                                                Mark as Returned
                                                            </button>
                                                        @endif
                                                    </form>

                                                    @if (!in_array($order->status, ['Completed', 'Cancelled', 'Returned']))
                                                        <form action="{{ route('admin.orders.update', $order->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <input type="hidden" name="status" value="Cancelled">
                                                            <button onclick="return confirm('Cancel this order?')"
                                                                class="bg-red-600 text-white px-5 py-2 rounded-lg hover:bg-red-700">
                                                                Cancel Order
                                                            </button>
                                                        </form>
                                                    @endif

                                                    @if ($order->status == 'Cancelled')
                                                        <span class="text-red-500 italic">This order has been
                                                            cancelled.</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
