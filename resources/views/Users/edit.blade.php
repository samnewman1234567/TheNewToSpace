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
            {{ __('Edit User') }}
        </h2>
    </x-slot>

    <div class="min-h-screen bg-gray-50 flex justify-center items-center py-10 px-4">
        <div class="w-full max-w-2xl bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">✏️ Edit User</h2>

            @if (session('message'))
                <div class="text-xl font-bold p-3 bg-green-600 text-white text-center rounded-md mb-4">
                    {{ session('message') }}
                </div>
            @endif

            <form action="{{ route('user.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="old_id" value="{{ $user->id }}">

                {{-- Profile Image --}}
                <div class="flex flex-col items-center">
                    <label class="block text-gray-700 font-semibold mb-2">Profile Image</label>
                    <div class="relative w-32 h-32 mb-3">
                        <img id="previewImage" src="{{ $user->profile_image_url }}"
                            class="w-32 h-32 object-cover rounded-full border border-gray-300 shadow-sm">
                        <label for="profile_image"
                            class="absolute bottom-0 right-0 bg-blue-500 hover:bg-blue-600 text-white px-2 py-1 text-xs rounded-md cursor-pointer shadow">
                            Upload
                        </label>
                    </div>
                    <input type="file" name="profile_image" id="profile_image" accept="image/*" class="hidden"
                        onchange="previewSelectedImage(event)">
                    @error('profile_image')
                        <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Two columns: ID & Name --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">User ID</label>
                        <input type="text" name="id" value="{{ $user->id }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                        @error('id')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Name</label>
                        <input type="text" name="name" value="{{ $user->name }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                        @error('name')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Name & Username --}}
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Username</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                        @error('username')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                {{-- Country & Phone Number (Update Mode) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    {{-- Country --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Country</label>
                        <input type="text" id="country_name" name="country"
                            value="{{ old('country', $user->country) }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400 bg-gray-50"
                            readonly>
                        @error('country')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Phone Number --}}
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Phone Number</label>
                        <div class="phone-input-wrapper">
                            <input type="tel" id="phone" name="phone_input"
                                value="{{ old('phone', $user->phone) }}"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                        </div>
                        <input type="hidden" id="full_phone" name="phone" value="{{ old('phone', $user->phone) }}">

                        @error('phone')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>


                {{-- Email & Password --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Email</label>
                        <input type="email" name="email" value="{{ $user->email }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                        @error('email')
                            <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Password</label>
                        <input type="password" name="password" value="{{ $user->password }}"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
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
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                            <option value="1" {{ $user->status == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ $user->status == 0 ? 'selected' : '' }}>Blocked</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-semibold mb-2">Role</label>
                        <select name="role"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-400">
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div class="text-center pt-4">
                    <button type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-semibold px-6 py-2 rounded-lg shadow-md transition">
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>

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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/css/intlTelInput.css">
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/js/intlTelInput.min.js"></script>

    <style>
        .iti {
            width: 100%;
        }

        .phone-input-wrapper input {
            padding-left: 52px !important;
        }
    </style>

    {{-- سكريبت التحديث - ذكي بما يكفي ليتعرف على الرقم الحالي --}}
    <script>
        const phoneInputField = document.querySelector("#phone");
        const fullPhoneInput = document.querySelector("#full_phone");

        const itiAdmin = window.intlTelInput(phoneInputField, {
            // لا داعي لـ geoIpLookup هنا لأننا سنعطيه الرقم مباشرة
            separateDialCode: true,
            initialCountry: "auto",
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/js/utils.js",
        });

        // إذا كان هناك رقم هاتف مخزن، المكتبة ستعرف الدولة تلقائياً من كود الدولة (مثل +20 أو +966)
        if (phoneInputField.value) {
            itiAdmin.setNumber(phoneInputField.value);
        }

        const updateFields = () => {
            fullPhoneInput.value = itiAdmin.getNumber();
            document.querySelector("#country_name").value = itiAdmin.getSelectedCountryData().name;
        };

        phoneInputField.addEventListener("change", updateFields);
        phoneInputField.addEventListener("countrychange", updateFields);
    </script>

</x-app-layout>
