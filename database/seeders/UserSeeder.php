<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $guruRole = Role::where('name', 'guru')->firstOrFail();
        $siswaRole = Role::where('name', 'siswa')->firstOrFail();
        $kelasXi1 = SchoolClass::where('name', 'XI-1')->firstOrFail();

        User::create([
            'name' => 'Ibu Ratna Sari, S.Pd.',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('password'),
            'role_id' => $guruRole->id,
            'class_id' => null,
        ]);

        $siswaNames = [
            'Budi Santoso',
            'Siti Aminah',
            'Ahmad Fauzi',
            'Dewi Lestari',
            'Rizky Pratama',
        ];

        foreach ($siswaNames as $index => $name) {
            $number = $index + 1;
            User::create([
                'name' => $name,
                'email' => "siswa{$number}@gmail.com",
                'password' => Hash::make('password'),
                'role_id' => $siswaRole->id,
                'class_id' => $kelasXi1->id,
            ]);
        }
    }
}
