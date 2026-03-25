<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Idagdag ito para sa Transaction

class OrderService
{
    public function checkOut()
    {
        $user = Auth::user();
        $cartItems = $user->cartItems()->with('product')->get();
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty');
        }

        foreach ($cartItems as $item) {
            if ($item->product->stock < $item->quantity) {
                return back()->with('error', "Sorry, {$item->product->name} has only {$item->product->stock} stocks left.");
            }
        }

        return DB::transaction(function () use ($user, $cartItems) {

            $subtotal = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });

            $settings = Setting::first();
            $taxRate = $settings->tax ?? 0;
            $defaultStatus = $settings->default_status ?? 'Pending';

            $taxAmount = $subtotal * ($taxRate / 100);
            $grandTotal = $subtotal + $taxAmount;

            $order = $user->orders()->create([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_price' => $grandTotal,
                'status' => $defaultStatus
            ]);

            foreach ($cartItems as $cartItem) {
                $order->products()->attach($cartItem->product_id, [
                    'quantity' => $cartItem->quantity,
                    'price_at_purchase' => $cartItem->product->price,
                ]);
            }

            $user->cartItems()->delete();

            return redirect()->route('landing')->with('success', 'Order placed successfully!');
        });
    }
}
