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
        Schema::create('public_complaints', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['Administrative']);
            $table->string('full_name');
            $table->string('email');
            $table->string('email_confirmation');
            $table->enum('branch',[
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
            'Assuwayda'
        ]);
            $table->enum('center',[
            'InformationTechnologyManagement',
            'HumanResourcesManagement',
            'CommercialManagement',
            'TechnicalManagement',
            'FinancialManagement',
            'CorporateAffairsManager',
            ]);
            $table->string('phone');
            $table->date('last_complaint_date')->nullable();
            $table->string('complaint_for')->nullable();
            $table->enum('status',['waiting','in_progress','resolved'])->default('waiting');
            $table->text('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('public_complaints');
    }
};
