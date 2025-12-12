<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use App\Models\User;

class NewsSeeder extends Seeder
{
    public function run()
    {
        // 1. Pastikan User Admin ada
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'Admin Berita',
                'email' => 'terminal@test.com', // Email yang biasa kamu pakai login
                'password' => bcrypt('password123')
            ]);
        }

        // 2. Data Berita Baru (Gambar Portrait/Tegak)
        $berita = [
            [
                'title' => 'Coding di HP Semakin Mudah',
                'content' => 'Dengan teknologi cloud, coding sekarang bisa dilakukan di mana saja tanpa laptop berat.',
                // Gambar Orang pegang HP (Portrait)
                'image_url' => 'https://images.unsplash.com/photo-1555774698-0b77e0d5fac6?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'title' => 'Pemandangan Kota Jakarta Malam Ini',
                'content' => 'Langit jakarta terlihat cerah malam ini dengan gedung-gedung pencakar langit yang indah.',
                // Gambar Gedung (Portrait)
                'image_url' => 'https://www.tempo.co/hiburan/10-tempat-wisata-malam-jakarta-yang-asyik-dikunjungi-47609',
            ],
            [
                'title' => 'Olahraga Pagi Sangat Penting',
                'content' => 'Lari pagi dapat meningkatkan fokus dan kesehatan jantung Anda secara signifikan.',
                // Gambar Orang Lari (Portrait)
                'image_url' => 'https://www.traveloka.com/id-id/explore/activities/rekomendasi-olahraga-pagi-trp/314839',
            ],
            [
                'title' => 'Kuliner Nusantara: Sate Ayam',
                'content' => 'Sate ayam madura dengan bumbu kacang kental masih menjadi favorit wisatawan asing.',
                // Gambar Makanan (Portrait)
                'image_url' => 'https://cookpad.com/id/cari/sate%20madura%20daging%20paha',
            ],
        ];

        foreach ($berita as $item) {
            News::create([
                'title' => $item['title'],
                'content' => $item['content'],
                'image_url' => $item['image_url'],
                'user_id' => $user->id
            ]);
        }
    }
}