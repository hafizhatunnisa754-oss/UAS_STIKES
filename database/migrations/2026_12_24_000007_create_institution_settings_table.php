<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institution_settings', function (Blueprint $table) {
            $table->id();
            $table->string('institution_name', 180);
            $table->string('tagline', 255);
            $table->string('chairperson_name', 150);
            $table->string('chairperson_title', 120);
            $table->longText('chairperson_message');
            $table->string('chairperson_photo')->nullable();
            $table->text('vision');
            $table->longText('mission');
            $table->longText('history');
            $table->text('address');
            $table->string('phone', 50);
            $table->string('email', 120);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_settings');
    }
};
