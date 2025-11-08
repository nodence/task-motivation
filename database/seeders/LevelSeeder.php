<?php
namespace Database\Seeders; 

use Illuminate\Database\Seeder;
use App\Models\Level;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['xp_required' => 0, 'title' => '初心者'],
            ['xp_required' => 100, 'title' => '挑戦者'],
            ['xp_required' => 300, 'title' => '努力家'],
            ['xp_required' => 600, 'title' => '達人'],
            ['xp_required' => 1000, 'title' => '伝説'],
        ];

        foreach ($levels as $level) {
            Level::updateOrCreate(['xp_required' => $level['xp_required']], $level);
        }
    }
}
