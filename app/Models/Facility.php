<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasUniqueSlug;

    public const CATEGORIES = [
        'Laboratorium',
        'Perpustakaan',
        'Klinik',
        'Ruang Kuliah',
        'Penunjang',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'location',
        'capacity',
        'description',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'capacity' => 'integer',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorageService::url($this->image_path);
    }
}
