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




<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create User') }}
        </h2>
    </x-slot>


    <div class="min-h-screen bg-gray-50 flex justify-center items-center py-10 px-4">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">➕ Add New User</h2>

            <form action="{{ route('user.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf


                {{-- Profile Image Upload --}}
                <div class="flex flex-col items-center">
                    <label class="block text-gray-700 font-semibold mb-2">Profile Image</label>
                    <div class="relative w-32 h-32 mb-3">
                        {{-- تم تحديث المسار هنا ليشير إلى مجلد storage/avatars --}}
                        <img id="previewImage" src="{{ asset('storage/avatars/Default_pfp.svg.png') }}"
                            class="w-32 h-32 object-cover rounded-full border border-gray-300 shadow-sm">

                        <label for="profile_image"
                            class="absolute bottom-0 right-0 bg-green-500 hover:bg-green-600 text-white px-2 py-1 text-xs rounded-md cursor-pointer shadow">
                            Upload
                        </label>
                    </div>

                    <input type="file" name="profile_image" id="profile_image" accept="image/*" class="hidden"
                        onchange="previewSelectedImage(event)">

                    @error('profile_image')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>


                {{-- Two columns for ID & Name --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">User ID</label>
                        <input type="text" name="id" value="{{ old('id') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                        @error('id')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                        @error('name')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Name & Username --}}
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Username</label>
                        <input type="text" name="username" value="{{ old('username') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400"
                            placeholder="Ex: john_99">
                        @error('username')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    {{-- Country --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Country</label>
                        <input type="text" id="country_name" name="country" value="{{ old('country') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400"
                            placeholder="User Country" readonly>
                        @error('country')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Phone Number --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Phone Number</label>
                        <div class="phone-input-wrapper">
                            <input type="tel" id="phone" name="phone_input" value="{{ old('phone_input') }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                        </div>
                        {{-- الحقل المخفي الذي سيخزن الرقم الدولي الكامل ليتم إرساله للسيرفر --}}
                        <input type="hidden" id="full_phone" name="phone" value="{{ old('phone') }}">

                        @error('phone')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                {{-- Email & Password --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                        @error('email')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Password</label>
                        <input type="password" name="password"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                        @error('password')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Status & Role --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Status</label>
                        <select name="status"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                            <option value="1">Active</option>
                            <option value="0">Blocked</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Role</label>
                        <select name="role"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-400">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="text-center pt-4">
                    <button type="submit"
                        class="bg-green-500 hover:bg-green-600 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
                        Create User
                    </button>
                </div>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/css/intlTelInput.css">
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/js/intlTelInput.min.js"></script>

    {{-- ✅ Live Image Preview Script --}}
    <script>
        function previewSelectedImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('previewImage');

            if (file) {
                // التحقق من أن الملف صورة فقط (لزيادة الأمان في الواجهة)
                if (!file.type.startsWith('image/')) {
                    alert("Please select an image file.");
                    event.target.value = ""; // تفريغ الإدخال
                    return;
                }

                // تحديث مصدر الصورة للمعاينة
                preview.src = URL.createObjectURL(file);

                // اختياري: تنظيف الذاكرة بعد تحميل الصورة لضمان أداء المتصفح
                preview.onload = function() {
                    URL.revokeObjectURL(preview.src);
                }
            }
        }
    </script>

    {{-- التنسيقات الضرورية لربط المكتبة مع تصميمك --}}
    <style>
        .iti {
            width: 100%;
        }

        .iti__flag-container {
            z-index: 10;
        }

        .phone-input-wrapper input {
            padding-left: 52px !important;
        }
    </style>

    {{-- السكريبت الخاص بلوحة الإدمن --}}
    <script>
        const phoneInputField = document.querySelector("#phone");
        const fullPhoneInput = document.querySelector("#full_phone");
        const countryField = document.querySelector("#country_name");

        const itiAdmin = window.intlTelInput(phoneInputField, {
            initialCountry: "auto",
            separateDialCode: true,
            geoIpLookup: callback => {
                fetch("https://ipapi.co/json")
                    .then(res => res.json())
                    .then(data => callback(data.country_code))
                    .catch(() => callback("us"));
            },
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/js/utils.js",
        });

        // تحديث الحقول عند أي تغيير
        const updateFields = () => {
            fullPhoneInput.value = itiAdmin.getNumber();
            countryField.value = itiAdmin.getSelectedCountryData().name;
        };

        phoneInputField.addEventListener("change", updateFields);
        phoneInputField.addEventListener("countrychange", updateFields);
    </script>

</x-app-layout>
