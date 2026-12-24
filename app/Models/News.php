<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class News extends Model
{
    use HasUniqueSlug;

    public const CATEGORIES = [
        'Akademik',
        'Klinik',
        'Kemahasiswaan',
        'Pengabdian',
        'Prestasi',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'image_path',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorageService::url($this->image_path);
    }
}
