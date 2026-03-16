<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryCity;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'target_amount' => Setting::get('target_amount', '0'),
            'current_amount' => Setting::get('current_amount', '0'),
            'delivery_enabled' => Setting::get('delivery_enabled', '1'),
        ];
        $cities = DeliveryCity::orderBy('name')->get();

        return view('admin.settings.index', compact('settings', 'cities'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'target_amount' => 'nullable|numeric|min:0',
            'current_amount' => 'nullable|numeric|min:0',
            'delivery_enabled' => 'nullable|in:0,1',
        ]);

        Setting::set('target_amount', $request->input('target_amount', '0'));
        Setting::set('current_amount', $request->input('current_amount', '0'));
        Setting::set('delivery_enabled', $request->input('delivery_enabled', '1'));

        return back()->with('success', 'تم حفظ الإعدادات.');
    }
}
