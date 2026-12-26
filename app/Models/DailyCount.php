<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

#[Fillable(['day', 'action', 'total'])]
class DailyCount extends Model
{
    public const ACTIONS = ['view' => 'Page views', 'message' => 'Messages', 'whatsapp' => 'WhatsApp taps'];

    public $timestamps = false;

    public static function add(string $action): void
    {
        self::query()->upsert(
            [['day' => now()->toDateString(), 'action' => $action, 'total' => 1]],
            ['day', 'action'],
            ['total' => DB::raw('daily_counts.total + 1')],
        );
    }
}
