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
        <h2 class="font-semibold text-xl text-center text-gray-800 dark:text-gray-200 leading-tight">
            Posts statistics
        </h2>
    </x-slot>



  @include('admin.navDashboard')



    @if (session('message'))
        <div id="successToast"
            class="fixed top-5 right-5 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center gap-3 animate-fade-in-down z-50">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('message') }}</span>
            <button onclick="document.getElementById('successToast').remove()"
                class="ml-3 text-white font-bold">✕</button>
        </div>

        <style>
            @keyframes fade-in-down {
                from {
                    opacity: 0;
                    transform: translateY(-20px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .animate-fade-in-down {
                animation: fade-in-down 0.4s ease-out;
            }
        </style>

        <script>
            // ⏳ اختفاء تلقائي بعد 3 ثوانٍ
            setTimeout(() => {
                const toast = document.getElementById('successToast');
                if (toast) toast.remove();
            }, 3000);
        </script>
    @endif





    @livewire('admin-post-table')

    {{-- سلايدر سكريبت --}}
    <script>
        function nextSlide(id, count) {
            const slider = document.getElementById(`slider-${id}`);
            let index = parseInt(slider.dataset.index || "0");
            index = (index + 1) % count;
            slider.dataset.index = index;
            slider.style.transform = `translateX(-${index * 100}%)`;
        }

        function prevSlide(id) {
            const slider = document.getElementById(`slider-${id}`);
            let index = parseInt(slider.dataset.index || "0");
            index = index === 0 ? (slider.children.length - 1) : (index - 1);
            slider.dataset.index = index;
            slider.style.transform = `translateX(-${index * 100}%)`;
        }
    </script>


</x-app-layout>
