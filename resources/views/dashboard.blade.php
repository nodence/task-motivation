<x-app-layout>
    <div class="max-w-5xl mx-auto mt-10 px-4">
        <h1 class="text-3xl font-bold text-center mb-6">🎮 Motivation Quest</h1>

        <!-- ステータスカード -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
            <div class="bg-indigo-100 p-6 rounded-xl shadow-md text-center">
                <h2 class="text-2xl font-bold text-indigo-700">{{ $user->level }}</h2>
                <p class="text-gray-600">レベル</p>
            </div>

            <div class="bg-purple-100 p-6 rounded-xl shadow-md text-center">
                <h2 class="text-2xl font-bold text-purple-700">{{ $user->xp }}</h2>
                <p class="text-gray-600">経験値（XP）</p>
            </div>

            <div class="bg-pink-100 p-6 rounded-xl shadow-md text-center">
                <h2 class="text-2xl font-bold text-pink-700">{{ $completed }}</h2>
                <p class="text-gray-600">完了タスク</p>
            </div>
        </div>

        <!-- XP推移グラフ -->
        <div class="bg-white p-6 rounded-xl shadow-lg">
            <h2 class="text-xl font-bold mb-4 text-gray-700">📈 XP推移</h2>
            <canvas id="xpChart"></canvas>
        </div>

        <!-- デバッグ表示 -->
        <pre class="text-xs text-gray-400 mt-4">
            Labels: {{ json_encode($labels) }}
            Data: {{ json_encode($data) }}
        </pre>
    </div>

    {{-- Chart.jsを直接読み込む --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('xpChart');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($labels),
            datasets: [{
                label: 'XP推移（直近7日）',
                data: @json($data),
                borderColor: '#6366F1',
                backgroundColor: 'rgba(99,102,241,0.2)',
                fill: true,
                tension: 0.3,
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#6366F1',
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 10 }
                }
            }
        }
    });
    });
    </script>
</x-app-layout>
