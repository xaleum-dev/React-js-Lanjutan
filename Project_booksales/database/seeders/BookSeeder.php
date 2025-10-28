<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title' => 'Tasawuf Modern',
            'description' => 'Ajaran tasawuf dengan pendekatan rasional dan relevan dengan kehidupan modern',
            'price' => 100000,
            'stock' => 20,
            'cover_photo' => 'tasawuf_modern.jpg',
            'genre_id' => 1,
            'author_id' => 1,
        ]);

        Book::create([
            'title' => 'Tafsir Al Quran',
            'description' => 'Tafsir ini memberikan pemahaman mendalam terhadap ayat-ayat Al-Quran dengan pendekatan bahasa, konteks sosial, dan nilai-nilai universal. Ditulis dengan gaya modern yang mudah dipahami oleh masyarakat Indonesia.',
            'price' => 200000,
            'stock' => 40,
            'cover_photo' => 'tafsir.jpg',
            'genre_id' => 3,
            'author_id' => 3,
        ]);

        Book::create([
            'title' => 'Ayat Ayat Cinta',
            'description' => 'Novel yang menggabungkan kisah cinta, perjuangan, dan nilai keimanan. Mengisahkan perjalanan cinta seorang mahasiswa Indonesia di Mesir yang diuji dengan berbagai cobaan spiritual dan emosional.',
            'price' => 98000,
            'stock' => 20,
            'cover_photo' => 'ayat_cinta.jpg',
            'genre_id' => 4,
            'author_id' => 3,
        ]);

        Book::create([
            'title' => 'Assalamualaikum Beijing',
            'description' => 'Kisah tentang cinta, pengorbanan, dan keteguhan iman seorang wanita Muslimah yang menemukan makna cinta sejati melalui ujian hidup. Menginspirasi pembaca untuk tetap berpegang pada nilai Islam dalam setiap perjalanan hidup.',
            'price' => 79000,
            'stock' => 50,
            'cover_photo' => 'salam_beijing.jpg',
            'genre_id' => 6,
            'author_id' => 5,
        ]);

        Book::create([
            'title' => 'Ketika Cinta Bertasbih',
            'description' => 'Novel Ketika Cinta Bertasbih menceritakan kisah Azzam, seorang mahasiswa Indonesia di Universitas Al-Azhar, Kairo, yang berjuang mencari rezeki halal sambil menuntut ilmu dan menanti jodoh terbaik. Cerita ini menggabungkan nilai-nilai cinta, kesabaran, kerja keras, dan keimanan, dengan latar budaya Mesir dan nuansa spiritual Islam yang kuat.',
            'price' => 100000,
            'stock' => 20,
            'cover_photo' => 'ketika_cinta_bertasbih.jpg',
            'genre_id' => 4,
            'author_id' => 3,
        ]);
    }
}
