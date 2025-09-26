<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function add(Request $request)
    {
        $setting = Setting::get();
        $setting = $setting ? $setting->toArray() : array();

        $title = 'System Setting';

        $requestData = $request->all();
        if (!empty($requestData) && $request->getMethod() == 'POST') {
            // pr($requestData, 1);
            foreach ($setting as $setting_item) {
                $setting_record = Setting::where('setting_key', $setting_item['setting_key'])->first();
                if ($setting_record) {
                    $setting_record->setting_value = $requestData['setting_item_' . $setting_item['id']] ?? null;
                    $setting_record->save();
                }
            }

            return redirect()->back()->with('success', 'Setting updated successfully!');
        }

        return view('admin.settings.add', compact('title', 'setting'));
    }
}
