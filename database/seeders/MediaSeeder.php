<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Media;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        Media::create([
            'title' => 'Naruto',
            'type' => 'anime',
            'genre' => 'Action',
            'description' => 'Anime tentang perjalanan seorang ninja.',
            'image' => 'anime.jpg',
        ]);

        Media::create([
            'title' => 'One Piece',
            'type' => 'anime',
            'genre' => 'Adventure',
            'description' => 'Petualangan mencari harta karun One Piece.',
            'image' => 'anime.jpg',
        ]);

        Media::create([
            'title' => 'Solo Leveling',
            'type' => 'manga',
            'genre' => 'Fantasy',
            'description' => 'Kisah pemburu yang semakin kuat.',
            'image' => 'manga.jpg',
        ]);
    }
}
