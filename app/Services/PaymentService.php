<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Stripe\PaymentIntent;
use Stripe\Stripe;

class PaymentService
{
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }

    public function createPaymentIntent(Order $order)
    {
        $paymentIntent = PaymentIntent::create([
            'amount' => $order->total_price * 100,
            'currency' => 'php',
            'metadata' => [
                'order_id' => $order->id
            ],
        ]);

        Payment::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'transanction_id' => $paymentIntent->id,
            'payment_method' => 'stripe',
            'amount' => $order->total_price * 100,
            'currency' => 'PHP',
            'status' => 'pending'
        ]);

        return $paymentIntent->client_secret;
    }
}
