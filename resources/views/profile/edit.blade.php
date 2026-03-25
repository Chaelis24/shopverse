@extends('layouts.shop')

@section('content')

    <div class="min-h-screen bg-gray-100 py-12">

        <div class="max-w-6xl mx-auto px-6">

            {{-- ================= ORDER STATUS ================= --}}
            <div class="bg-white rounded-2xl shadow-sm p-8">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold">My Purchases</h2>
                    <a href="{{ route('profile.index') }}" class="text-indigo-600 text-sm hover:underline">
                        View Purchases History
                    </a>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">

                    <!-- To Pay -->
                    <a href="{{ route('profile.pay') }}" class="group relative">
                        <div class="bg-gray-50 group-hover:bg-indigo-50 transition rounded-xl p-6">
                            <div
                                class="w-14 h-14 mx-auto mb-3 bg-yellow-100 text-yellow-600
                                    flex items-center justify-center rounded-full text-xl">
                                💳
                            </div>
                            <p class="font-semibold text-sm">To Pay</p>

                            <!-- notification badge -->
                            {{-- <span class="absolute top-2 right-6 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                                2
                            </span> --}}
                        </div>
                    </a>

                    <!-- To Ship -->
                    <a href="{{ route('profile.ship') }}" class="group relative">
                        <div class="bg-gray-50 group-hover:bg-indigo-50 transition rounded-xl p-6">
                            <div
                                class="w-14 h-14 mx-auto mb-3 bg-blue-100 text-blue-600
                                    flex items-center justify-center rounded-full text-xl">
                                📦
                            </div>
                            <p class="font-semibold text-sm">To Ship</p>
                        </div>
                    </a>

                    <!-- To Receive -->
                    <a href="{{ route('profile.receive') }}" class="group relative">
                        <div class="bg-gray-50 group-hover:bg-indigo-50 transition rounded-xl p-6">
                            <div
                                class="w-14 h-14 mx-auto mb-3 bg-purple-100 text-purple-600
                                    flex items-center justify-center rounded-full text-xl">
                                🚚
                            </div>
                            <p class="font-semibold text-sm">To Receive</p>
                        </div>
                    </a>

                    <!-- To Rate -->
                    <a href="#" class="group relative">
                        <div class="bg-gray-50 group-hover:bg-indigo-50 transition rounded-xl p-6">
                            <div
                                class="w-14 h-14 mx-auto mb-3 bg-green-100 text-green-600
                                    flex items-center justify-center rounded-full text-xl">
                                ⭐
                            </div>
                            <p class="font-semibold text-sm">To Rate</p>
                        </div>
                    </a>

                </div>
            </div>


            {{-- ================= PROFILE SECTION ================= --}}
            <div class="grid md:grid-cols-3 gap-10">

                {{-- LEFT SIDE - PROFILE CARD --}}
                <div class="bg-white rounded-2xl shadow-sm p-8 text-center">

                    <div
                        class="w-24 h-24 mx-auto mb-4 bg-indigo-100 text-indigo-600
                            flex items-center justify-center rounded-full text-3xl font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>

                    <h2 class="text-xl font-semibold">
                        {{ auth()->user()->name }}
                    </h2>

                    <p class="text-gray-500 text-sm mt-1">
                        {{ auth()->user()->email }}
                    </p>

                    <div class="mt-6 text-sm text-gray-400">
                        Member since {{ auth()->user()->created_at->format('F Y') }}
                    </div>

                </div>


                {{-- RIGHT SIDE - EDIT FORM --}}
                <div class="md:col-span-2 bg-white rounded-2xl shadow-sm p-8">

                    <h1 class="text-2xl font-bold mb-6">
                        Edit Profile
                    </h1>

                    @if ($errors->any())
                        <div class="bg-red-50 text-red-600 p-4 rounded-lg mb-6 text-sm">
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid md:grid-cols-2 gap-6">

                            <div>
                                <label class="block text-sm font-medium mb-2">Full Name</label>
                                <input type="text" name="name" value="{{ auth()->user()->name }}"
                                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Email</label>
                                <input type="email" name="email" value="{{ auth()->user()->email }}"
                                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Phone</label>
                                <input type="text" name="phone" value="{{ auth()->user()->phone }}"
                                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">Postal Code</label>
                                <input type="text" name="postal_code" value="{{ auth()->user()->postal_code }}"
                                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            </div>

                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2">Address</label>
                            <textarea name="address" rows="3"
                                class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ auth()->user()->address }}</textarea>
                        </div>

                        <div class="pt-4">
                            <button type="submit"
                                class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-medium hover:bg-indigo-700 transition">
                                Save Changes
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection
