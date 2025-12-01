<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      //SyrianTelecom
      //section_id =1
       DB::table('sections')->insert([
         'page_id'=>1,
         'section_title'=>'AboutUs',
         'isParent'=>1    
      ]);
      //section_id =2
       DB::table('sections')->insert([
            'page_id'=>1,
            'section_title'=>'CustomerServices',
            'isParent'=>1    
         ]);
         //section_id =3
         DB::table('sections')->insert([
            'page_id'=>1,
            'section_title'=>'MediaCenter',
            'isParent'=>1    
         ]);
         //Personal
         //section_id =4
         DB::table('sections')->insert([
            'page_id'=>2,
            'section_title'=>'FixedPhoneServices'
         ]);
         //section_id =5
         DB::table('sections')->insert([
            'page_id'=>2,
            'section_title'=>'FixedPhoneMinuteFees'
         ]);
    }
}
