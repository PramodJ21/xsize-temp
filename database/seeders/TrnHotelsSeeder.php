<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TrnHotelsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('trn_hotels')->insert([
            [
                'adminId' => 2,
                'hotelName' => 'Lazy Hotel',
                'address' => 'SHANTI SADAN, M P ROAD, MULUND(W) MUMBAI',
                'type' => 'Bar & Restorant',
                'licenceNo' => 'FL-II-001',
                'countryLicenceNo' => 'CL/FL/TOD-III-356',
                'scmUsername' => 'ABC',
                'scmPassword' => '1234',
                'isVisible' => 1,
                'isActive' => 1,
                'addedBy' => 1,
                'modifyBy' => null,
                'created_at' => Carbon::parse('2023-11-07 16:04'),
                'updated_at' => Carbon::now(),
            ],
            [
                'adminId' => 3,
                'hotelName' => 'FLIP BAR & KITCHEN',
                'address' => 'JANI COMPOUND, OPP SHATABDI HOSPITAL, W T PATIL MA...',
                'type' => 'Bar & Restorant',
                'licenceNo' => 'FL-III-002',
                'countryLicenceNo' => '',
                'scmUsername' => 'ABC',
                'scmPassword' => '1234',
                'isVisible' => 1,
                'isActive' => 1,
                'addedBy' => 1,
                'modifyBy' => null,
                'created_at' => Carbon::parse('2024-04-09 11:26'),
                'updated_at' => Carbon::now(),
            ],
            [
                'adminId' => 3,
                'hotelName' => 'LAKE VIEW DEVELOPERS',
                'address' => 'BLDG 7, SECTOR-V, CENTRAL HIRANANDANI GARDENS, MUM...',
                'type' => 'Bar & Restorant',
                'licenceNo' => 'FL-III-003',
                'countryLicenceNo' => '',
                'scmUsername' => 'ABC',
                'scmPassword' => '1234',
                'isVisible' => 1,
                'isActive' => 1,
                'addedBy' => 1,
                'modifyBy' => null,
                'created_at' => Carbon::parse('2024-04-09 11:31'),
                'updated_at' => Carbon::now(),
            ],
            [
                'adminId' => 2,
                'hotelName' => 'RATHOD BEER & WINE SHOP',
                'address' => '198, DR. AMBEDKAR NAGAR, SHADU TL VASWANI ROAD, CU...',
                'type' => 'Beer Shop',
                'licenceNo' => 'FL-BR-II-01',
                'countryLicenceNo' => '',
                'scmUsername' => 'ABC',
                'scmPassword' => '1234',
                'isVisible' => 1,
                'isActive' => 1,
                'addedBy' => 1,
                'modifyBy' => null,
                'created_at' => Carbon::parse('2024-04-10 13:43'),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
