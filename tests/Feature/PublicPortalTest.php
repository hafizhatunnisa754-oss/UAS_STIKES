<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_are_accessible_without_login(): void
    {
        $this->get('/')->assertOk()->assertSee('STIKES Cakrawala Medika');
        $this->get('/profil')->assertOk()->assertSee('Visi Institusi');
        $this->get('/program-studi')->assertOk()->assertSee('S1 Ilmu Keperawatan');
        $this->get('/lahan-praktik')->assertOk()->assertSee('RSUD Ulin Banjarmasin');
        $this->get('/fasilitas')->assertOk()->assertSee('OSCE Center Terpadu');
        $this->get('/berita')->assertOk()->assertSee('Berita Kampus');
        $this->get('/pengumuman')->assertOk()->assertSee('Pengumuman Akademik');
    }

    public function test_practice_sites_can_be_filtered_by_study_program_and_keyword(): void
    {
        $response = $this->get('/lahan-praktik?prodi=d3-kebidanan');

        $response->assertOk()
            ->assertSee('RSIA Annisa Banjarmasin')
            ->assertDontSee('Labkesda');

        $searchResponse = $this->get('/lahan-praktik?q=Labkesda');

        $searchResponse->assertOk()
            ->assertSee('Laboratorium Kesehatan Daerah (Labkesda) Kalsel')
            ->assertDontSee('RSIA Annisa Banjarmasin');
    }

    public function test_public_detail_pages_resolve_via_unique_slug(): void
    {
        $this->get('/program-studi/s1-ilmu-keperawatan')
            ->assertOk()
            ->assertSee('RSUD Ulin Banjarmasin');

        $this->get('/lahan-praktik/rsud-ulin-banjarmasin')
            ->assertOk()
            ->assertSee('MOU/STIKES-CM/RSUD-ULIN/014/2025');

        $this->get('/berita/perluasan-mou-lahan-praktik-klinik-empat-rumah-sakit')
            ->assertOk()
            ->assertSee('STIKES Cakrawala Medika');

        $this->get('/pengumuman/pendaftaran-rotasi-praktik-klinik-semester-genap')
            ->assertOk()
            ->assertSee('OSCE internal');
    }
}
