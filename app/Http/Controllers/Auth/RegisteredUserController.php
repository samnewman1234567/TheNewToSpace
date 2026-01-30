<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
{
    $userCount = User::count();

    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        // إضافة التحقق من اسم المستخدم
        'username' => [
            'required', 
            'string', 
            'max:30', 
            'unique:users,username', 
            'alpha_dash', // يسمح بالحروف، الأرقام، الشرطة (-)، والشرطة السفلية (_) فقط
            'lowercase'   // لضمان تناسق الروابط SEO
        ],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],

        'full_phone' => ['required', 'string', 'max:20', 'unique:users,phone'], 
        'country' => ['required', 'string', 'max:100'],
    ]);

    $user = User::create([
        'name' => $request->name,
        'username' => $request->username, // تخزين اسم المستخدم الجديد
        'email' => $request->email,
        'password' => Hash::make($request->password),
        // تخزين الهاتف والدولة
        'phone' => $request->full_phone,
        'country' => $request->country,
        'is_founder' => ($userCount < 100) ? true : false,
    ]);

    event(new Registered($user));

    Auth::login($user);

    // في RegisterController بعد إنشاء الحساب
    Cache::forget('general_users_list');
    return redirect(RouteServiceProvider::HOME);
}
}
