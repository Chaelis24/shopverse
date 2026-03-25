@extends('layouts.layout')

@section('content')
    <div class="p-8 max-w-4xl">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold">Admin Settings</h1>
            <p class="text-gray-500">Manage system configuration</p>
        </div>

        @if (session('success'))
            <div class="bg-green-500 text-white p-4 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Settings Card -->
        <div class="bg-white rounded-xl shadow p-8 space-y-8">

            <form action="{{ route('admin.settings.update', $setting->id ?? 1) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Store Info -->
                <div>
                    <h2 class="font-semibold mb-4 text-lg">Store Information</h2>

                    <div class="grid grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm mb-2">Store Name</label>
                            <input type="text" name="store_name"
                                value="{{ old('store_name', $setting->store_name ?? '') }}"
                                class="w-full border px-4 py-2 rounded-lg">
                            @error('store_name')
                                <span class="text-red-500 text-xs mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm mb-2">Store Email</label>
                            <input type="email" name="store_email"
                                value="{{ old('store_email', $setting->store_email ?? '') }}"
                                class="w-full border px-4 py-2 rounded-lg">
                        </div>

                    </div>
                </div>

                <!-- Order Settings -->
                <div class="mt-2">
                    <h2 class="font-semibold mb-4 text-lg">Order Settings</h2>

                    <div class="grid grid-cols-2 gap-6">

                        <div>
                            <label class="block text-sm mb-2">Default Order Status</label>
                            <select name="default_status" class="w-full border px-4 py-2 rounded-lg">
                                <option value="Pending"
                                    {{ old('default_status', $setting->default_status ?? '') == 'Pending' ? 'selected' : '' }}>
                                    Pending
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm mb-2">Tax (%)</label>
                            <input type="number" name="tax" value="{{ old('tax', $setting->tax ?? '') }}"
                                class="w-full border px-4 py-2 rounded-lg">
                        </div>

                    </div>
                </div>

                <!-- Security -->
                <div class="mt-2">
                    <h2 class="font-semibold mb-4 text-lg">Security</h2>

                    <div>
                        <label class="block text-sm mb-2">Change Admin Password</label>
                        <input type="password" name="admin_password" class="w-full border px-4 py-2 rounded-lg"
                            placeholder="New password">
                        @error('admin_password')
                            <span class="text-red-500 text-xs">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Save Button -->
                <div class="pt-6 text-right">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
                        Save Changes
                    </button>
                </div>

            </form>

        </div>

    </div>
@endsection
