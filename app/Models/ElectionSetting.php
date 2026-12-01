<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'starts_at', 'ends_at', 'is_open'])]
class ElectionSetting extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_open' => 'boolean',
        ];
    }

    public static function current(): static
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            ['title' => 'Pemilihan Ketua IT Club', 'is_open' => true],
        );
    }

    public function isVotingOpen(): bool
    {
        return $this->is_open
            && (! $this->starts_at || $this->starts_at->isPast())
            && (! $this->ends_at || $this->ends_at->isFuture());
    }
}
