<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function Pest\Laravel\json;

class CheckOutController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected PaymentService $paymentService
    ) {}

    public function index()
    {
        $cartItems = CartItem::where('user_id', Auth::id())->with('product')->get();

        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        return view('public.checkout.checkout', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        return $this->orderService->checkOut();
    }

    public function processCheckout(Request $request, PaymentService $paymentService)
    {
        $order = Order::findOrFail($request->order_id);

        try {
            $clientSecret = $paymentService->createPaymentIntent($order);

            return response()->json([
                'message' => 'Payment initiated successfully',
                'client_secret' => $clientSecret
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Something went wrong ' . $e->getMessage()
            ], 500);
        }
    }
}
