<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Announcement extends Model
{
    use HasUniqueSlug;

    public const CATEGORIES = [
        'Akademik',
        'Praktik Klinik',
        'Beasiswa',
        'Ujian',
        'Umum',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category',
        'content',
        'is_important',
        'is_published',
        'published_at',
        'valid_until',
    ];

    protected function casts(): array
    {
        return [
            'is_important' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'valid_until' => 'date',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
