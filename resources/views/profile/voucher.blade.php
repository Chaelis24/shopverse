@extends('layouts.shop')

@section('content')
    <div class="min-h-screen bg-gray-100 py-12">

        <div class="max-w-6xl mx-auto px-6 space-y-10">

            {{-- ================= VOUCHER SECTION ================= --}}
            <div class="bg-white rounded-2xl shadow-sm p-8">

                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-xl font-bold">Available Vouchers</h2>
                    <a href="#" class="text-indigo-600 text-sm hover:underline">
                        My Vouchers
                    </a>
                </div>

                <div class="grid md:grid-cols-2 gap-6">

                    <!-- Voucher Card -->
                    <div
                        class="relative flex bg-gradient-to-r from-indigo-500 to-indigo-600
                            text-white rounded-2xl overflow-hidden shadow-lg">

                        <!-- Left Side -->
                        <div class="w-32 bg-indigo-700 flex flex-col justify-center items-center p-4">
                            <p class="text-3xl font-bold">₱100</p>
                            <p class="text-xs uppercase">OFF</p>
                        </div>

                        <!-- Right Side -->
                        <div class="flex-1 p-6">
                            <h3 class="font-semibold text-lg mb-2">
                                ₱100 Discount Voucher
                            </h3>
                            <p class="text-sm opacity-90 mb-4">
                                Min. spend ₱1,000. Valid until Dec 31, 2026.
                            </p>

                            <button
                                class="bg-white text-indigo-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100 transition">
                                Claim Now
                            </button>
                        </div>

                        <!-- Ribbon -->
                        <div class="absolute top-0 right-0 bg-yellow-400 text-xs text-black px-3 py-1">
                            Limited
                        </div>

                    </div>


                    <!-- Second Voucher -->
                    <div
                        class="relative flex bg-gradient-to-r from-green-500 to-green-600
                            text-white rounded-2xl overflow-hidden shadow-lg">

                        <div class="w-32 bg-green-700 flex flex-col justify-center items-center p-4">
                            <p class="text-3xl font-bold">20%</p>
                            <p class="text-xs uppercase">OFF</p>
                        </div>

                        <div class="flex-1 p-6">
                            <h3 class="font-semibold text-lg mb-2">
                                20% Sitewide Discount
                            </h3>
                            <p class="text-sm opacity-90 mb-4">
                                Min. spend ₱500. Valid for new users only.
                            </p>

                            <button
                                class="bg-white text-green-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-gray-100 transition">
                                Claim Now
                            </button>
                        </div>

                    </div>

                </div>
            </div>
            s
        </div>

    </div>
@endsection
