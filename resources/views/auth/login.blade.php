<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-b from-indigo-100 to-indigo-300">
        <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md text-center">
            
            <!-- ロゴ -->
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-24 mx-auto mb-4 drop-shadow-lg">
            <h1 class="text-2xl font-bold text-indigo-700 mb-6">🎮 ログイン</h1>

            <!-- フラッシュメッセージ -->
            @if (session('status'))
                <div class="mb-4 text-green-600 font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            <!-- フォーム -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- メール -->
                <div>
                    <input id="email" name="email" type="email" required autofocus
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500"
                        placeholder="メールアドレス">
                </div>

                <!-- パスワード -->
                <div>
                    <input id="password" name="password" type="password" required
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-500"
                        placeholder="パスワード">
                </div>

                <!-- ログインボタン -->
                <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 rounded-lg shadow-md transition">
                    ログイン
                </button>
            </form>

            <!-- 下部リンク -->
            <p class="text-sm text-gray-600 mt-4">
                アカウントをお持ちでないですか？
                <a href="{{ route('register') }}" class="text-pink-600 hover:text-pink-700 font-semibold">新規登録</a>
            </p>
        </div>
    </div>
</x-guest-layout>
