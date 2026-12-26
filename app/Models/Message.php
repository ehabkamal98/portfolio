<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'email', 'phone', 'body', 'read_at', 'spam_reason'])]
class Message extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['read_at' => 'datetime'];
    }

    /** @param Builder<self> $query */
    public function scopeSpam(Builder $query): void
    {
        $query->whereNotNull('spam_reason');
    }

    /** @param Builder<self> $query */
    public function scopeInbox(Builder $query): void
    {
        $query->whereNull('spam_reason');
    }
}
