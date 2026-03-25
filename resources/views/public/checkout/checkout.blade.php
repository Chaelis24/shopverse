@extends('layouts.shop')

@section('content')
    <div class="min-h-screen bg-gray-50 py-12 px-4">
        <div class="max-w-7xl mx-auto">

            <h1 class="text-3xl font-bold mb-10">Checkout</h1>

            <div class="grid lg:grid-cols-2 gap-12">

                <!-- LEFT: Shipping Info -->
                <div class="bg-white p-8 rounded-2xl shadow-sm">

                    <h2 class="text-xl font-semibold mb-6">Shipping Information</h2>

                    <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium mb-2">Full Name</label>
                            <input type="text" name="name" value="{{ auth()->user()->name }}"
                                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-black" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Email</label>
                            <input type="email" name="email" value="{{ auth()->user()->email }}"
                                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-black" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Phone Number</label>
                            <input type="text" name="phone" value="{{ auth()->user()->phone }}"
                                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-black" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Address</label>
                            <textarea name="address" rows="3" class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-black"
                                required>{{ auth()->user()->address }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Postal Code</label>
                            <input type="text" name="postal_code" value="{{ auth()->user()->postal_code }}"
                                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-black" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Payment Method</label>
                            <select name="payment_method"
                                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-black" required>
                                <option value="cod">Cash on Delivery</option>
                                <option value="gcash">GCash</option>
                                <option value="card">Credit/Debit Card</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="w-full bg-black text-white py-4 rounded-xl text-lg font-medium hover:opacity-90 transition">
                            Place Order
                        </button>

                    </form>

                </div>

                <!-- RIGHT: Order Summary -->
                <div class="bg-white p-8 rounded-2xl shadow-sm h-fit">

                    <h2 class="text-xl font-semibold mb-6">Order Summary</h2>

                    @php
                        $subtotal = auth()
                            ->user()
                            ->cartItems->sum(function ($item) {
                                return $item->product->price * $item->quantity;
                            });

                        $shipping = 50; // flat shipping fee
                        $total = $subtotal + $shipping;
                    @endphp

                    <!-- Products List -->
                    <div class="space-y-4 mb-6 max-h-64 overflow-y-auto">

                        @foreach (auth()->user()->cartItems as $item)
                            <div class="flex items-center gap-4">

                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                    class="w-16 h-16 object-cover rounded-lg">

                                <div class="flex-1">
                                    <p class="font-medium text-sm">
                                        {{ $item->product->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        Qty: {{ $item->quantity }}
                                    </p>
                                </div>

                                <div class="text-sm font-medium">
                                    ₱{{ number_format($item->product->price * $item->quantity, 2) }}
                                </div>

                            </div>
                        @endforeach

                    </div>

                    <!-- Totals -->
                    <div class="space-y-3 border-t pt-4">

                        <div class="flex justify-between text-sm">
                            <span>Subtotal</span>
                            <span>₱{{ number_format($subtotal, 2) }}</span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span>Shipping</span>
                            <span>₱{{ number_format($shipping, 2) }}</span>
                        </div>

                        <div class="flex justify-between font-semibold text-lg border-t pt-3">
                            <span>Total</span>
                            <span>₱{{ number_format($total, 2) }}</span>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection
