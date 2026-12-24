<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\News;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialContentCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_editor_can_manage_news_and_generate_unique_slugs(): void
    {
        $editor = User::where('role', 'editor')->firstOrFail();

        $payload = [
            'title' => 'Seminar Nasional Kesehatan Ibu dan Anak',
            'category' => 'Akademik',
            'excerpt' => 'Seminar nasional membahas inovasi pelayanan kesehatan ibu dan anak.',
            'content' => 'Isi lengkap berita seminar nasional STIKES Cakrawala Medika.',
            'status' => 'published',
        ];

        $this->actingAs($editor)->post('/admin/news', $payload)->assertRedirect('/admin/news');
        $this->actingAs($editor)->post('/admin/news', $payload)->assertRedirect('/admin/news');

        $slugs = News::where('title', $payload['title'])->pluck('slug')->all();
        $this->assertCount(2, $slugs);
        $this->assertContains('seminar-nasional-kesehatan-ibu-dan-anak', $slugs);
        $this->assertContains('seminar-nasional-kesehatan-ibu-dan-anak-2', $slugs);
    }

    public function test_editor_can_create_and_delete_announcements(): void
    {
        $editor = User::where('role', 'editor')->firstOrFail();

        $this->actingAs($editor)
            ->post('/admin/announcements', [
                'title' => 'Jadwal Yudisium Semester Genap',
                'category' => 'Akademik',
                'content' => 'Yudisium dilaksanakan pada aula utama STIKES Cakrawala Medika.',
                'is_important' => 1,
                'is_published' => 1,
                'valid_until' => '2027-06-30',
            ])
            ->assertRedirect('/admin/announcements');

        $announcement = Announcement::where('title', 'Jadwal Yudisium Semester Genap')->firstOrFail();

        $this->get("/pengumuman/{$announcement->slug}")
            ->assertOk()
            ->assertSee('Jadwal Yudisium Semester Genap');

        $this->actingAs($editor)
            ->delete("/admin/announcements/{$announcement->id}")
            ->assertRedirect('/admin/announcements');

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }
}
