<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeSite extends Model
{
    use HasUniqueSlug;

    public const FACILITY_TYPES = [
        'Rumah Sakit',
        'Puskesmas',
        'Klinik',
        'Apotek',
        'Laboratorium',
    ];

    protected $fillable = [
        'study_program_id',
        'name',
        'slug',
        'facility_type',
        'accreditation_level',
        'city',
        'address',
        'student_capacity',
        'mou_number',
        'mou_valid_until',
        'clinical_units',
        'contact_person',
        'description',
        'image_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'student_capacity' => 'integer',
            'mou_valid_until' => 'date',
        ];
    }

    public function studyProgram(): BelongsTo
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaStorageService::url($this->image_path);
    }

    public function getClinicalUnitsArrayAttribute(): array
    {
        if (! $this->clinical_units) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->clinical_units))));
    }
}
