<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function update(Request $request)
    {
        $request->validate([
            'store_name'    => 'required|string|max:100',
            'store_address' => 'required|string|max:255',
            'store_phone'   => 'nullable|string|max:20',
            'store_owner'   => 'nullable|string|max:100',
            'store_note'    => 'nullable|string|max:255',
        ]);

        foreach (['store_name', 'store_address', 'store_phone', 'store_owner', 'store_note'] as $key) {
            Setting::set($key, $request->input($key));
        }

        return back()->with('success', 'Profil toko berhasil disimpan.');
    }
}
