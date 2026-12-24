<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('category', 60)->default('Akademik');
            $table->longText('content');
            $table->boolean('is_important')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->date('valid_until')->nullable();
            $table->timestamps();

            $table->index(['is_published', 'is_important']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
