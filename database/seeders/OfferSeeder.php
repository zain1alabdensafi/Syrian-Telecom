<?php

namespace Database\Seeders;

use App\Models\Offer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OfferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Offer::create([
            'service_id'=>9,
            'name_offer'=>[
                'en'=>'شحن باقة 50 غيغا',
                'ar'=>'Package recharge 50 G'
            ],
            'type_offer'=>'Internet',
            'description'=>[
                'en'=>'The Syrian Telecommunications Company is pleased to announce its offer to our valued customers: Recharge the 50 GB internet package and get a 33% discount.',
                'ar'=>'يسر الشركة السورية للاتصالات أن تعلن عن عرضها لزبائننا الكرام اشحن باقة الانترنت ٥٠ غيغا واحصل على حسم 33%'
            ],
            'valid_until'=>'2025-08-15',
            'price'=>'10000'
        ]);

        Offer::create([
            'service_id'=>1,
            'name_offer'=>[
                'en'=>'رفع السرعة من 1 إلى 2 ميغابت ',
                'ar'=>'Increase speed from 1 to 2 Mbps'
            ],
            'type_offer'=>'Internet',
            'description'=>[
                'en'=>'The Syrian Telecommunications Company is pleased to announce its offer to our valued customers: Increase the internet speed to 2 megabytes and benefit from a 35% discount.',
                'ar'=>'يسر الشركة السورية للاتصالات أن تعلن عن عرضها لزبائننا الكرام ارفع سرعة الانترنت الى 2 ميغا واستفد من حسم 35%'
            ],
            'valid_until'=>'2025-09-15',
            'price'=>'15000'
        ]);

          Offer::create([
            'name_offer'=>[
                'en'=>'شراء خط هاتف',
                'ar'=>'Buy a phone line'
            ],
            'type_offer'=>'FixedLinePhone',
            'description'=>[
                'en'=>'The Syrian Telecommunications Company is pleased to announce its offer to our valued customers: Subscribe to the landline service and get a 25% discount.',
                'ar'=>'يسر الشركة السورية للاتصالات أن تعلن عن عرضها لزبائننا الكرام اشترك بخدمة الهاتف الأرضي واحصل على حسم 11%'
            ],
            'valid_until'=>'2025-12-15',
            'price'=>'20000'
        ]);
    }
}
