<x-guest-layout>
    <div class="min-h-screen flex flex-col justify-center items-center bg-gradient-to-b from-pink-100 to-pink-300">
        <div class="bg-white shadow-xl rounded-2xl p-8 w-full max-w-md text-center">
            
            <!-- ロゴ -->
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-24 mx-auto mb-4 drop-shadow-lg">
            <h1 class="text-2xl font-bold text-pink-600 mb-6">✨ 新規登録</h1>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                <!-- 名前 -->
                <div>
                    <input id="name" name="name" type="text" required autofocus
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400"
                        placeholder="ユーザー名">
                </div>

                <!-- メール -->
                <div>
                    <input id="email" name="email" type="email" required
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400"
                        placeholder="メールアドレス">
                </div>

                <!-- パスワード -->
                <div>
                    <input id="password" name="password" type="password" required
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400"
                        placeholder="パスワード">
                </div>

                <!-- パスワード確認 -->
                <div>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="w-full border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-400"
                        placeholder="パスワード確認">
                </div>

                <!-- 登録ボタン -->
                <button type="submit"
                    class="w-full bg-pink-500 hover:bg-pink-600 text-white font-bold py-2 rounded-lg shadow-md transition">
                    登録する
                </button>
            </form>

            <p class="text-sm text-gray-600 mt-4">
                すでにアカウントをお持ちですか？
                <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700 font-semibold">ログイン</a>
            </p>
        </div>
    </div>
</x-guest-layout>
