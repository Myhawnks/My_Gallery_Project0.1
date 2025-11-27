<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Resident;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'id' => 1,
            'name' => 'Admin My_Gallery',
            'email' => 'admin@gmail.com',
            'password' => 'myhawnk',
            'status' => 'approved',
            'role_id' => '1', // = 'admin'
        ]);

        User::create([
            'id' => 2,
            'name' => 'Siswa 1',
            'email' => 'siswa01@gmail.com',
            'password' => 'myhawnk akun user',
            'status' => 'approved',
            'role_id' => '2',  // = 'user'
        ]);

        Resident::create([
            'user_id' => 2,
            'nisn' => '1234567891234567',
            'name' => 'myhawnk',
            'gender' => 'male',
            'birth_date' => '2007-01-24',
            'birth_place' => 'Bogor',
            'address' => 'Jl. Merdeka No. 1, Bogor',
        ]);
    }
}
