<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased bg-gray-50 min-h-screen flex items-center justify-center p-4">
        
        <!-- Abstract Background -->
        <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-[20%] -left-[10%] w-[70%] h-[70%] rounded-full bg-gradient-to-br from-blue-100 to-transparent blur-3xl opacity-60"></div>
            <div class="absolute top-[20%] -right-[10%] w-[60%] h-[60%] rounded-full bg-gradient-to-bl from-indigo-100 to-transparent blur-3xl opacity-60"></div>
        </div>

        <!-- Card Container -->
        <div class="relative z-10 w-full sm:max-w-md bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
            
            <!-- Header Section -->
            <div class="bg-white px-8 pt-8 pb-4 flex flex-col items-center">
                <a href="/" class="flex items-center gap-2 mb-6">
                    <div class="bg-blue-600 p-2 rounded-lg shadow text-white">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    </div>
                </a>
                <h2 class="text-2xl font-bold text-gray-900">Welcome back</h2>
                <p class="text-sm text-gray-500 mt-1">Enter your details to access the admin panel</p>
            </div>

            <!-- Form Body -->
            <div class="px-8 pb-8 pt-2">
                {{ $slot }}
            </div>

        </div>
        
        <div class="fixed bottom-6 w-full text-center">
             <p class="text-xs text-gray-400">&copy; {{ date('Y') }} BeritaHNF. All rights reserved.</p>
        </div>
    </body>
</html>
