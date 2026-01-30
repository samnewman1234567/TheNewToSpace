<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ToSpace</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-white text-slate-900 antialiased">
    <div class="min-h-screen flex flex-col items-center justify-center p-6 text-center">

        <div class="mb-10 animate-bounce-slow">
            @yield('image')
        </div>

        <span class="text-blue-600 font-bold tracking-widest uppercase text-sm mb-2">
            Error @yield('code')
        </span>

        <h1 class="text-4xl md:text-5xl font-extrabold mb-4 tracking-tight">
            @yield('message')
        </h1>

        <div class="max-w-md mb-10 text-slate-500 text-lg leading-relaxed">
            @yield('description')
        </div>

        <div class="flex flex-col sm:flex-row gap-4 items-center">
            <a href="/"
                class="w-full sm:w-auto bg-slate-900 text-white px-8 py-3.5 rounded-full font-semibold hover:bg-blue-600 transition-all duration-300 shadow-xl shadow-blue-100">
                Back to Feed
            </a>
            <button onclick="window.location.reload()"
                class="w-full sm:w-auto px-8 py-3.5 rounded-full font-semibold border border-slate-200 hover:bg-slate-50 transition-all">
                Try Again
            </button>
        </div>

        <div class="mt-16 pt-8 border-t border-slate-100 w-full max-w-xs">
            <p class="text-slate-400 text-sm italic">"Even the best connections drop sometimes."</p>
        </div>
    </div>
</body>

</html>
