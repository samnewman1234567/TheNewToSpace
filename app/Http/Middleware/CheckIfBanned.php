<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckIfBanned
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {

        // التاكد ان المستخدم مسجل دخوله و انه محظور
        if(auth()->check() && auth()->user()->is_banned) {

            // تسجيل خروج المستخدم فورا
            auth()->logout();

            // مسح الجلسة
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // اعادة التوجيه لصفحة تسجيل الدخول مع رسالة تنبيه
            return redirect()->route('login')->withErrors([
                'email' => 'Your account has been banned from the ToSpace platform for violating the rules.',
            ]);
        }

        return $next($request);
    }
}
