<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class XpHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'xp_gained',
        'recorded_at',
    ];

    public $timestamps = false;

    protected $casts = [
        'recorded_at' => 'datetime:Y-m-d', // ← ここをdatetime→日付扱いに
    ];

    // 🔧 日付だけを保存するよう強制
    protected static function booted()
    {
        static::creating(function ($history) {
            $history->recorded_at = Carbon::parse($history->recorded_at)->startOfDay();
        });
    }
}
