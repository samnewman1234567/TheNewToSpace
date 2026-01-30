<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="\img\users\ToSpace Logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <title>ToSpace</title>
</head>

<body>

</body>

</html>






<x-guest-layout>


    
    
    <div
        class="min-h-screen flex items-center mb-10 justify-center rounded-lg bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200 px-4 py-12">
        <div class="w-full max-w-2xl">
            <!-- البطاقة الرئيسية (عرض أوسع) -->
            <div
                class="bg-white/95 backdrop-blur-xl border border-gray-200 rounded-3xl shadow-2xl p-10 md:p-12 
                    transition-all duration-500 hover:shadow-3xl hover:-translate-y-1">

                <!-- العنوان -->
                <!-- العنوان -->
                <div class="text-center mb-10">
                    <h2
                        class="text-4xl md:text-5xl font-extrabold text-gray-900 bg-clip-text text-transparent 
           bg-gradient-to-r from-black to-gray-700">
                        Welcome Back, <span id="dynamic-name"
                            class="inline-block transition-all duration-300 
    opacity-100 data-[animating]:opacity-0 data-[animating]:-translate-y-1">there</span>!
                    </h2>
                    <p class="mt-3 text-base text-gray-600 font-medium">
                        Enter your email to continue.
                    </p>

                    <p class="mt-3 text-base text-gray-600 font-medium">
                        We protect your data; your profile options are only for registered members.
                    </p>
                </div>

                <!-- حالة الجلسة -->
                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-7">
                    @csrf

                    <!-- البريد الإلكتروني -->
                    <div class="group">
                        <label for="email" class="block text-sm font-bold text-gray-800 mb-2">
                            Email Address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <svg class="h-6 w-6 text-gray-400 group-focus-within:text-black transition-all duration-200"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                autofocus
                                class="w-full pl-14 pr-6 py-5 bg-gray-50/80 border border-gray-300 rounded-2xl text-gray-900 
                                   placeholder-gray-400 text-lg font-medium
                                   focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent 
                                   focus:bg-white focus:shadow-lg transition-all duration-300 
                                   group-hover:border-gray-400"
                                placeholder="you@example.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600 font-medium" />
                    </div>

                    <!-- كلمة المرور -->
                    <div class="group">
                        <label for="password" class="block text-sm font-bold text-gray-800 mb-2">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <svg class="h-6 w-6 text-gray-400 group-focus-within:text-black transition-all duration-200"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 11c1.104 0 2-.896 2-2s-.896-2-2-2-2 .896-2 2 .896 2 2 2zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                </svg>
                            </div>
                            <input id="password" type="password" name="password" required
                                class="w-full pl-14 pr-6 py-5 bg-gray-50/80 border border-gray-300 rounded-2xl text-gray-900 
                                   placeholder-gray-400 text-lg font-medium
                                   focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent 
                                   focus:bg-white focus:shadow-lg transition-all duration-300 
                                   group-hover:border-gray-400"
                                placeholder="••••••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600 font-medium" />
                    </div>

                    <!-- تذكرني + نسيت كلمة المرور -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-6 text-base">
                        <label class="flex items-center text-gray-700 cursor-pointer font-medium">
                            <input type="checkbox" name="remember"
                                class="w-5 h-5 rounded border-gray-400 text-black focus:ring-black focus:ring-offset-0">
                            <span class="ml-3">Remember me for 30 days</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                                class="text-black hover:text-gray-800 font-semibold underline-offset-4 hover:underline 
                                  transition-all duration-200">
                                Forgot your password?
                            </a>
                        @endif
                    </div>

                    <!-- زر تسجيل الدخول -->
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-black to-gray-800 hover:from-gray-800 hover:to-black 
                           text-white font-bold text-lg py-5 rounded-2xl 
                           shadow-xl hover:shadow-2xl transform hover:-translate-y-1 
                           transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-black/30">
                        Login
                    </button>
                </form>

                <!-- رابط التسجيل -->
                <p class="mt-10 text-center text-base text-gray-600 font-medium">
                    New here?
                    <a href="{{ route('register') }}"
                        class="font-bold text-black hover:text-gray-800 underline-offset-4 hover:underline 
                          transition-all duration-200">
                        Create a free account
                    </a>
                </p>

                <div class="relative flex py-5 items-center">
                    <div class="flex-grow border-t border-gray-300"></div>
                    <span class="flex-shrink mx-4 text-gray-400 text-sm uppercase">Or</span>
                    <div class="flex-grow border-t border-gray-300"></div>
                </div>

                <a href="{{ route('google.login') }}"
                    class="flex items-center justify-center w-full px-4 py-2.5 space-x-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg shadow-sm hover:bg-gray-50 hover:shadow-md active:scale-[0.98] transition-all duration-200">
                    <i class="fab fa-google text-black text-lg"></i>
                    <span>Continue with Google</span>
                </a>

            </div>

            <!-- زخارف خلفية أكبر (للشاشات الواسعة) -->
            <div class="absolute inset-0 -z-10 overflow-hidden pointer-events-none">
                <div class="absolute -top-32 -left-32 w-96 h-96 bg-black/5 rounded-full blur-3xl animate-pulse">
                </div>
                <div
                    class="absolute -bottom-32 -right-32 w-96 h-96 bg-black/5 rounded-full blur-3xl animate-pulse delay-1000">
                </div>
            </div>
        </div>
    </div>











    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const emailInput = document.getElementById('email');
                const nameSpan = document.getElementById('dynamic-name');

                function extractName(email) {
                    if (!email || !email.includes('@')) return 'there';
                    const namePart = email.split('@')[0];
                    // تنظيف: أحرف فقط، أول حرف كبير
                    const clean = namePart.replace(/[^a-zA-Z]/g, '');
                    return clean ? clean.charAt(0).toUpperCase() + clean.slice(1).toLowerCase() : 'there';
                }


                function updateName() {
                    const base = extractName(emailInput.value.trim());
                    const newName = base !== 'there' ? base + '!' : base;
                    if (nameSpan.textContent === newName) return;

                    nameSpan.setAttribute('data-animating', '');
                    setTimeout(() => {
                        nameSpan.textContent = newName;
                        nameSpan.removeAttribute('data-animating');
                    }, 150);
                }

                // تحديث أثناء الكتابة
                emailInput.addEventListener('input', updateName);

                // إذا كان هناك بريد من فشل سابق (old input)
                @if (old('email'))
                    emailInput.value = "{{ old('email') }}";
                    updateName();
                @endif
            });
        </script>
    @endpush


</x-guest-layout>
