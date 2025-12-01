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
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('page_id')->constrained('pages')->onDelete('cascade');
            $table->enum('section_title', [
                'AboutUs',
                'Advertisments',
                'CustomerServices',
                'MediaCenter',
                'ElectronicServices',
                'FixedPhoneServices',
                'FixedPhoneMinuteFees',
                'LandlineFeatures',
                'InternetService',
                'ITServices',
                'BusinessFeatures',
                'LeasedCircuits',
                'OtherServices',
            ]);
            $table->boolean('isParent')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
