<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('posts')->insert([
            [
                'title' => 'Berita Pertama',
                'content' => 'Ini isi berita pertama',
                'published' => 'yes',
                'event_date' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Berita Kedua',
                'content' => 'Ini isi berita kedua',
                'published' => 'yes',
                'event_date' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}