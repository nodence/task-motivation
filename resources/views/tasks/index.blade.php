<x-app-layout>
    <div class="max-w-3xl mx-auto mt-8">
        <h1 class="text-2xl font-bold mb-6 text-center">タスク管理</h1>
        {{-- タスク追加フォーム --}}
        <form action="{{ route('tasks.store') }}" method="POST" class="mb-6">
            @csrf
            <div class="flex flex-wrap items-center gap-3">
                <!-- タスク名 -->
                <input 
                    type="text" 
                    name="title"
                    placeholder="タスク名を入力"
                    required
                    class="flex-1 min-w-[200px] h-10 rounded-md border border-gray-300 bg-white 
                        text-gray-900 placeholder-gray-400 px-3 py-2 focus:outline-none 
                        focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                />

                <!-- 詳細 -->
                <textarea
                    name="description"
                    placeholder="詳細（任意）"
                    rows="1"
                    class="flex-1 min-w-[200px] h-10 resize-none rounded-md border border-gray-300 
                            bg-white text-gray-900 placeholder-gray-400 px-3 py-[0.45rem] 
                            focus:outline-none focus:ring-2 focus:ring-indigo-500 
                            focus:border-indigo-500 transition"
                ></textarea>

                <!-- 締切日 -->
                <input 
                    type="date"
                    name="due_date"
                    class="w-40 h-10 text-center rounded-md border border-gray-300 bg-white 
                        text-gray-900 placeholder-gray-400 px-3 py-2 focus:outline-none 
                        focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                />

                <!-- 追加ボタン -->
                <button 
                    class="h-10 px-5 bg-blues-600 !text-white font-semibold rounded-md 
                        hover:bg-blue-700 active:bg-blue-800 
                        shadow-md hover:shadow-lg transition-all duration-150 !bg-blue-600"
                >
                    追加
                </button>
            </div>
        </form>


        {{-- タスク一覧 --}}
        <div class="space-y-3">
            @foreach ($tasks as $task)
                <div class="p-4 border rounded flex justify-between items-center 
                    {{ $task->status === 'completed' ? 'bg-green-50' : '' }}">
                    <div>
                        <h2 class="font-semibold {{ $task->status === 'completed' ? 'line-through text-gray-500' : '' }}">
                            {{ $task->title }}
                        </h2>
                        <p class="text-sm text-gray-500">{{ $task->description }}</p>
                        @if ($task->due_date)
                            <p class="text-xs text-gray-400">
                                期限: {{ \Carbon\Carbon::parse($task->due_date)->format('Y/m/d') }}
                            </p>
                        @endif
                    </div>
                    <div class="flex gap-2">
                        @if ($task->status === 'pending')
                            <form action="{{ route('tasks.complete', $task) }}" method="POST">
                                @csrf
                                <button 
                                    class="h-9 px-4 bg-emerald-100 text-emerald-800 font-semibold rounded-md 
                                        hover:bg-emerald-200 active:bg-emerald-300 
                                        shadow-sm hover:shadow transition-all duration-150 border border-emerald-300"
                                >
                                    完了
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button 
                                class="h-9 px-4 bg-rose-100 text-rose-800 font-semibold rounded-md 
                                    hover:bg-rose-200 active:bg-rose-300 
                                    shadow-sm hover:shadow transition-all duration-150 border border-rose-300"
                            >
                                削除
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>
