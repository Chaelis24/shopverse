<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $orders = $user->orders()
            ->with('products')
            ->latest()
            ->get();

        $toPayCount = $user->orders()->where('status', 'Pending')->count();
        $toShipCount = $user->orders()->where('status', 'Processing')->count();
        $toReceiveCount = $user->orders()->where('status', 'Shipped')->count();
        $returnedCount = $user->orders()->where('status', 'Returned')->count();
        $cancelledCount = $user->orders()->where('status', 'Cancelled')->count();

        return view('profile.orders.index', [
            'user' => $user,
            'orders' => $orders,
            'toPay' => $toPayCount,
            'toShip' => $toShipCount,
            'toReceive' => $toReceiveCount,
            'returnedCount' => $returnedCount,
            'cancelledCount' => $cancelledCount,
        ]);
    }

    public function pay(Request $request)
    {
        $orders = $request->user()->orders()->with('products')->where('status', 'Pending')->get();
        return view('profile.orders.to-pay', compact('orders'));
    }

    public function ship(Request $request)
    {
        $orders = $request->user()->orders()->with('products')->where('status', 'Processing')->get();
        return view('profile.orders.to-ship', compact('orders'));
    }

    public function receive(Request $request)
    {
        $orders = $request->user()->orders()->where('status', 'Shipped')->get();
        return view('profile.orders.to-receive', compact('orders'));
    }

    public function completed(Request $request)
    {
        $orders = $request->user()->orders()->with('products')->where('status', 'Completed')->latest()->get();
        return view('profile.orders.complete', compact('orders'));
    }

    public function returned(Request $request)
    {
        $orders = $request->user()->orders()->with('products')->where('status', 'Returned')->latest()->get();
        return view('profile.orders.return', compact('orders'));
    }
    public function cancelled(Request $request)
    {
        $orders = $request->user()->orders()->with('products')->where('status', 'Cancelled')->latest()->get();
        return view('profile.orders.cancelled', compact('orders'));
    }


    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $request->user()->fill($validated);

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
