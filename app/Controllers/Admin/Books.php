<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\CategoryModel;
use App\Models\LoanModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Books extends BaseController
{
    private const COVER_DIR = 'uploads/covers';

    /** Allow-list MIME → ekstensi. Ekstensi TIDAK pernah diambil dari nama file klien. */
    private const COVER_TYPES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    private BookModel $books;

    public function __construct()
    {
        $this->books = new BookModel();
    }

    public function index(): string
    {
        $keyword = trim((string) $this->request->getGet('q'));

        return view('admin/books/index', [
            'title'   => 'Data Buku',
            'books'   => $this->books->catalog($keyword)->paginate(10),
            'pager'   => $this->books->pager,
            'keyword' => $keyword,
        ]);
    }

    public function create(): string
    {
        return view('admin/books/form', $this->formData('Tambah Buku', null));
    }

    public function store(): RedirectResponse
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data          = $this->payload();
        $data['cover'] = $this->storeCover();

        $this->books->insert($data);

        return redirect()->to('/admin/buku')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        return view('admin/books/form', $this->formData('Edit Buku', $this->findOr404($id)));
    }

    public function update(int $id): RedirectResponse
    {
        $book = $this->findOr404($id);

        if (! $this->validate($this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data          = $this->payload();
        $data['cover'] = $this->storeCover($book['cover']);

        $this->books->update($id, $data);

        return redirect()->to('/admin/buku')->with('success', 'Data buku berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $book = $this->findOr404($id);

        // Riwayat peminjaman harus tetap utuh: tolak hapus jika buku pernah dipinjam.
        if ((new LoanModel())->where('book_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/buku')->with('error', 'Buku tidak dapat dihapus karena memiliki riwayat peminjaman.');
        }

        $this->books->delete($id);
        $this->removeCover($book['cover']);

        return redirect()->to('/admin/buku')->with('success', 'Buku berhasil dihapus.');
    }

    /* ------------------------------------------------------------------ */

    /**
     * Aturan validasi; aturan cover hanya aktif jika ada file yang diunggah.
     *
     * @return array<string, array{label: string, rules: string}>
     */
    private function rules(?int $ignoreId = null): array
    {
        $rules = $this->books->rulesFor($ignoreId);

        if (! $this->hasUploadedCover()) {
            unset($rules['cover']);
        }

        return $rules;
    }

    private function hasUploadedCover(): bool
    {
        $file = $this->request->getFile('cover');

        return $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
    }

    /** @return array<string, mixed> */
    private function payload(): array
    {
        $post = $this->request->getPost(['isbn', 'title', 'author', 'publisher', 'year', 'stock', 'category_id', 'description']);

        return [
            'isbn'        => trim((string) $post['isbn']),
            'title'       => trim((string) $post['title']),
            'author'      => trim((string) $post['author']),
            'publisher'   => ($p = trim((string) $post['publisher'])) !== '' ? $p : null,
            'year'        => $post['year'] !== '' ? (int) $post['year'] : null,
            'stock'       => (int) $post['stock'],
            'category_id' => $post['category_id'] !== '' ? (int) $post['category_id'] : null,
            'description' => ($d = trim((string) $post['description'])) !== '' ? $d : null,
        ];
    }

    /** @return array<string, mixed> */
    private function formData(string $title, ?array $book): array
    {
        return [
            'title'      => $title,
            'book'       => $book,
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
        ];
    }

    /** @return array<string, mixed> */
    private function findOr404(int $id): array
    {
        return $this->books->find($id) ?? throw PageNotFoundException::forPageNotFound('Buku tidak ditemukan.');
    }

    /**
     * Simpan cover baru dan hapus cover lama.
     * Jika tidak ada file diunggah, nama cover lama dipertahankan.
     * Pertahanan berlapis: validasi CI4 + cek ulang MIME sebenarnya (berdasarkan isi file)
     * + nama acak dengan ekstensi dari allow-list.
     */
    private function storeCover(?string $old = null): ?string
    {
        if (! $this->hasUploadedCover()) {
            return $old;
        }

        $file = $this->request->getFile('cover');
        $ext  = self::COVER_TYPES[$file->getMimeType()] ?? null;

        if ($ext === null || ! $file->isValid() || $file->hasMoved()) {
            return $old;
        }

        $name = bin2hex(random_bytes(12)) . '.' . $ext;
        $file->move(FCPATH . self::COVER_DIR, $name);
        $this->removeCover($old);

        return $name;
    }

    private function removeCover(?string $name): void
    {
        if ($name === null || $name === '') {
            return;
        }

        $path = FCPATH . self::COVER_DIR . DIRECTORY_SEPARATOR . basename($name); // basename: cegah path traversal

        if (is_file($path)) {
            unlink($path);
        }
    }
}
