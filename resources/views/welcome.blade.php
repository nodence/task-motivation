<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Motivation Quest</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 text-gray-800 flex flex-col items-center justify-center min-h-screen">

        <!-- ロゴ -->
        <div class="flex flex-col items-center space-y-6">
            <img src="{{ asset('images/logo.png') }}" alt="Motivation Quest Logo" class="w-48 h-auto drop-shadow-lg">

            <!-- タイトル -->
            <h1 class="text-3xl font-extrabold text-indigo-700 tracking-wide">Motivation Quest</h1>
            <p class="text-gray-500 text-sm">タスクをこなしてレベルアップ！</p>

            <!-- ボタン -->
            <div class="flex gap-6 mt-8">
                <a href="{{ route('login') }}"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition transform hover:scale-105 hover:shadow-indigo-300">
                    ログイン
                </a>
                <a href="{{ route('register') }}"
                class="bg-pink-500 hover:bg-pink-600 text-white font-semibold px-6 py-3 rounded-xl shadow-lg transition transform hover:scale-105 hover:shadow-pink-300">
                    新規登録
                </a>
            </div>
        </div>

        <!-- フッター -->
        <footer class="mt-10 text-gray-400 text-xs">
            © 2025 Motivation Quest - Powered by Laravel & TailwindCSS
        </footer>
    </body>
</html>
