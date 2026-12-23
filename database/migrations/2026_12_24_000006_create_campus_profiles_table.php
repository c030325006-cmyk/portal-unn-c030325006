<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campus_profiles', function (Blueprint $table): void {
            $table->id();
            $table->string('section', 40)->index();
            $table->string('key_name', 80)->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('content')->nullable();
            $table->string('person_name', 150)->nullable();
            $table->string('person_role', 150)->nullable();
            $table->string('image_path')->nullable();
            $table->string('button_text', 80)->nullable();
            $table->string('button_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campus_profiles');
    }
};
