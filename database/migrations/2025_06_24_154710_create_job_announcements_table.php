<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('job_announcements', function (Blueprint $table) {
        $table->id();
        $table->json('title')->nullable();
        $table->json('description')->nullable();
        $table->enum('governorate', [
            'Damascus',
            'RifDimashq',
            'Aleppo',
            'Homs',
            'Hama',
            'Latakia',
            'Tartus',
            'Idlib',
            'Raqqa',
            'DeirEzzor',
            'AlHasakah',
            'Daraa',
            'Quneitra',
            'Assuwayda',
            ])->nullable();
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->boolean('status');
        $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_announcements');
    }
};
