@extends('layouts.shop')

@section('content')
    <div class="min-h-screen bg-gray-50 py-10 px-4">
        <div class="max-w-6xl mx-auto">

            <h1 class="text-3xl font-bold mb-8">Your Cart</h1>

            <div class="grid md:grid-cols-3 gap-8">

                <div class="md:col-span-2 space-y-6">

                    @if (auth()->user()->cartItems->count() > 0)
                        <form action="{{ route('cart.bulk-delete') }}" method="POST" id="bulkDeleteForm">
                            @csrf
                            @method('DELETE')
                            <div id="bulk-delete-inputs"></div>

                            <div class="flex justify-between items-center bg-white p-4 rounded-xl shadow-sm">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" id="selectAll" class="w-4 h-4 text-black rounded">
                                    <label for="selectAll" class="text-sm font-medium">Select All</label>
                                </div>
                                <div class="flex gap-4">
                                    <button type="submit" class="text-red-600 text-sm font-medium hover:underline">
                                        Remove Selected
                                    </button>
                                </div>
                            </div>
                        </form>

                        @foreach (auth()->user()->cartItems as $item)
                            <div class="bg-white shadow-sm rounded-xl p-5 flex items-center gap-6">

                                <input type="checkbox" value="{{ $item->id }}"
                                    class="itemCheckbox w-4 h-4 text-black rounded">

                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                    class="w-24 h-24 object-cover rounded-lg">

                                <div class="flex-1">
                                    <h2 class="text-lg font-semibold">
                                        {{ $item->product->name }}
                                    </h2>
                                    <p class="text-gray-500 text-sm">
                                        ₱{{ number_format($item->product->price, 2) }}
                                    </p>

                                    <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                        class="mt-3 flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                            class="w-16 border rounded-lg px-2 py-1 text-center">
                                        <button type="submit" class="text-blue-600 text-sm font-medium">
                                            Update
                                        </button>
                                    </form>
                                </div>

                                <div class="text-right">
                                    <p class="font-semibold">
                                        ₱{{ number_format($item->product->price * $item->quantity, 2) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="bg-white p-10 rounded-xl text-center shadow-sm">
                            <p class="text-gray-500 text-lg">Your cart is empty.</p>
                        </div>
                    @endif

                </div>

                <div class="bg-white shadow-sm rounded-xl p-6 h-fit">
                    <h2 class="text-xl font-semibold mb-4">Order Summary</h2>

                    @php
                        $total = auth()
                            ->user()
                            ->cartItems->sum(function ($item) {
                                return $item->product->price * $item->quantity;
                            });
                    @endphp

                    <div class="flex justify-between mb-3">
                        <span>Subtotal</span>
                        <span>₱{{ number_format($total, 2) }}</span>
                    </div>

                    <div class="flex justify-between font-semibold text-lg border-t pt-3">
                        <span>Total</span>
                        <span>₱{{ number_format($total, 2) }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                        class="block mt-6 bg-black text-white text-center py-3 rounded-xl hover:opacity-90 transition">
                        Proceed to Checkout
                    </a>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.getElementById('selectAll')?.addEventListener('change', function() {
            document.querySelectorAll('.itemCheckbox').forEach(cb => cb.checked = this.checked);
        });

        document.getElementById('bulkDeleteForm').addEventListener('submit', function(e) {
            const selected = document.querySelectorAll('.itemCheckbox:checked');
            const inputContainer = document.getElementById('bulk-delete-inputs');

            if (selected.length === 0) {
                e.preventDefault();
                alert('Please select at least one item to remove');
                return;
            }

            inputContainer.innerHTML = '';
            selected.forEach(cb => {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'selected_items[]';
                hidden.value = cb.value;
                inputContainer.appendChild(hidden);
            });
        });
    </script>
@endsection
