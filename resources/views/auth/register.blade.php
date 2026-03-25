@extends('layouts.shop')

@section('content')
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 px-4">
        <div class="w-full max-w-md">

            {{-- Logo: Dynamic mula sa Admin Settings --}}
            <div class="text-center mb-8">
                <h1 class="text-4xl font-extrabold text-white tracking-wide">
                    {{ $settings->store_name ?? 'ShopVerse' }}
                </h1>
                <p class="text-sm text-indigo-100 mt-2">
                    Create your account and start shopping
                </p>
            </div>

            {{-- Glass Card --}}
            <div class="backdrop-blur-xl bg-white/90 shadow-2xl rounded-3xl p-8 border border-white/20">

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-3"
                            required autofocus>
                        @error('name')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-3"
                            required>
                        @error('email')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password"
                            class="block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-3"
                            required autocomplete="new-password">
                        @error('password')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                            class="block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-3"
                            required>
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full flex justify-center py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold shadow-lg transition duration-300">
                            Create Account
                        </button>
                    </div>

                    <div class="text-center text-sm">
                        <span class="text-gray-600">
                            Already have an account?
                        </span>
                        <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">
                            Log in
                        </a>
                    </div>

                </form>
            </div>

            {{-- Footer --}}
            <p class="text-center text-xs text-indigo-100 mt-6">
                © {{ date('Y') }} {{ $settings->store_name ?? 'ShopVerse' }}. All rights reserved.
            </p>

        </div>
    </div>
@endsection
