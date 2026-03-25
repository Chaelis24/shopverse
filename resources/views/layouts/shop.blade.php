<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>E-Commerce</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- TailwindCSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Lucide Icons --}}
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        .btn-primary {
            @apply bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    @if (!Route::is('login') && !Route::is('register'))
        {{-- ================= NAVBAR ================= --}}
        <nav class="bg-white shadow-md sticky top-0 z-50">
            <div class="container mx-auto px-6 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-indigo-600">{{ $settings->store_name ?? 'ShopVerse' }}</h1>

                <div class="hidden md:flex space-x-6 items-center">
                    <a href="/" class="hover:text-indigo-600">Home</a>
                    <a href="{{ route('public.shop') }}" class="hover:text-indigo-600">Shop</a>
                    <a href="{{ route('public.about') }}" class="hover:text-indigo-600">About</a>
                    <a href="{{ route('public.contact') }}" class="hover:text-indigo-600">Contact</a>

                    <a href="{{ route('cart.index') }}" class="relative">
                        <i data-lucide="shopping-cart"></i>
                        @auth
                            @if (auth()->user()->cartItems->count() > 0)
                                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 rounded-full">
                                    {{ auth()->user()->cartItems->count() }}
                                </span>
                            @endif
                        @endauth
                    </a>

                    @guest
                        <a href="{{ route('login') }}" class="hover:text-indigo-600">Login</a>
                    @endguest

                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false"
                                class="flex items-center text-gray-700 hover:text-indigo-600 focus:outline-none">
                                <i data-lucide="user"></i>
                                <i data-lucide="chevron-down" class="w-4 h-4 ml-1 transition-transform duration-200"
                                    :class="open ? 'rotate-180' : ''"></i>
                            </button>

                            <div x-show="open" x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="transform opacity-0 scale-95"
                                x-transition:enter-end="transform opacity-100 scale-100"
                                x-transition:leave="transition ease-in duration-75"
                                x-transition:leave-start="transform opacity-100 scale-100"
                                x-transition:leave-end="transform opacity-0 scale-95"
                                class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-lg shadow-xl py-2 z-[60]"
                                style="display: none;">

                                <div
                                    class="px-4 py-2 border-b border-gray-100 text-xs text-gray-500 uppercase tracking-wider">
                                    Manage Account
                                </div>

                                @if (Auth::user()->is_admin === 'admin')
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                                        Admin Panel
                                    </a>
                                @else
                                    <a href="{{ route('profile.edit') }}"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 transition">
                                        My Profile
                                    </a>
                                @endif

                                <hr class="my-1 border-gray-100">

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>
    @endif

    <main>
        @yield('content')
    </main>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>

</html>
