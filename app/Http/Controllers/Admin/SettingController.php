<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'store_name' => Setting::get('store_name', 'Artha Store'),
            'store_description' => Setting::get('store_description', 'Toko Fashion Online'),
            'store_email' => Setting::get('store_email', 'info@arthastore.com'),
            'store_phone' => Setting::get('store_phone', '081234567890'),
            'store_address' => Setting::get('store_address', ''),
            'whatsapp_number' => Setting::get('whatsapp_number', '6281234567890'),
            'currency' => Setting::get('currency', 'Rp'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'store_name' => 'required|string|max:255',
            'store_description' => 'nullable|string|max:500',
            'store_email' => 'required|email|max:255',
            'store_phone' => 'nullable|string|max:20',
            'store_address' => 'nullable|string|max:500',
            'whatsapp_number' => 'required|string|max:20',
            'currency' => 'required|string|max:10',
        ]);

        foreach ($request->only(['store_name', 'store_description', 'store_email', 'store_phone', 'store_address', 'whatsapp_number', 'currency']) as $key => $value) {
            Setting::set($key, $value);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil disimpan.');
    }
}
