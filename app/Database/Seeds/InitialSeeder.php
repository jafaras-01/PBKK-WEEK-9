<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use App\Models\BookModel;
use App\Models\CategoryModel;
use App\Models\LoanModel;
use App\Models\UserModel;
use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run(): void
    {
        $users = new UserModel();
        foreach ([
            ['admin', 'Administrator Perpustakaan', 'admin123', 'admin'],
            ['budi',  'Budi Santoso',               'user12345', 'member'],
            ['siti',  'Siti Rahmawati',             'user12345', 'member'],
        ] as [$username, $name, $password, $role]) {
            $users->insert(['username' => $username, 'full_name' => $name, 'password' => $password, 'role' => $role]);
        }

        $categories = new CategoryModel();
        $catIds     = [];
        foreach (['Teknologi', 'Sains', 'Sastra', 'Bisnis', 'Sejarah'] as $name) {
            $catIds[$name] = $categories->insert(['name' => $name]);
        }

        // Data contoh (ISBN dummy untuk keperluan demo).
        $books = [
            ['Teknologi', 'Clean Code',                         'Robert C. Martin',   'Prentice Hall',  2008, 5],
            ['Teknologi', 'The Pragmatic Programmer',           'Andrew Hunt',        'Addison-Wesley', 1999, 4],
            ['Teknologi', 'Design Patterns',                    'Erich Gamma',        'Addison-Wesley', 1994, 3],
            ['Teknologi', 'Refactoring',                        'Martin Fowler',      'Addison-Wesley', 2018, 2],
            ['Sains',     'Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 'Gramedia',      2017, 6],
            ['Sains',     'Kosmos',                             'Carl Sagan',         'Random House',   1980, 3],
            ['Sastra',    'Laskar Pelangi',                     'Andrea Hirata',      'Bentang',        2005, 7],
            ['Sastra',    'Bumi Manusia',                       'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 4],
            ['Sastra',    'Cantik Itu Luka',                    'Eka Kurniawan',      'Gramedia',       2002, 2],
            ['Bisnis',    'Rich Dad Poor Dad',                  'Robert Kiyosaki',    'Warner Books',   1997, 5],
            ['Bisnis',    'Atomic Habits',                      'James Clear',        'Avery',          2018, 6],
            ['Sejarah',   'Sejarah Indonesia Modern',           'M.C. Ricklefs',      'Serambi',        2008, 3],
        ];

        $bookModel = new BookModel();
        $bookIds   = [];
        foreach ($books as $i => [$cat, $title, $author, $publisher, $year, $stock]) {
            $bookIds[] = $bookModel->insert([
                'category_id' => $catIds[$cat],
                'isbn'        => sprintf('978-602-0000-%02d', $i + 1),
                'title'       => $title,
                'author'      => $author,
                'publisher'   => $publisher,
                'year'        => $year,
                'stock'       => $stock,
                'description' => "Koleksi {$cat} — {$title} oleh {$author}.",
            ]);
        }

        // Contoh transaksi: satu aktif (budi) dan satu terlambat (siti).
        $loans = new LoanModel();
        $loans->borrow(2, $bookIds[0], 7);
        $loans->borrow(3, $bookIds[6], 7, date('Y-m-d', strtotime('-14 days')));
    }
}
