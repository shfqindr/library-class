<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClassSession;

class ClassSessionSeeder extends Seeder
{
    public function run(): void
    {
        ClassSession::updateOrCreate(
            ['slug' => 'how_to_publish_journal'],
            [
                'name' => 'How To Publish Journal',
                'description' => 'Kelas publikasi jurnal ilmiah',
                'is_active' => true,
            ]
        );

        ClassSession::updateOrCreate(
            ['slug' => 'journal_search'],
            [
                'name' => 'Journal Search',
                'description' => 'Kelas pencarian artikel jurnal',
                'is_active' => true,
            ]
        );
    }
}
