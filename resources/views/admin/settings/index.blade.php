<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="\img\users\ToSpace Logo.png">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />
    <title>ToSpace</title>
</head>

<body>

</body>

</html>




<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            ⚙️ Site Settings
        </h2>
    </x-slot>




    @include('admin.navDashboard')
 


    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data"
                class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow">
                @csrf
                @method('PUT')

                <!-- 🔹 Site Information -->
                <h3 class="text-lg font-semibold mb-3 text-gray-700 dark:text-gray-100">Site Information</h3>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Site Name</label>
                    <input type="text" name="site_name_en"
                        value="{{ old('site_name_en', setting('site_name_en')) }}"
                        class="w-full border rounded-lg p-2 mt-1 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                    @error('site_name_en')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 🔹 Contact Info -->
                <h3 class="text-lg font-semibold mb-3 text-gray-700 dark:text-gray-100">Contact Information</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
                        <input type="email" name="email" value="{{ old('email', setting('email')) }}"
                            class="w-full border rounded-lg p-2 mt-1 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', setting('phone')) }}"
                            class="w-full border rounded-lg p-2 mt-1 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- 🔹 Images -->
                <h3 class="text-lg font-semibold mb-3 text-gray-700 dark:text-gray-100">Images</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Logo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Logo</label>
                        <input type="file" name="logo" accept="image/*" id="logoInput"
                            class="w-full mt-2 dark:text-gray-100">
                        <div class="mt-3">
                            <img id="logoPreview" src="{{ setting('logo') ? asset(setting('logo')) : '' }}"
                                alt="Logo Preview"
                                class="h-20 rounded-lg border dark:border-gray-600 {{ setting('logo') ? '' : 'hidden' }}">
                        </div>
                        @error('logo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Favicon -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Favicon</label>
                        <input type="file" name="favicon" accept="image/*" id="faviconInput"
                            class="w-full mt-2 dark:text-gray-100">
                        <div class="mt-3">
                            <img id="faviconPreview" src="{{ setting('favicon') ? asset(setting('favicon')) : '' }}"
                                alt="Favicon Preview"
                                class="h-10 rounded border dark:border-gray-600 {{ setting('favicon') ? '' : 'hidden' }}">
                        </div>
                        @error('favicon')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="text-right">
                    <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow">
                        💾 Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 🧠 Script: عرض الصور قبل الرفع -->
    <script>
        function setupImagePreview(inputId, imgId, maxSizeBytes = 2 * 1024 * 1024) {
            const input = document.getElementById(inputId);
            const img = document.getElementById(imgId);
            let currentObjectUrl = null;

            if (!input || !img) return;

            input.addEventListener('change', e => {
                const file = e.target.files && e.target.files[0];
                if (!file) return;

                // تحقق نوع الملف
                if (!file.type.startsWith('image/')) {
                    alert('Please select an image file.');
                    input.value = ''; // تفريغ الاختيار
                    return;
                }

                // تحقق حجم الملف
                if (file.size > maxSizeBytes) {
                    alert('File is too large. Maximum allowed size is ' + (maxSizeBytes / 1024 / 1024) + ' MB.');
                    input.value = '';
                    return;
                }

                // إلغاء Object URL السابق لو موجود
                if (currentObjectUrl) {
                    URL.revokeObjectURL(currentObjectUrl);
                    currentObjectUrl = null;
                }

                // إنشاء Object URL جديد وعرضه
                currentObjectUrl = URL.createObjectURL(file);
                img.src = currentObjectUrl;
                img.classList.remove('hidden');

                // إلغاء الـ Object URL بعد تحميل الصورة للتأكد من تحرير الذاكرة
                img.onload = () => {
                    // revoke safe after image loaded
                    if (currentObjectUrl) {
                        URL.revokeObjectURL(currentObjectUrl);
                        // لا نكتب currentObjectUrl = null هنا لو أردت إعادة استخدامه لاحقًا،
                        // لكن فعليًا بعد revoke لا يعود صالحًا، لذا نعدله:
                        currentObjectUrl = null;
                    }
                };
            });
        }

        // تهيئة المعاينات
        setupImagePreview('logoInput', 'logoPreview', 2 * 1024 * 1024); // 2MB
        setupImagePreview('faviconInput', 'faviconPreview', 1 * 1024 * 1024); // 1MB
    </script>
</x-app-layout>
