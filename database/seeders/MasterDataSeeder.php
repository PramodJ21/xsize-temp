<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Cases;
use App\Models\Quality;
use App\Models\Type;
use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['typeName' => 'Spirits'],
            ['typeName' => 'Wines'],
            ['typeName' => 'Fermented Liquors'],
            ['typeName' => 'Mild Liquors'],
            ['typeName' => 'Country Liquors'],
        ];

        foreach ($types as $typeData) {
            Type::create($typeData);
        }

        $typesMap = Type::pluck('typeId', 'typeName');

        $brands = [
            ['brandName' => 'White', 'typeName' => 'Wines'],
            ['brandName' => 'Red', 'typeName' => 'Wines'],
            ['brandName' => 'Rose', 'typeName' => 'Wines'],
            ['brandName' => 'Champion', 'typeName' => 'Wines'],
            ['brandName' => 'Rum', 'typeName' => 'Spirits'],
            ['brandName' => 'Tequila', 'typeName' => 'Spirits'],
            ['brandName' => 'Brandy', 'typeName' => 'Spirits'],
            ['brandName' => 'Vodka', 'typeName' => 'Spirits'],
            ['brandName' => 'Gin', 'typeName' => 'Spirits'],
            ['brandName' => 'Liquer', 'typeName' => 'Spirits'],
            ['brandName' => 'Whisky', 'typeName' => 'Spirits'],
            ['brandName' => 'Strong Beer', 'typeName' => 'Fermented Liquors'],
            ['brandName' => 'Mild Beer', 'typeName' => 'Mild Liquors'],
            ['brandName' => 'Country Liquer', 'typeName' => 'Country Liquors'],
        ];

        foreach ($brands as $brand) {
            Brand::create([
                'brandName' => $brand['brandName'],
                'typeId' => $typesMap[$brand['typeName']],
            ]);
        }

        $units = ['Peg', 'Bottle', 'Millilitre', 'Glass'];

        foreach ($units as $unitName) {
            Unit::create(['unitName' => $unitName]);
        }

        $case = ['CAN'];
        foreach ($case as $c) {
            Cases::create(['caseName' => $c]);
        }

        $qualities = ['Imported', 'Indian'];

        foreach ($qualities as $quality) {
            Quality::create(['qualityName' => $quality]);
        }

    }
}
