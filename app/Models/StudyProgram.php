<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'degree',
        'accreditation',
        'graduate_title',
        'duration_semesters',
        'summary',
        'description',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'duration_semesters' => 'integer',
        ];
    }

    public function practiceSites(): HasMany
    {
        return $this->hasMany(PracticeSite::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorageService::url($this->image_path);
    }
}
