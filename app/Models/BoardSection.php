<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoardSection extends Model
{
    protected $fillable = [
        'key',
        'label',
        'icon',
        'is_visible',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    public function items(): HasMany
    {
        return $this->hasMany(BoardItem::class, 'section_key', 'key')
            ->orderBy('sort_order')
            ->orderByDesc('id');
    }

    public function activeItems(): HasMany
    {
        return $this->items()->where('is_active', true);
    }
}
