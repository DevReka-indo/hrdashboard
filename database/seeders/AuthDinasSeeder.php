<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AuthDinasSeeder extends Seeder
{
    public function run(): void
    {
        // cek apakah sudah ada data PIN
        DB::table('auth_dinas')->truncate();

        DB::table('auth_dinas')->insert([
            ['pin' => '123456'],
            ['pin' => '252525'],
            ['pin' => '111111'],
            ['pin' => '222222'],
            ['pin' => '999999'],
        ]);
    }
}
