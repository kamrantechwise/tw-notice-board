<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoardItem extends Model
{
    protected $fillable = [
        'section_key',
        'title',
        'subtitle',
        'body',
        'meta',
        'image_path',
        'item_date',
        'rating',
        'percent',
        'status',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'item_date' => 'date',
            'is_active' => 'boolean',
            'rating' => 'integer',
            'percent' => 'integer',
        ];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(BoardSection::class, 'section_key', 'key');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image_path) {
            return null;
        }

        // Relative path so the board works on localhost, Laragon, or TV IP.
        return '/storage/'.ltrim($this->image_path, '/');
    }
}
