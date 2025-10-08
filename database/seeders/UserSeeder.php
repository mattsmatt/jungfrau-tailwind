<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'firstName' => 'Admin',
                'lastName' => '',
                'companyName' => '',
                'passportNumber' => '',
                'phoneNumber' => '',
                'email' => 'admin@mail.com',
                'password' => 'abCD1234',
                'role' => 'Administrator',
                'isActive' => true,
                'nationalityId' => '1',
            ]
        ]);
    }
}
