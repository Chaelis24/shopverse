@extends('layouts.shop')

@section('content')
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 px-4">
        <div class="w-full max-w-md">

            <div class="text-center mb-8">
                <h1 class="text-4xl font-extrabold text-white tracking-wide">
                    {{ $settings->store_name ?? 'ShopVerse' }}
                </h1>
                <p class="text-sm text-indigo-100 mt-2">
                    Welcome back! Please login to continue
                </p>
            </div>

            <div class="backdrop-blur-xl bg-white/90 shadow-2xl rounded-3xl p-8 border border-white/20">

                @if (session('status'))
                    <div class="mb-4 text-center text-sm text-green-600">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label class="block text-sm text-gray-700 font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-3"
                            required autofocus>
                        @error('email')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm text-gray-700 font-medium mb-1">Password</label>
                        <input type="password" name="password"
                            class="block w-full rounded-xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm px-4 py-3"
                            required>
                        @error('password')
                            <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600">
                            <span class="ms-2 text-gray-600">Remember me</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-indigo-600 hover:text-indigo-800 font-medium"
                                href="{{ route('password.request') }}">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <button type="submit"
                        class="w-full flex justify-center py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold shadow-lg transition duration-300">
                        Log in
                    </button>
                </form>

                <div class="flex items-center my-6">
                    <div class="flex-1 h-px bg-gray-200"></div>
                    <span class="px-3 text-xs text-gray-400">OR</span>
                    <div class="flex-1 h-px bg-gray-200"></div>
                </div>

                <div class="text-center">
                    <a href="{{ route('register') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                        Create a new account
                    </a>
                </div>
            </div>

            <p class="text-center text-xs text-indigo-100 mt-6">
                © {{ date('Y') }} {{ $settings->store_name ?? 'ShopVerse' }}. All rights reserved.
            </p>
        </div>
    </div>
@endsection
