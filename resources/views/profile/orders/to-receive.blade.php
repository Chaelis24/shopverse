@extends('layouts.shop')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-10 px-4">

        <div class="max-w-6xl mx-auto">

            <!-- Page Title -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    My Orders
                </h2>
                <p class="text-sm text-gray-500">
                    Track and manage your purchases
                </p>
            </div>

            @include('profile.partials.orders-navbar')

            <!-- Orders List -->
            <div class="space-y-5">
                @forelse ($orders as $order)
                    <div class="bg-white shadow-md rounded-2xl p-6 hover:shadow-lg transition">

                        <div class="flex justify-between items-center border-b pb-3 mb-4">
                            <div>
                                <p class="text-sm text-gray-500">Order #{{ $order->id }}</p>
                                <p class="text-xs text-gray-400">Placed on {{ $order->created_at->format('M d, Y') }}</p>
                            </div>

                            <span class="text-sm font-semibold text-indigo-600">
                                {{ $order->status }}
                            </span>
                        </div>

                        @foreach ($order->products as $product)
                            <div class="flex items-center gap-4 mb-4">
                                <img src="{{ asset('storage/' . $product->image) ?? 'https://via.placeholder.com/80' }}"
                                    class="w-20 h-20 rounded-xl object-cover">

                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800">
                                        {{ $product->name ?? 'Unknown Product' }}
                                    </h3>
                                    <p class="text-sm text-gray-500">
                                        Qty: {{ $product->pivot->quantity }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-800">
                                        ₱{{ number_format($product->pivot->price_at_purchase * $product->pivot->quantity, 2) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        <div class="flex justify-between items-center mt-6 pt-4 border-t">
                            <p class="text-sm text-gray-500">
                                Total: <span
                                    class="font-semibold text-gray-800">₱{{ number_format($order->total_price, 2) }}</span>
                            </p>

                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-100 text-indigo-600">
                                Out for Delivery (Shipped)
                            </span>

                            <div class="flex gap-3">
                                <form action="" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Completed">
                                    <button type="submit" onclick="return confirm('Nakuha mo na ba ang iyong order?')"
                                        class="px-4 py-2 text-sm rounded-xl bg-green-600 text-white hover:bg-green-700 shadow-md">
                                        Order Received
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl shadow-md p-20 text-center">
                        <div class="mb-4">
                            <i class="fas fa-box-open text-5xl text-gray-200"></i>
                        </div>
                        <p class="text-gray-500 font-medium text-lg">No orders found.</p>
                        <p class="text-gray-400 text-sm">Looks like you haven't made any purchases yet.</p>
                        <a href="{{ route('landing') }}"
                            class="mt-6 inline-block px-6 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">
                            Start Shopping
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
