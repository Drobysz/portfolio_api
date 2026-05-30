<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Stack extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'project_id',
        'technologies',
    ];

    protected static function booted(): void
    {
        static::saving(function (Stack $stack): void {
            if (! $stack->slug) {
                $stack->slug = Str::slug($stack->name ?: 'stack');
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
