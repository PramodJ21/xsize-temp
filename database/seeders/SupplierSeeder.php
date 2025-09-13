<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                "Supp_Name" => "Direct",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Morgan Baverages Pvt Ltd",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Brewcrafts Micro Brewing Pvt Ltd",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Wildcraft Beerage Pvt Ltd",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Chenab Impex Pvt Ltd",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Radhya Enterprises",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Rajasthan Liqours Ltd",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Divya Alcobev Pvt Ltd",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Laxmi Distributors & Traders Llp",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Yavasura Brews Llp",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Joseph Lawrence Distributors",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Pacieic Liq",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Shree Gajanan Traders",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Shree",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Chander Agencies",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Gateway Brewing Co Llp",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "M/s World Spice",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Nanak Distributors",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Global Beverages Group Llp",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "Jaya Trading",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ],
            [
                "Supp_Name" => "K A Traders",
                "Company" => null,
                "Added_On" => "2024-01-27",
                "Is_Visible" => "Y",
                "Active" => "Y"
            ]
        ];

        $insertData = [];
        foreach ($suppliers as $s) {
            $insertData[] = [
                'name' => $s['Supp_Name'],
                'company' => $s['Company'],
                'isVisible' => $s['Is_Visible'] === 'Y' ? 1 : 0,
                'isActive' => $s['Active'] === 'Y' ? 1 : 0,
                'created_at' => Carbon::parse($s['Added_On']),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('mst_supplier')->insert($insertData);
    }
}
