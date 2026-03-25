@extends('layouts.layout')

@section('content')
    <div class="p-8">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold">Customers</h1>
            <p class="text-gray-500">Manage registered users</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-xl shadow p-6">

            <!-- Search -->
            <div class="flex justify-between items-center mb-4">
                <input type="text" placeholder="Search customer..."
                    class="border px-4 py-2 rounded-lg w-64 focus:ring-2 focus:ring-indigo-500">

                <span class="text-sm text-gray-500">
                    Total Customers: {{ $customers->count() }}
                </span>
            </div>

            <!-- Table -->
            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="p-3">ID</th>
                        <th class="p-3">Name</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Phone</th>
                        <th class="p-3">Orders</th>
                        <th class="p-3">Joined</th>
                        <th class="p-3">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($customers as $customer)
                        <tr class="border-t">
                            <td class="p-3">#{{ $customer->id }}</td>
                            <td class="p-3 font-medium">{{ $customer->name }}</td>
                            <td class="p-3">{{ $customer->email }}</td>
                            <td class="p-3">{{ $customer->phone ?? '-' }}</td>
                            <td class="p-3">{{ $customer->orders_count ?? 0 }}</td>
                            <td class="p-3">
                                {{ $customer->created_at->format('M d, Y') }}
                            </td>
                            <td class="p-3">
                                <a href="{{ route('admin.customers.show', $customer->id) }}"
                                    class="text-blue-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>
@endsection
