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
            Reports
        </h2>
    </x-slot>




    <div class="p-6">

        <h1 class="text-2xl font-semibold mb-6">
            Reports
        </h1>


       @include('admin.navDashboard')


      @livewire('admin-report-table')
      
    </div>



</x-app-layout>
