<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('degree_level', 15)->index();
            $table->string('faculty', 120)->index();
            $table->string('accreditation', 40)->default('Unggul');
            $table->string('head_of_program', 150)->nullable();
            $table->unsignedInteger('quota')->nullable();
            $table->text('description');
            $table->text('career_prospects')->nullable();
            $table->string('image_path')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
