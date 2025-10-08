<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NationalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nationalities')->insert([
            [
                'country' => 'Indonesia',
                'countryCode' => '+62',
                'flagCode' => 'id',
                'isActive' => true
            ],
            [
                'country' => 'Switzerland',
                'countryCode' => '+41',
                'flagCode' => 'ch',
                'isActive' => true
            ],
            [
                'country' => 'United Kingdom',
                'countryCode' => '+44',
                'flagCode' => 'gb',
                'isActive' => true
            ],
            [
                'country' => 'France',
                'countryCode' => '+33',
                'flagCode' => 'fr',
                'isActive' => true
            ],
            [
                'country' => 'Germany',
                'countryCode' => '+49',
                'flagCode' => 'de',
                'isActive' => true
            ],
            [
                'country' => 'United States',
                'countryCode' => '+1',
                'flagCode' => 'us',
                'isActive' => true
            ]
        ]);
    }
}
