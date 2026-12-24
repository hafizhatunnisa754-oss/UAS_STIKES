<?php

namespace App\Models;

use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Model;

class InstitutionSetting extends Model
{
    protected $fillable = [
        'institution_name',
        'tagline',
        'chairperson_name',
        'chairperson_title',
        'chairperson_message',
        'chairperson_photo',
        'vision',
        'mission',
        'history',
        'address',
        'phone',
        'email',
    ];

    public function getChairpersonPhotoUrlAttribute(): ?string
    {
        return MediaStorageService::url($this->chairperson_photo);
    }

    public function getMissionListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->mission))));
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'institution_name' => 'STIKES Cakrawala Medika',
            'tagline' => 'Mencetak Tenaga Kesehatan Unggul, Humanis, dan Berdaya Saing Klinis',
            'chairperson_name' => 'Dr. dr. Hendra Wijaya, M.Kes.',
            'chairperson_title' => 'Ketua STIKES Cakrawala Medika',
            'chairperson_message' => 'Selamat datang di portal resmi Sekolah Tinggi Ilmu Kesehatan Cakrawala Medika.',
            'vision' => 'Menjadi Sekolah Tinggi Ilmu Kesehatan unggul dan terkemuka dalam menghasilkan tenaga kesehatan profesional dan humanis.',
            'mission' => "Menyelenggarakan pendidikan tinggi kesehatan berbasis kompetensi klinis.\nMengembangkan penelitian terapan di bidang kesehatan.\nMelaksanakan pengabdian kepada masyarakat yang berdampak nyata.",
            'history' => 'STIKES Cakrawala Medika berdiri untuk menjawab kebutuhan tenaga kesehatan profesional di Kalimantan dan Indonesia.',
            'address' => 'Jl. Cakrawala Husada No. 48, Banjarmasin, Kalimantan Selatan 70123',
            'phone' => '(0511) 3254-890',
            'email' => 'info@stikescakrawalamedika.ac.id',
        ]);
    }
}
