@extends('layouts.shop')

@section('content')
    <section class="bg-gray-100 py-16">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-12">Feature Products</h3>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse ($products as $product)
                    <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/no-image.png') }}"
                            class="w-full h-56 object-cover hover:scale-105 transition duration-300">
                        <div class="p-6">
                            <h4 class="font-semibold mb-2">{{ $product->name }}</h4>
                            <p class="text-indigo-600 font-bold mb-4"></p>
                            <form action="{{ route('cart.store') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="number" name="quantity" value="1" min="1"
                                    class="w-16 border rounded">
                                <button type="submit"
                                    class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10">
                        <i data-lucide="package-search" class="mx-auto mb-2 text-gray-400"></i>
                        <p class="text-gray-500">No products found.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
