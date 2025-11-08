<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\XpHistory;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ✅ タスク集計
        $completed = Task::where('user_id', $user->id)
                         ->where('status', 'completed')
                         ->count();

        $pending = Task::where('user_id', $user->id)
                       ->where('status', 'pending')
                       ->count();

        // ✅ XP履歴を取得
        $xpHistory = XpHistory::where('user_id', $user->id)
            ->whereDate('recorded_at', '>=', Carbon::today()->subDays(6))
            ->orderBy('recorded_at', 'asc')
            ->get()
            ->groupBy(fn ($item) => Carbon::parse($item->recorded_at)->format('Y-m-d')) // ← キー統一
            ->map(fn ($day) => $day->sum('xp_gained'));

        // ✅ デバッグ確認
        // dd($xpHistory->toArray());

        // ✅ 日ごとのデータ整形
        $labels = [];
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $labels[] = Carbon::parse($date)->format('m/d');
            $data[] = $xpHistory[$date] ?? 0; // ← キーが完全一致するよう修正
        }

        return view('dashboard', [
            'user' => $user,
            'completed' => $completed,
            'pending' => $pending,
            'labels' => $labels,
            'data' => $data,
        ]);
    }
}
