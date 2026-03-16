<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>KNOWLEDGE MANAGEMENT SYSTEM - Welcome</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
    <body class="bg-slate-800 flex items-center justify-center min-h-screen">

    <div class="flex flex-col items-center justify-center h-screen text-center">

    <!-- Logo -->
    <img src="{{ asset('images/ptri_logo.png') }}" 
         alt="PTRI Logo"
         class="w-28 mb-6">

    <!-- Title -->
    <h1 class="text-5xl font-bold text-white mb-8">
        KNOWLEDGE MANAGEMENT SYSTEM
    </h1>

    <!-- Login Button -->
    <a href="{{ route('login') }}"
       class="bg-gray-200 px-6 py-2 rounded-lg hover:bg-gray-300">
        Login
    </a>

</div>
</body>
    </div>

</body>
</html>