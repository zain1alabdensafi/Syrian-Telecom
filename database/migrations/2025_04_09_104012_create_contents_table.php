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
        Schema::create('contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->foreignId('subsection_id')->nullable()->constrained('subsections')->nullOnDelete();
            $table->json('paragraph_title')->nullable(); // تغيير إلى json
            $table->json('location')->nullable(); // تغيير إلى json
            $table->json('country')->nullable();
            $table->json('capital')->nullable();
            $table->json('description')->nullable(); // تغيير إلى json
            $table->boolean('special')->nullable();
            $table->date('date')->nullable();
            $table->enum('branch', [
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
            $table->enum('type_number', ['ServiceNumbers', 'CountryCodes'])->nullable();
            $table->string('callingCodes')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable();
            $table->string('work_time')->nullable();
            $table->timestamps();

        $table->index('section_id');
        $table->index('subsection_id');
        $table->index('branch');
        $table->index('type_number');
        $table->index('special');
        $table->index('date');
        $table->index('phone_number');
        $table->index('email');
        $table->index('callingCodes');
        $table->index('work_time');

        // فهارس مركبة للاستعلامات الشائعة
        $table->index(['section_id', 'subsection_id']);
        $table->index(['type_number', 'section_id']);
        $table->index(['subsection_id', 'type_number']);
        $table->index(['section_id', 'branch', 'special']);
        $table->index(['subsection_id', 'date']);

        });
        
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contents');
    }
};
