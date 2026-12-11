<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            'Andi Pratama',
            'Siti Nurhaliza',
            'Budi Santoso',
            'Dewi Lestari',
            'Rizky Ramadhan',
            'Putri Anggraini',
            'Fajar Nugroho',
            'Nadia Safitri',
        ];

        foreach ($members as $name) {
            Member::firstOrCreate(['name' => $name]);
        }
    }
}