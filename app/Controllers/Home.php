<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    public function index(): string
    {
        $keyword    = trim((string) $this->request->getGet('q'));
        $categoryId = (int) $this->request->getGet('kategori');
        $books      = new BookModel();

        return view('catalog/index', [
            'title'      => 'Katalog Buku',
            'books'      => $books->catalog($keyword, $categoryId)->paginate(8),
            'pager'      => $books->pager,
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'keyword'    => $keyword,
            'categoryId' => $categoryId,
        ]);
    }

    public function show(int $id): string
    {
        $book = (new BookModel())->findDetail($id)
            ?? throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');

        return view('catalog/show', ['title' => $book['title'], 'book' => $book]);
    }
}
