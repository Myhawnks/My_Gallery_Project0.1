<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Complaint;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Complaint::create([ 
            'resident_id' => 1,
            'title' => 'Aplikasi My Gallery',
            'content' => 'Aplikasi My Gallery sangat membantu dalam mengelola data siswa dan keluhan. Namun, ada beberapa fitur yang perlu ditingkatkan untuk pengalaman pengguna yang lebih baik.',
        ]); 
    }
}