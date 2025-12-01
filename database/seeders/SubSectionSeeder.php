<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      //Section {About As}
          DB::table('subsections')->insert([
            'section_id'=> 1,
            'subsection_title'=> 'VisionMission'
         ]);

          DB::table('subsections')->insert([
            'section_id'=> 1,
            'subsection_title'=> 'HR'
         ]);

         DB::table('subsections')->insert([
            'section_id'=> 1,
            'subsection_title'=> 'Activities'
         ]);

         DB::table('subsections')->insert([
            'section_id'=> 1,
            'subsection_title'=> 'SocialResponsibility'
         ]);

         //Section {Customer Service}
         DB::table('subsections')->insert([
            'section_id'=> 2,
            'subsection_title'=> 'FAQS'
         ]);
     
         DB::table('subsections')->insert([
            'section_id'=> 2,
            'subsection_title'=> 'CustomerServiceCenters'
         ]);

         DB::table('subsections')->insert([
            'section_id'=> 2,
            'subsection_title'=> 'ImportantNumbers'
         ]);

         //Section {Media Center}
         DB::table('subsections')->insert([
            'section_id'=> 3,
            'subsection_title'=> 'PressReleases'
         ]);

         DB::table('subsections')->insert([
            'section_id'=> 3,
            'subsection_title'=> 'MediaInterviews'
         ]);
    }
}
