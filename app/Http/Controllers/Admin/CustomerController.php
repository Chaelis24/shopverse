<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::withCount('orders')
            ->where('is_admin', 'user')
            ->latest()
            ->get();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        $customer->load('orders.products');

        return view('admin.customers.show', compact('customer'));
    }
}
