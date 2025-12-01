<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('pages')->insert([
                'page_title'=> 'SyrianTelecom', 
         ]);

          DB::table('pages')->insert([
                'page_title'=>'Personal',
         ]);

         DB::table('pages')->insert([
                'page_title'=>'Business',
         ]);

         DB::table('pages')->insert([
                'page_title'=>'CitizenServiceCenter',
         ]);
    }
}
