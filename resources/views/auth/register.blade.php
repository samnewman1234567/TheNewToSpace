<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="\img\users\ToSpace Logo.png">
    <title>ToSpace</title>
</head>

<body>

</body>

</html>




<x-guest-layout>
    <div
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 via-gray-100 to-gray-200 px-4 py-12">
        <div class="w-full max-w-2xl">
            <!-- البطاقة -->
            <div
                class="bg-white/95 backdrop-blur-xl border border-gray-200 rounded-3xl shadow-2xl p-10 md:p-12 
                        transition-all duration-500 hover:shadow-3xl hover:-translate-y-1">

                <!-- العنوان الديناميكي -->
                <div class="text-center mb-10">
                    <h2
                        class="text-4xl md:text-5xl font-extrabold text-gray-900 bg-clip-text text-transparent 
                               bg-gradient-to-r from-black to-gray-700 transition-all duration-300">
                        Welcome, <span id="dynamic-name" class="inline-block">there</span>!
                    </h2>
                    <p class="mt-3 text-base text-gray-600 font-medium">
                        Let's create your account in seconds.
                    </p>
                    
                    <p class="mt-3 text-base text-gray-600 font-medium">
                        We protect your data; your profile options are only for registered members.
                    </p>
                </div>

                <!-- حالة الجلسة (اختياري) -->
                <x-auth-session-status class="mb-6" :status="session('status')" />

                <form method="POST" action="{{ route('register') }}" class="space-y-7">
                    @csrf

                    <!-- الاسم -->
                    <div class="group">
                        <x-input-label for="name" :value="__('Full Name')" class="text-sm font-bold text-gray-800" />
                        <div class="relative mt-2">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <svg class="h-6 w-6 text-gray-400 group-focus-within:text-black transition-all"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <x-text-input id="name"
                                class="w-full pl-14 pr-6 py-5 bg-gray-50/80 border border-gray-300 rounded-2xl text-gray-900 
                                       placeholder-gray-400 text-lg font-medium
                                       focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent 
                                       focus:bg-white focus:shadow-lg transition-all duration-300 
                                       group-hover:border-gray-400"
                                type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                                placeholder="Karl harryson" />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600 font-medium" />
                    </div>


                    <div class="group">
                        <x-input-label for="username" :value="__('Username')" class="text-sm font-bold text-gray-800" />
                        <div class="relative mt-2">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <svg class="h-6 w-6 text-gray-400 group-focus-within:text-black transition-all"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                                </svg>
                            </div>
                            <x-text-input id="username"
                                class="w-full pl-14 pr-6 py-5 bg-gray-50/80 border border-gray-300 rounded-2xl text-gray-900 
                   placeholder-gray-400 text-lg font-medium
                   focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent 
                   focus:bg-white focus:shadow-lg transition-all duration-300 
                   group-hover:border-gray-400"
                                type="text" name="username" :value="old('username')" required autocomplete="username"
                                placeholder="karl_explorer" />
                        </div>
                        <x-input-error :messages="$errors->get('username')" class="mt-2 text-sm text-red-600 font-medium" />
                        <p class="mt-1 text-xs text-gray-500">This name will appear in your profile link (example:

                            tospace.com/u/username)</p>
                    </div>


                    <!-- البريد الإلكتروني -->
                    <div class="group">
                        <x-input-label for="email" :value="__('Email Address')" class="text-sm font-bold text-gray-800" />
                        <div class="relative mt-2">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <svg class="h-6 w-6 text-gray-400 group-focus-within:text-black transition-all"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <x-text-input id="email"
                                class="w-full pl-14 pr-6 py-5 bg-gray-50/80 border border-gray-300 rounded-2xl text-gray-900 
                                       placeholder-gray-400 text-lg font-medium
                                       focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent 
                                       focus:bg-white focus:shadow-lg transition-all duration-300 
                                       group-hover:border-gray-400"
                                type="email" name="email" :value="old('email')" required autocomplete="username"
                                placeholder="karl@example.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600 font-medium" />
                    </div>


                    {{-- phone number & country --}}
                    <div class="group">
                        <x-input-label for="phone" :value="__('Phone Number & Country')" class="text-sm font-bold text-gray-800" />
                        <div class="relative mt-2 phone-input-container">
                            <input id="phone" type="tel" name="phone_input"
                                class="w-full pl-16 pr-6 py-5 bg-gray-50/80 border border-gray-300 rounded-2xl text-gray-900 
                   placeholder-gray-400 text-lg font-medium
                   focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent 
                   focus:bg-white focus:shadow-lg transition-all duration-300 
                   group-hover:border-gray-400"
                                required />

                            <input type="hidden" id="full_phone" name="full_phone">
                            <input type="hidden" id="country_name" name="country">
                        </div>
                        <x-input-error :messages="$errors->get('full_phone')" class="mt-2 text-sm text-red-600 font-medium" />
                    </div>

                    <style>
                        .iti {
                            width: 100%;
                            display: block;
                        }

                        .iti__flag-container {
                            padding: 0 15px;
                            border-radius: 20px 0 0 20px;
                        }

                        .iti--allow-dropdown input {
                            padding-left: 70px !important;
                        }
                    </style>



                    <!-- كلمة المرور -->
                    <div class="group">
                        <x-input-label for="password" :value="__('Password')" class="text-sm font-bold text-gray-800" />
                        <div class="relative mt-2">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <svg class="h-6 w-6 text-gray-400 group-focus-within:text-black transition-all"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 11c1.104 0 2-.896 2-2s-.896-2-2-2-2 .896-2 2 .896 2 2 2zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z" />
                                </svg>
                            </div>
                            <x-text-input id="password"
                                class="w-full pl-14 pr-6 py-5 bg-gray-50/80 border border-gray-300 rounded-2xl text-gray-900 
                                       placeholder-gray-400 text-lg font-medium
                                       focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent 
                                       focus:bg-white focus:shadow-lg transition-all duration-300 
                                       group-hover:border-gray-400"
                                type="password" name="password" required autocomplete="new-password"
                                placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600 font-medium" />
                    </div>

                    <!-- تأكيد كلمة المرور -->
                    <div class="group">
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')"
                            class="text-sm font-bold text-gray-800" />
                        <div class="relative mt-2">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                                <svg class="h-6 w-6 text-gray-400 group-focus-within:text-black transition-all"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <x-text-input id="password_confirmation"
                                class="w-full pl-14 pr-6 py-5 bg-gray-50/80 border border-gray-300 rounded-2xl text-gray-900 
                                       placeholder-gray-400 text-lg font-medium
                                       focus:outline-none focus:ring-2 focus:ring-black focus:border-transparent 
                                       focus:bg-white focus:shadow-lg transition-all duration-300 
                                       group-hover:border-gray-400"
                                type="password" name="password_confirmation" required autocomplete="new-password"
                                placeholder="••••••••" />
                        </div>
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600 font-medium" />
                    </div>

                    <!-- الأزرار -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-8">
                        <a href="{{ route('login') }}"
                            class="text-black hover:text-gray-700 font-medium underline-offset-4 hover:underline transition-all">
                            Already have an account? Sign in
                        </a>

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

                        <x-primary-button
                            class="w-full sm:w-auto px-8 bg-gradient-to-r from-black to-gray-800 
                                                  hover:from-gray-800 hover:to-black text-white font-bold text-lg py-4 
                                                  rounded-2xl shadow-xl hover:shadow-2xl transform hover:-translate-y-1 
                                                  transition-all duration-300">
                            {{ __('Create Account') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <!-- زخارف خلفية -->
            <div class="absolute inset-0 -z-10 overflow-hidden pointer-events-none">
                <div class="absolute -top-32 -left-32 w-96 h-96 bg-black/5 rounded-full blur-3xl animate-pulse"></div>
                <div
                    class="absolute -bottom-32 -right-32 w-96 h-96 bg-black/5 rounded-full blur-3xl animate-pulse delay-1000">
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript لتحديث الاسم فور الكتابة -->
    @push('scripts')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/css/intlTelInput.css">
        <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/js/intlTelInput.min.js"></script>


        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const nameInput = document.getElementById('name');
                const nameSpan = document.getElementById('dynamic-name');

                function updateWelcomeName() {
                    const name = nameInput.value.trim();
                    if (!name) {
                        nameSpan.textContent = 'there';
                        return;
                    }

                    // تنظيف وتنسيق الاسم
                    const cleanName = name
                        .split(' ')
                        .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
                        .join(' ')
                        .replace(/[^a-zA-Z\s]/g, '');

                    nameSpan.textContent = cleanName || 'there';
                }

                nameInput.addEventListener('input', updateWelcomeName);

                // إذا كان هناك old('name') بعد فشل التسجيل
                @if (old('name'))
                    nameInput.value = "{{ old('name') }}";
                    updateWelcomeName();
                @endif
            });
        </script>

        <script>
            const phoneInput = document.querySelector("#phone");
            const fullPhoneHidden = document.querySelector("#full_phone");
            const countryHidden = document.querySelector("#country_name");

            const iti = window.intlTelInput(phoneInput, {
                initialCountry: "auto",
                separateDialCode: true, // لإظهار كود الدولة بجانب العلم
                geoIpLookup: callback => {
                    fetch("https://ipapi.co/json")
                        .then(res => res.json())
                        .then(data => callback(data.country_code))
                        .catch(() => callback("us"));
                },
                utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/js/utils.js",
            });

            // تحديث الحقول المخفية قبل إرسال النموذج
            phoneInput.addEventListener("change", function() {
                fullPhoneHidden.value = iti.getNumber(); // يحضر الرقم كاملاً مثل +9665...
                countryHidden.value = iti.getSelectedCountryData().name; // يحضر اسم الدولة
            });

            // في حال ضغط المستخدم على زر الإرسال مباشرة
            phoneInput.closest('form').addEventListener('submit', function() {
                fullPhoneHidden.value = iti.getNumber();
                countryHidden.value = iti.getSelectedCountryData().name;
            });
        </script>
    @endpush
</x-guest-layout>
