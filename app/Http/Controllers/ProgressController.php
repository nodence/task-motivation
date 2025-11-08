<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\XpHistory;
use App\Models\Level; // ←★これが抜けていました！
use Carbon\Carbon;

class ProgressController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $xp = $user->xp;

        // 現在レベル＆次レベル
        $current = Level::where('xp_required', '<=', $xp)->orderByDesc('xp_required')->first();
        $next    = Level::where('xp_required', '>',  $current->xp_required)->orderBy('xp_required')->first();

        $level = $current->id;
        $next_level_xp = $next ? $next->xp_required : null; // 最上位なら null

        if ($next) {
            $gainedInBand = $xp - $current->xp_required;
            $bandSize     = $next->xp_required - $current->xp_required;
            $progress     = max(0, min(100, ($gainedInBand / $bandSize) * 100));
            $remaining_xp = max(0, $next->xp_required - $xp);
        } else {
            $progress = 100;
            $remaining_xp = 0;
        }

        return view('progress.index', compact('level','xp','next_level_xp','progress','remaining_xp'));
    }
}
