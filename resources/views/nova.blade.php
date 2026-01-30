 <x-app-layout>


     {{-- 1. العنوان: نركز على الهوية الجديدة "Nova AI" وقدرتها على التخطيط --}}
     @section('title', 'Nova AI: Your Intelligent Travel & Space Guide - ToSpace')

     {{-- 2. وسوم الـ SEO --}}
     @push('meta')
         @php
             $description =
                 'Meet Nova, the advanced AI travel consultant on ToSpace. Get instant, expert-curated travel guides, hidden gems, and adventure challenges for any destination on Earth or beyond.';
         @endphp

         <meta name="description" content="{{ $description }}">

         {{-- الرابط الثابت --}}
         <link rel="canonical" href="{{ url()->current() }}">

         {{-- وسوم التواصل الاجتماعي (Open Graph) لجعل الرابط جذاباً عند مشاركته في واتساب أو تويتر --}}
         <meta property="og:title" content="Plan Your Next Adventure with Nova AI">
         <meta property="og:description" content="{{ $description }}">
         <meta property="og:image" content="{{ asset('img/posts/Nova-AI-Cover.png') }}"> {{-- يفضل تصميم صورة خاصة بنوفا لاحقاً --}}
         <meta property="og:url" content="{{ url()->current() }}">
         <meta property="og:type" content="website">

         {{-- تويتر كارد --}}
         <meta name="twitter:card" content="summary_large_image">
         <meta name="twitter:title" content="Nova AI | Advanced Adventure Planner">
         <meta name="twitter:description" content="{{ $description }}">

         {{-- تحسين الزحف: هنا نستخدم index بدلاً من noindex لكي يظهر في جوجل كأداة --}}
         <meta name="robots" content="index, follow">
     @endpush


     <x-slot name="header">
         <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
             Nova
         </h2>
     </x-slot>



     <div class="container mt-10 mx-auto py-10">
         @livewire('cosmos-travel-assistant')
     </div>


 </x-app-layout>
