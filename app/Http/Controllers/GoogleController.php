<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {

    // 1. التحقق مما إذا كان المستخدم قد ضغط على Cancel أو حدث خطأ في الرد
    if ($request->has('error') || !$request->has('code')) {
        return redirect('/login')->with('error', 'The Google login process has been cancelled.');
    }

      try {
    $googleUser = Socialite::driver('google')->user();
    
    // جلب رابط الصورة بشكل صحيح من كائن جوجل
    $avatarUrl = $googleUser->getAvatar(); 

    // 1. ابحث أولاً عن طريق google_id
    $user = User::where('google_id', $googleUser->id)->first();

    if ($user) {
        // إذا وجدناه بـ الآيدي، نقوم بتحديث البيانات وندخله
        $user->update([
            'profile_image' => $avatarUrl, 
        ]);
    } else {
        // 2. إذا لم نجده بـ الآيدي، نبحث بالإيميل (ربما سجل يدوياً سابقاً)
        $user = User::where('email', $googleUser->email)->first();

        if ($user) {
            // إذا وجدنا الإيميل، نربط حساب جوجل بحسابه الحالي ونحدث صورته
            $user->update([
                'google_id' => $googleUser->id,
                'profile_image' => $avatarUrl,
            ]);
        } else {
            // 3. إذا لم يوجد لا آيدي ولا إيميل، ننشئ مستخدم جديد تماماً
            $user = User::create([
                'name'              => $googleUser->name,
                'email'             => $googleUser->email,
                'google_id'         => $googleUser->id,
                'username'          => $this->generateUsername($googleUser->name),
                'profile_image'     => $avatarUrl ?? 'default_avatar.png', // حماية إضافية لو لم ترجع صورة
                'password'          => Hash::make(Str::random(24)),
                'is_founder'        => true, 
            ]);
        }
    }

    Auth::login($user);
    
    // تأكد أن المسار '/' موجود في الـ Routes لديك
    return redirect()->intended('/');

} catch (\Exception $e) {
    // سيظهر لك السبب الحقيقي لو حدث خطأ تقني آخر
    dd("خطأ أثناء الاتصال بجوجل: " . $e->getMessage());
}
    }

    // دالة لتوليد يوزر نيم فريد
    protected function generateUsername($name)
    {
        $base = Str::slug($name, "");
        $username = $base;
        $i = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $i++;
        }
        return $username;
    }
}
