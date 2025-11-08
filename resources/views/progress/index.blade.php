<x-app-layout>
    <div class="max-w-xl mx-auto mt-10 bg-white shadow-lg rounded-2xl p-8 text-center">
        <h1 class="text-2xl font-bold mb-4 flex justify-center items-center gap-2">
            🎮 あなたの進捗
        </h1>

        <p class="text-lg font-semibold text-indigo-700">レベル {{ $level }}</p>
        <p class="text-gray-600 mb-4">XP: {{ $xp }} / {{ $next_level_xp }}</p>

        {{-- ✅ 安全かつTailwind風の進捗バー --}}
        <div class="relative w-full bg-gray-300 rounded-full h-5 overflow-hidden mb-4 border border-gray-400">
            <div 
                style="
                    width: {{ $progress }}%;
                    height: 100%;
                    background: linear-gradient(90deg, #6366f1, #a855f7, #ec4899);
                    transition: width 0.8s ease-out;
                "
                class="rounded-full shadow-md"
            ></div>
        </div>

        <p class="text-sm text-gray-500">
            次のレベルまで残り <span class="font-semibold">{{ $remaining_xp }}</span> XP
        </p>
    </div>
</x-app-layout>
