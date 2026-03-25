@extends('layouts.shop')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-10 px-4">
        <div class="max-w-6xl mx-auto">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">My Orders</h2>
                <p class="text-sm text-gray-500">Track and manage all your purchases</p>
            </div>

            @include('profile.partials.orders-navbar')

            <div class="space-y-5">
                @forelse ($orders as $order)
                    <div class="bg-white shadow-md rounded-2xl p-6 hover:shadow-lg transition">

                        <div class="flex justify-between items-center border-b pb-3 mb-4">
                            <div>
                                <p class="text-sm text-gray-500">Order #{{ $order->id }}</p>
                                <p class="text-xs text-gray-400">Placed on {{ $order->created_at->format('M d, Y') }}</p>
                            </div>

                            <span
                                class="px-3 py-1 rounded-full text-xs font-bold
                                @if ($order->status == 'Pending') bg-yellow-100 text-yellow-700
                                @elseif($order->status == 'Processing') bg-blue-100 text-blue-700
                                @elseif($order->status == 'Shipped') bg-indigo-100 text-indigo-700
                                @elseif($order->status == 'Completed') bg-green-100 text-green-700
                                @elseif($order->status == 'Cancelled') bg-red-100 text-red-700
                                @elseif($order->status == 'Returned') bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>

                        @foreach ($order->products as $product)
                            <div class="flex items-center gap-4 mb-4 last:mb-0">
                                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://via.placeholder.com/80' }}"
                                    class="w-20 h-20 rounded-xl object-cover">

                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800">{{ $product->name }}</h3>
                                    <p class="text-sm text-gray-500">
                                        Qty: {{ $product->pivot->quantity }}
                                    </p>
                                </div>

                                <div class="text-right">
                                    <p class="font-bold text-gray-800">
                                        ₱{{ number_format($product->pivot->price_at_purchase ?? $product->price, 2) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        <div class="flex justify-between items-center mt-6 pt-4 border-t">
                            <p class="text-sm text-gray-500">
                                Total: <span
                                    class="font-semibold text-gray-800 text-lg">₱{{ number_format($order->total_price, 2) }}</span>
                            </p>

                            <div class="flex gap-3">
                                @if ($order->status == 'Pending')
                                    <button
                                        class="px-4 py-2 text-sm rounded-xl border border-gray-300 hover:bg-red-50 hover:text-red-600 transition">
                                        Cancel Order
                                    </button>
                                    <button
                                        class="px-4 py-2 text-sm rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">
                                        Pay Now
                                    </button>
                                @endif

                                @if ($order->status == 'Shipped')
                                    <form action="" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Completed">
                                        <button type="submit"
                                            class="px-4 py-2 text-sm rounded-xl bg-green-600 text-white hover:bg-green-700">
                                            Order Received
                                        </button>
                                    </form>
                                @endif

                                @if ($order->status == 'Completed')
                                    <button
                                        class="px-4 py-2 text-sm rounded-xl border border-orange-300 text-orange-600 hover:bg-orange-50">
                                        Request Return
                                    </button>
                                    <button
                                        class="px-4 py-2 text-sm rounded-xl bg-indigo-600 text-white hover:bg-indigo-700">
                                        Buy Again
                                    </button>
                                @endif

                                @if ($order->status == 'Cancelled')
                                    <p class="text-xs text-red-500 italic mt-2">This order was cancelled.</p>
                                    <button class="px-4 py-2 text-sm rounded-xl border border-gray-300 hover:bg-gray-100">
                                        View Details
                                    </button>
                                @endif

                                @if ($order->status == 'Returned')
                                    <p class="text-xs text-gray-500 italic mt-2">Item has been returned/refunded.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl shadow-md p-20 text-center">
                        <i class="fas fa-box-open text-5xl text-gray-200 mb-4"></i>
                        <p class="text-gray-500 font-medium text-lg">No orders found.</p>
                        <a href="{{ route('public.shop') }}"
                            class="mt-6 inline-block px-6 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition">
                            Start Shopping
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
