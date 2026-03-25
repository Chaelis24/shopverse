<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'products'])->latest()->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:Pending,Processing,Shipped,Completed,Cancelled,Returned'
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        if ($newStatus == 'Processing' && $oldStatus == 'Pending') {
            foreach ($order->products as $product) {
                $product->decrement('stock', $product->pivot->quantity);
            }
        }

        if ($newStatus == 'Cancelled' && in_array($oldStatus, ['Processing', 'Shipped'])) {
            foreach ($order->products as $product) {
                $product->increment('stock', $product->pivot->quantity);
            }
        }

        if ($newStatus == 'Returned') {
            foreach ($order->products as $product) {
                $product->increment('stock', $product->pivot->quantity);
            }
        }

        $order->update(['status' => $newStatus]);

        return back()->with('success', "Order status updated to {$newStatus} and stock adjusted.");
    }
}
