<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->groupBy('type');
        return view('admin.settings.index', compact('settings'));
    }

    // تحديث الاعدادات 
public function update(Request $request)
{
    // ✅ 1. التحقق من المدخلات
    $request->validate([
        'site_name_en' => 'required|string|max:255',
        'email'        => 'nullable|email',
        'phone'        => 'nullable|string|max:20',
        'logo'         => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        'favicon'      => 'nullable|image|mimes:png,ico,jpg,jpeg|max:1024',
    ]);

    // ✅ 2. معالجة رفع الصور مع حذف القديم
    if ($request->hasFile('logo')) {
        // حذف القديم لو موجود
        $oldLogo = \App\Models\Setting::where('key', 'logo')->value('value');
        if ($oldLogo && file_exists(public_path($oldLogo))) {
            unlink(public_path($oldLogo));
        }

        // رفع الجديد
        $path = $request->file('logo')->store('settings', 'public');
        \App\Models\Setting::updateOrCreate(['key' => 'logo'], ['value' => 'storage/' . $path]);
    }

    if ($request->hasFile('favicon')) {
        // حذف القديم لو موجود
        $oldFavicon = \App\Models\Setting::where('key', 'favicon')->value('value');
        if ($oldFavicon && file_exists(public_path($oldFavicon))) {
            unlink(public_path($oldFavicon));
        }

        // رفع الجديد
        $path = $request->file('favicon')->store('settings', 'public');
        \App\Models\Setting::updateOrCreate(['key' => 'favicon'], ['value' => 'storage/' . $path]);
    }

    // ✅ 3. تحديث باقي الإعدادات النصية
    foreach ($request->except(['_token', '_method', 'logo', 'favicon']) as $key => $value) {
        \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    // ✅ 4. إشعار بالنجاح
    return back()->with('success', 'Settings updated successfully!');
}


}
