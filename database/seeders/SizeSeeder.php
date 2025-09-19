<?php

namespace Database\Seeders;

use App\Models\Cases;
use App\Models\Size;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sizes = [
            ['sizeML' => '30'],
            ['sizeML' => '50'],
            ['sizeML' => '60'],
            ['sizeML' => '90'],
            ['sizeML' => '100'],
            ['sizeML' => '120'],
            ['sizeML' => '125'],
            ['sizeML' => '150'],
            ['sizeML' => '170'],
            ['sizeML' => '180'],
            ['sizeML' => '187'],
            ['sizeML' => '200'],
            ['sizeML' => '250'],
            ['sizeML' => '275'],
            ['sizeML' => '300'],
            ['sizeML' => '330'],
            ['sizeML' => '340'],
            ['sizeML' => '350'],
            ['sizeML' => '355'],
            ['sizeML' => '360'],
            ['sizeML' => '375'],
            ['sizeML' => '440'],
            ['sizeML' => '500'],
            ['sizeML' => '650'],
            ['sizeML' => '700'],
            ['sizeML' => '720'],
            ['sizeML' => '750'],
            ['sizeML' => '1000'],
            ['sizeML' => '1500'],
            ['sizeML' => '1750'],
            ['sizeML' => '1800'],
            ['sizeML' => '2000'],
            ['sizeML' => '3000'],
            ['sizeML' => '4500'],
            ['sizeML' => '5000'],
            ['sizeML' => '6000'],
            ['sizeML' => '9000'],
            ['sizeML' => '10000'],
            ['sizeML' => '15000'],
            ['sizeML' => '20000'],
            ['sizeML' => '25000'],
            ['sizeML' => '30000'],
            ['sizeML' => '50000'],
            ['sizeML' => '900'],
            ['sizeML' => '280'],
            ['sizeML' => '325'],
        ];
        Size::insert($sizes);


        $case = [
            ['caseName' => 'CAN'],
            ['caseName' => 'PET'],
            ['caseName' => '24'],
            ['caseName' => '96'],
        ];
        Cases::insert($case);
    }
}
