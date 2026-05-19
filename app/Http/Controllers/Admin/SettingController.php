<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StoreSetting;

class SettingController extends Controller
{
    // Halaman pengaturan
    public function index()
    {
        $setting = StoreSetting::first();
        return view('admin.settings.index', compact('setting'));
    }

    // Update pengaturan
    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        $setting = StoreSetting::first();
        if ($setting) {
            $setting->update($data);
        } else {
            StoreSetting::create($data);
        }
        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
