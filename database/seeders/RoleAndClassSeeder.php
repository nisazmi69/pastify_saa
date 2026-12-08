<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class RoleAndClassSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'guru']);
        Role::firstOrCreate(['name' => 'siswa']);

        SchoolClass::firstOrCreate(
            ['name' => 'XI-1'],
            ['academic_year' => '2026/2027']
        );

        SchoolClass::firstOrCreate(
            ['name' => 'XI-2'],
            ['academic_year' => '2026/2027']
        );
    }
}
