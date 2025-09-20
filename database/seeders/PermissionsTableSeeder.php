<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [





            // 'page.Global Item List',
            'page.My Item List',
            'page.Purchase',
            'page.Sale',
            'page.Bill',
            'page.Bulk TP Uploads',
            'page.Bulk Sale Uploads',
            // 'page.changeCompany',
            // 'page.manageUsers',
            // 'page.manageRoles',
            // 'page.managePermissions',
            // 'page.settings',

            // Reports
            'report.FLR-3A',
            'report.FLR-3 (Chatai)',
            'report.FLR-4',
            'report.FLR-5',
            'report.FLR-6',
            'report.TP Analysis',
            'report.Retail Sale (Bulk Ltr)',
            'report.Daily Sale (Bulk Ltr)',
            'report.Daily Sale',
            'report.Purchase & Sale',
            'report.Country Liquor (Brand)',
            'report.Country Liquor (Chatai)',
            'report.Country Liquor (TP Analysis)',
            'report.Country Liquor (Statement)',

            // 'report.Dry Days',
            'report.Invoice',
            'report.SCM Code',
            'report.Opening Stock Excel',
            'report.Sales Excel',
            'report.SCM Credential',
            'report.Country Opening Stock',
            'report.Country Sales Excel',
            // 'report.TP Upload',
            // 'report.Daily Sale Upload',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'admin'
            ]);
        }
    }
}
