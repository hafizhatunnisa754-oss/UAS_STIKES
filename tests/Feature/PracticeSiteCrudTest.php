<?php

namespace Tests\Feature;

use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PracticeSiteCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_editor_can_create_update_and_delete_practice_site_with_unique_slug(): void
    {
        $editor = User::where('role', 'editor')->firstOrFail();
        $program = StudyProgram::firstOrFail();

        $this->actingAs($editor)
            ->post('/admin/practice-sites', [
                'study_program_id' => $program->id,
                'name' => 'RSUD Ulin Banjarmasin',
                'facility_type' => 'Rumah Sakit',
                'accreditation_level' => 'Tipe A / Paripurna',
                'city' => 'Banjarmasin',
                'address' => 'Jl. Ahmad Yani Km 2.5',
                'student_capacity' => 25,
                'mou_number' => 'MOU/TEST/001',
                'mou_valid_until' => '2029-12-31',
                'clinical_units' => 'IGD, ICU',
                'contact_person' => 'Ns. Uji Coba',
                'description' => 'Lahan praktik klinik tambahan untuk pengujian.',
                'is_active' => 1,
            ])
            ->assertRedirect('/admin/practice-sites');

        $created = PracticeSite::where('mou_number', 'MOU/TEST/001')->firstOrFail();
        $this->assertNotEquals('rsud-ulin-banjarmasin', $created->slug);
        $this->assertStringStartsWith('rsud-ulin-banjarmasin-', $created->slug);

        $this->actingAs($editor)
            ->put("/admin/practice-sites/{$created->id}", [
                'study_program_id' => $program->id,
                'name' => 'RSUD Baru Terverifikasi',
                'facility_type' => 'Rumah Sakit',
                'accreditation_level' => 'Tipe B',
                'city' => 'Banjarbaru',
                'address' => 'Jl. Trikora No. 1',
                'student_capacity' => 30,
                'mou_number' => 'MOU/TEST/001',
                'mou_valid_until' => '2029-12-31',
                'clinical_units' => 'IGD, Rawat Inap',
                'contact_person' => 'Ns. Uji Coba',
                'description' => 'Deskripsi diperbarui.',
                'is_active' => 1,
            ])
            ->assertRedirect('/admin/practice-sites');

        $this->assertDatabaseHas('practice_sites', [
            'id' => $created->id,
            'name' => 'RSUD Baru Terverifikasi',
            'slug' => 'rsud-baru-terverifikasi',
            'student_capacity' => 30,
        ]);

        $this->actingAs($editor)
            ->delete("/admin/practice-sites/{$created->id}")
            ->assertRedirect('/admin/practice-sites');

        $this->assertDatabaseMissing('practice_sites', ['id' => $created->id]);
    }

    public function test_practice_site_store_requires_valid_server_side_input(): void
    {
        $editor = User::where('role', 'editor')->firstOrFail();

        $this->actingAs($editor)
            ->post('/admin/practice-sites', [
                'name' => '',
                'facility_type' => 'Tipe Tidak Valid',
                'student_capacity' => 0,
            ])
            ->assertSessionHasErrors([
                'study_program_id',
                'name',
                'facility_type',
                'city',
                'address',
                'student_capacity',
                'description',
            ]);
    }
}
