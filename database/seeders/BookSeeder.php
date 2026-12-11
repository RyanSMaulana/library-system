<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['Pemrograman Berbasis Objek', 'Ian', 2025, 5, 'Teknologi'],
            ['Pemrograman Web dengan Laravel', 'Budi Raharjo', 2023, 8, 'Teknologi'],
            ['Basis Data untuk Pemula', 'Rosa A. Shalahuddin', 2021, 6, 'Teknologi'],
            ['Analisis dan Perancangan Sistem Informasi', 'Jogiyanto HM', 2019, 4, 'Pendidikan'],
            ['Pengantar Statistika', 'Sudjana', 2018, 7, 'Pendidikan'],
            ['Laskar Pelangi', 'Andrea Hirata', 2005, 10, 'Fiksi'],
            ['Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 5, 'Fiksi'],
            ['Filosofi Teras', 'Henry Manampiring', 2018, 6, 'Fiksi'],
            ['Rich Dad Poor Dad', 'Robert T. Kiyosaki', 1997, 5, 'Bisnis'],
            ['Zero to One', 'Peter Thiel', 2014, 4, 'Bisnis'],
            ['Sejarah Indonesia Modern', 'M.C. Ricklefs', 2008, 3, 'Sejarah'],
            ['Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 2011, 6, 'Sejarah'],
        ];

        foreach ($books as [$title, $author, $year, $stock, $categoryName]) {
            $category = Category::where('name', $categoryName)->first();

            Book::firstOrCreate(
                ['title' => $title, 'author' => $author],
                [
                    'year' => $year,
                    'stock' => $stock,
                    'category_id' => $category?->id,
                ]
            );
        }
    }
}