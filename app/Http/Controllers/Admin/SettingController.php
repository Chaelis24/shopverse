<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        return view('admin.settings', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string',
            'store_email' => 'nullable|email',
            'default_status' => 'required|string',
            'tax' => 'required|numeric|between:0,99.99',
            'admin_password' => 'nullable|string|min:8'
        ]);

        $setting = Setting::firstOrCreate(
            ['id' => 1],
            [
                'store_name' => $validated['store_name'],
                'store_email' => $validated['store_email'],
                'tax' => $validated['tax'],
                'default_status' => $validated['default_status'],
            ]
        );

        $setting->update([
            'store_name' => $validated['store_name'],
            'store_email' => $validated['store_email'],
            'tax' => $validated['tax'],
            'default_status' => $validated['default_status'],
        ]);

        if (!empty($validated['admin_password'])) {
            Auth::user()->update([
                'password' => bcrypt($validated['admin_password'])
            ]);
        }

        return back()->with('success', 'Shop settings updated successfully');
    }
}
