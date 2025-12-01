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
        Schema::create('job_applications', function (Blueprint $table) {
        $table->id();
        
        $table->foreignId('job_announcement_id')->constrained()->onDelete('cascade');

        // بيانات شخصية
        $table->string('full_name');
        $table->string('national_id');
        $table->string('email');
        $table->string('phone');
        $table->string('address');
        $table->string('nationality');
        $table->string('fixed_line')->nullable();
        $table->enum('family_status',[
            'single',
            'married',
            'Engaged',
            'Other'
            ])->nullable();

        $table->string('place_of_birth')->nullable();
        $table->date('date_of_birth')->nullable();

        // مؤهل علمي
        $table->json('academic_qualification')->nullable();
         //{["specialization": "" , "date_enrollment": "" , "date_graduation": "", "academic_certificate":"" ,"school_college_university": "", "place": "" ]}
        
        // مهارات
        $table->json('skills')->nullable(); //[{"english_level": "", "computer_skills": "", "additional_skills": ""}]
        
        // خبرات عملية
        $table->json('work_experience')->nullable(); //[{"job_title": "", "company": "", "department": "", "from_time": "", "end_time": "", }]


        // دورات تدريبية
        $table->json('trainings')->nullable(); // [{"title": "", "duration": "", "organization": "" ,"date_of_training": "", "department": ""}]

        
        $table->text('articles')->nullable();

        $table->text('activities')->nullable();

        $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
