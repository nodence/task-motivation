<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\XpHistory; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TaskController extends Controller
{
    // タスク一覧表示
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())
                     ->orderBy('created_at', 'desc')
                     ->get();

        return view('tasks.index', compact('tasks'));
    }

    // 新規タスク登録
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
        ]);

        // 自動的にXP報酬を決定（固定 or ランダム）
        $xp = 10; // 💡 固定値でもOK（または rand(5, 20) でランダムにしても楽しい）

        Task::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'xp_reward' => $xp,
            'due_date' => $request->due_date,
        ]);

        return redirect()->route('tasks.index')->with('success', 'タスクを追加しました！');
    }


    // タスク完了処理
    public function complete(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        $user = Auth::user();
        $user->xp += $task->xp_reward;

        // ✅ XP履歴を保存
        \App\Models\XpHistory::create([
            'user_id'    => $user->id,
            'xp_gained'  => $task->xp_reward,
            'recorded_at'=> now()->format('Y-m-d'),
        ]);

        // ✅ 現在のレベル情報を取得
        $currentLevel = \App\Models\Level::find($user->level);

        // ✅ 複数レベルアップに対応
        $leveledUp = false;
        while (true) {
            $nextLevel = \App\Models\Level::where('xp_required', '>', $currentLevel->xp_required ?? 0)
                ->orderBy('xp_required')
                ->first();

            if (!$nextLevel || $user->xp < $nextLevel->xp_required) {
                break;
            }

            $user->level = $nextLevel->id;
            $currentLevel = $nextLevel;
            $leveledUp = true;
        }

        $user->save();

        // ✅ フラッシュメッセージ
        if ($leveledUp) {
            session()->flash('level_up', [
                'title' => $currentLevel->title,
                'xp' => $user->xp,
            ]);
        } else {
            session()->flash('success', 'タスクを完了しました！');
        }

        return redirect()->route('tasks.index');
    }


    // タスク削除
    public function destroy(Task $task)
    {
        if ($task->user_id !== Auth::id()) {
            abort(403);
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'タスクを削除しました');
    }
}
