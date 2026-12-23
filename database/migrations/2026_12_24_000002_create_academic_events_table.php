<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('academic_year', 20)->index();
            $table->string('semester', 20)->index();
            $table->string('category', 60)->index();
            $table->date('start_date')->index();
            $table->date('end_date');
            $table->string('location', 150)->nullable();
            $table->string('organizer', 150)->nullable();
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->boolean('is_highlight')->default(false);
            $table->boolean('is_published')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_events');
    }
};
