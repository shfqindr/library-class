<?php

// ============================================
// FILE: database/seeders/DatabaseSeeder.php
// ============================================
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed Faculties
        $faculties = [
            ['name' => 'Fakultas Teknik', 'code' => 'FT'],
            ['name' => 'Fakultas Ekonomi dan Bisnis', 'code' => 'FEB'],
            ['name' => 'Fakultas Ilmu Sosial dan Politik', 'code' => 'FISIP'],
            ['name' => 'Fakultas Kedokteran', 'code' => 'FK'],
            ['name' => 'Fakultas Hukum', 'code' => 'FH'],
            ['name' => 'Fakultas Ilmu Komputer', 'code' => 'FIK'],
            ['name' => 'Fakultas Pertanian', 'code' => 'FP'],
            ['name' => 'Fakultas Arsitektur dan Desain', 'code' => 'FAD'],
        ];

        foreach ($faculties as $faculty) {
            Faculty::create($faculty);
        }

        // 2. Seed Admin Perpustakaan
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@perpus.ac.id',
            'password' => Hash::make('password'), // Ganti di production!
            'role' => 'perpus',
            'faculty_id' => null,
        ]);

        // 3. Seed Admin Fakultas untuk setiap fakultas
        $facultyRecords = Faculty::all();
        
        foreach ($facultyRecords as $faculty) {
            User::create([
                'name' => 'Admin ' . $faculty->name,
                'email' => strtolower($faculty->code) . '@fakultas.ac.id',
                'password' => Hash::make('password'), // Ganti di production!
                'role' => 'fakultas',
                'faculty_id' => $faculty->id,
            ]);
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('');
        $this->command->info('📧 Login Credentials:');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('Admin Perpus:');
        $this->command->info('  Email: admin@perpus.ac.id');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('Admin Fakultas (contoh):');
        $this->command->info('  Email: ft@fakultas.ac.id');
        $this->command->info('  Email: feb@fakultas.ac.id');
        $this->command->info('  Password: password (untuk semua)');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->call(ClassSessionSeeder::class);

    }
}