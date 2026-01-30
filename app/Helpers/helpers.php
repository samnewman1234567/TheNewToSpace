<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    /**
     * استرجاع قيمة الإعداد من قاعدة البيانات
     */
    function setting($key, $default = null)
    {
        static $settings = null;

        // تحميل الإعدادات مرة واحدة فقط في الذاكرة (لتحسين الأداء)
        if ($settings === null) {
            $settings = Setting::pluck('value', 'key')->toArray();
        }

        return $settings[$key] ?? $default;
    }
}
