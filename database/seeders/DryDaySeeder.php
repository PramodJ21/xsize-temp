<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DryDaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $year = 2025; // Change the year if needed
        $dryDays = [
            ['eventName' => 'New Year\'s Day', 'eventDate' => "$year-01-01"],
            ['eventName' => 'Republic Day', 'eventDate' => "$year-01-26"],
            ['eventName' => 'Valentine\'s Day', 'eventDate' => "$year-02-14"],
            ['eventName' => 'Holi', 'eventDate' => "$year-03-25"],
            ['eventName' => 'Good Friday', 'eventDate' => "$year-04-18"],
            ['eventName' => 'Eid-ul-Fitr', 'eventDate' => "$year-04-21"],
            ['eventName' => 'May Day', 'eventDate' => "$year-05-01"],
            ['eventName' => 'Independence Day', 'eventDate' => "$year-08-15"],
            ['eventName' => 'Ganesh Chaturthi', 'eventDate' => "$year-09-09"],
            ['eventName' => 'Gandhi Jayanti', 'eventDate' => "$year-10-02"],
            ['eventName' => 'Diwali', 'eventDate' => "$year-11-01"],
            ['eventName' => 'Christmas', 'eventDate' => "$year-12-25"],
        ];

        // Prepare final data with timestamps and modifyBy
        $insertData = [];
        foreach ($dryDays as $day) {
            $insertData[] = [
                'eventName' => $day['eventName'],
                'eventDate' => $day['eventDate'],
                'isVisible' => 1,
                'modifyBy' => 1, // Change as needed
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('dry_day')->insert($insertData);
    }
}
