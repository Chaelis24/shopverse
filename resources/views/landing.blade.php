@extends('layouts.shop')

@section('content')
    {{-- ================= HERO ================= --}}
    <section class="bg-indigo-600 text-white py-20">
        <div class="container mx-auto px-6 grid md:grid-cols-2 items-center gap-10">
            <div>
                <h2 class="text-5xl font-bold mb-6">Shop Smarter. Live Better.</h2>
                <p class="mb-6 text-lg opacity-90">
                    Discover premium products at unbeatable prices.
                </p>
                <a href="{{ route('public.shop') }}"
                    class="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">
                    Shop Now
                </a>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da" class="rounded-xl shadow-xl">
            </div>
        </div>
    </section>

    {{-- ================= CATEGORIES ================= --}}
    <section class="py-16 container mx-auto px-6">
        <h3 class="text-3xl font-bold text-center mb-12">Featured Categories</h3>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @forelse ($categories as $category)
                <a href="{{ route('public.shop', ['category_id' => $category->id]) }}"
                    class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition text-center block group">
                    <i data-lucide="shopping-bag"
                        class="mx-auto mb-4 text-indigo-600 group-hover:scale-110 transition-transform"></i>
                    <h4 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors">
                        {{ $category->name }}
                    </h4>
                </a>
            @empty
                <div class="col-span-full text-center py-10">
                    <i data-lucide="package-search" class="mx-auto mb-2 text-gray-400"></i>
                    <p class="text-gray-500">No categories found.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- ================= PRODUCTS ================= --}}
    <section class="bg-gray-100 py-16 text-gray-800">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-12">Trending Products</h3>

            <div class="grid md:grid-cols-3 gap-8">
                @forelse ($products as $product)
                    <div x-data="{ open: false }"
                        class="flex flex-col h-full bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden">

                        <div @click="open = true" class="cursor-pointer overflow-hidden h-64 bg-gray-200">
                            <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/no-image.png') }}"
                                class="w-full h-full object-cover hover:scale-105 transition duration-300">
                        </div>

                        <div class="p-6 flex flex-col flex-grow">
                            <h4 class="font-semibold mb-2 line-clamp-2 min-h-[3rem] text-lg text-gray-900">
                                {{ $product->name }}
                            </h4>

                            <p class="text-indigo-600 font-bold mb-4 text-xl">
                                ₱{{ number_format($product->price, 2) }}
                            </p>

                            <div class="mt-auto">
                                <button @click="open = true"
                                    class="w-full mb-3 text-sm text-gray-500 hover:text-indigo-600 hover:underline transition">
                                    Quick View
                                </button>

                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit"
                                        class="w-full bg-indigo-600 text-white px-4 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition shadow-md">
                                        Add to Cart
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div x-show="open" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0"
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-60 p-4"
                            style="display: none;" x-cloak>

                            <div @click.away="open = false" x-transition:enter="transition ease-out duration-300"
                                x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100"
                                class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto relative p-6 md:p-10 shadow-2xl">

                                <button @click="open = false"
                                    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>

                                <div class="grid md:grid-cols-2 gap-10 mt-4">
                                    <img src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/no-image.png') }}"
                                        class="rounded-2xl w-full h-72 md:h-full object-cover shadow-sm">

                                    <div class="flex flex-col justify-center">
                                        <h2 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->name }}</h2>
                                        <p class="text-2xl text-indigo-600 font-extrabold mb-6">
                                            ₱{{ number_format($product->price, 2) }}
                                        </p>

                                        <div class="border-t border-b py-4 mb-6">
                                            <h5 class="text-sm font-bold uppercase text-gray-400 mb-2">Description</h5>
                                            <p class="text-gray-600 leading-relaxed">
                                                {{ $product->description ?? 'Experience premium quality with our ' . $product->name . '. Perfect for your daily needs.' }}
                                            </p>
                                        </div>

                                        <form action="{{ route('cart.store') }}" method="POST"
                                            class="flex flex-col gap-4">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <div class="flex items-center gap-3">
                                                <label class="text-sm font-bold text-gray-500 uppercase">Qty:</label>
                                                <input type="number" name="quantity" value="1" min="1"
                                                    class="w-20 border-2 border-gray-200 rounded-xl px-3 py-2 focus:border-indigo-500 outline-none transition">
                                            </div>
                                            <button type="submit"
                                                class="w-full bg-indigo-600 text-white py-4 rounded-xl font-bold text-lg hover:bg-indigo-700 transition shadow-lg transform active:scale-95">
                                                Add to Cart
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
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

    {{-- ================= WHY CHOOSE US ================= --}}
    <section class="py-16 container mx-auto px-6">
        <h3 class="text-3xl font-bold text-center mb-12">Why Choose Us</h3>

        <div class="grid md:grid-cols-4 gap-8 text-center">
            <div>
                <i data-lucide="truck" class="mx-auto text-indigo-600 mb-4"></i>
                <h4 class="font-semibold">Free Shipping</h4>
            </div>
            <div>
                <i data-lucide="shield-check" class="mx-auto text-indigo-600 mb-4"></i>
                <h4 class="font-semibold">Secure Payment</h4>
            </div>
            <div>
                <i data-lucide="refresh-ccw" class="mx-auto text-indigo-600 mb-4"></i>
                <h4 class="font-semibold">Easy Returns</h4>
            </div>
            <div>
                <i data-lucide="headphones" class="mx-auto text-indigo-600 mb-4"></i>
                <h4 class="font-semibold">24/7 Support</h4>
            </div>
        </div>
    </section>

    {{-- ================= SALES ANALYTICS ================= --}}
    {{-- <section class="bg-white py-16">
        <div class="container mx-auto px-6">
            <h3 class="text-3xl font-bold text-center mb-12">Our Growth</h3>

            <canvas id="salesChart"></canvas>
        </div>
    </section> --}}

    {{-- ================= NEWSLETTER ================= --}}
    <section class="bg-indigo-600 py-16 text-white text-center">
        <h3 class="text-3xl font-bold mb-4">Get 10% Off Your First Order</h3>
        <div class="flex justify-center mt-6">
            <input type="email" placeholder="Enter your email" class="px-4 py-3 rounded-l-lg text-gray-800 w-64">
            <button class="bg-amber-500 px-6 py-3 rounded-r-lg font-semibold hover:bg-amber-600 transition">
                Subscribe
            </button>
        </div>
    </section>

    {{-- ================= FOOTER ================= --}}
    <footer class="bg-gray-900 text-gray-400 py-10 text-center">
        <p>© {{ date('Y') }} ShopVerse. All rights reserved.</p>
    </footer>

    <script>
        lucide.createIcons();

        const ctx = document.getElementById('salesChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Monthly Sales',
                    data: [1200, 1900, 3000, 2500, 3200, 4000],
                    borderColor: '#4F46E5',
                    backgroundColor: 'rgba(79,70,229,0.2)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true
                    }
                }
            }
        });
    </script>
@endsection
