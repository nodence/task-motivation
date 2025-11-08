<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'task-motivation') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    </head>
    <body class="font-sans antialiased">
        {{-- ✅ タスク完了トースト通知（白背景固定） --}}
        @if (session('success'))
            <div 
                x-data="{ show: true }"
                x-show="show"
                x-transition:enter="transition transform ease-out duration-500"
                x-transition:enter-start="-translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-500"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-init="setTimeout(() => show = false, 3000)"
                class="fixed top-2 left-1/2 transform -translate-x-1/2 z-[100]"
            >
                <div class="bg-white text-gray-900 px-5 py-3 rounded-xl shadow-lg border border-gray-300 
                            w-[90vw] max-w-sm text-center">
                    <div class="font-semibold text-base flex items-center justify-center gap-1">
                        ✅ <span>タスク完了！</span>
                    </div>
                    <p class="text-sm opacity-80">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        {{-- 🎉 レベルアップトースト通知（淡いカラー） --}}
        @if (session('level_up'))
            <div 
                x-data="{ show: true }"
                x-show="show"
                x-transition:enter="transition transform ease-out duration-500"
                x-transition:enter-start="-translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition ease-in duration-500"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-init="setTimeout(() => show = false, 4000)"
                class="fixed top-4 left-1/2 transform -translate-x-1/2 z-[120]"
            >
                <div class="bg-white text-gray-900 px-5 py-4 rounded-xl shadow-lg border border-gray-300 
                            w-[90vw] max-w-sm text-center">
                    <div class="font-semibold text-base flex items-center justify-center gap-2">
                        🎉 <span>レベルアップ！</span>
                    </div>
                    <p class="text-sm mt-1 text-indigo-700 font-semibold">
                        新しい称号：{{ session('level_up.title') }}
                    </p>
                    <p class="text-xs text-gray-600">総XP：{{ session('level_up.xp') }}</p>
                </div>
            </div>
        @endif



        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
