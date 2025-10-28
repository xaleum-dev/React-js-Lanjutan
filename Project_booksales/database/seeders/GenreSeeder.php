<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::create([
            'name' => 'Filsafat & Tasawuf Islam',
            'description' => 'Genre yang membahas pemikiran mendalam tentang makna hidup, hubungan manusia dengan Tuhan, serta perjalanan spiritual menuju kesempurnaan diri berdasarkan ajaran Islam.'
        ]);

        Genre::create([
            'name' => 'Tasawuf & Etika Islam',
            'description' => 'Fokus pada pembinaan akhlak dan pembersihan hati, mengajarkan cara mencapai ketenangan batin melalui nilai-nilai moral dan spiritual dalam Islam.'
        ]);

        Genre::create([
            'name' => 'Tafsir Al-Qur’an',
            'description' => 'Genre yang mengulas makna ayat-ayat Al-Qur’an secara mendalam, menjelaskan konteks, hikmah, dan penerapannya dalam kehidupan modern.'
        ]);

        Genre::create([
            'name' => 'Fiksi Religi',
            'description' => 'Cerita atau novel yang menggabungkan unsur naratif dengan nilai-nilai keislaman, bertujuan menginspirasi pembaca melalui kisah cinta, perjuangan, dan keimanan.'
        ]);

        Genre::create([
            'name' => 'Pemikiran Islam Kontemporer',
            'description' => 'Genre yang mengeksplorasi isu-isu modern seperti sosial, politik, dan budaya dari sudut pandang Islam, seringkali menekankan dialog antara tradisi dan modernitas.'
        ]);

        Genre::create([
            'name' => 'Fiksi Religi & Inspiratif',
            'description' => 'Genre yang menampilkan kisah nyata atau fiksi dengan pesan moral positif, menggugah semangat, dan memperkuat nilai-nilai Islam dalam kehidupan sehari-hari.'
        ]);
    }
}
