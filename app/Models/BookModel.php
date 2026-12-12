<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class BookModel extends Model
{
    protected $table         = 'books';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'category_id', 'isbn', 'title', 'author', 'publisher',
        'year', 'stock', 'cover', 'description',
    ];
    protected $useTimestamps = true;

    /**
     * Aturan validasi tunggal untuk create & update (dengan label berbahasa Indonesia).
     * ISBN unik; saat update, record sendiri dikecualikan.
     *
     * @return array<string, array{label: string, rules: string}>
     */
    public function rulesFor(?int $ignoreId = null): array
    {
        $unique = $ignoreId === null ? 'is_unique[books.isbn]' : "is_unique[books.isbn,id,{$ignoreId}]";

        return [
            'isbn'        => ['label' => 'ISBN',       'rules' => "required|max_length[20]|regex_match[/^[0-9\-Xx]+$/]|{$unique}"],
            'title'       => ['label' => 'Judul',      'rules' => 'required|min_length[2]|max_length[200]'],
            'author'      => ['label' => 'Penulis',    'rules' => 'required|max_length[120]'],
            'publisher'   => ['label' => 'Penerbit',   'rules' => 'permit_empty|max_length[120]'],
            'year'        => ['label' => 'Tahun',      'rules' => 'permit_empty|is_natural_no_zero|less_than_equal_to[2100]|greater_than_equal_to[1000]'],
            'stock'       => ['label' => 'Stok',       'rules' => 'required|is_natural|less_than_equal_to[10000]'],
            'category_id' => ['label' => 'Kategori',   'rules' => 'permit_empty|is_natural_no_zero|is_not_unique[categories.id]'],
            'description' => ['label' => 'Deskripsi',  'rules' => 'permit_empty|max_length[2000]'],
            // JANGAN gunakan permit_empty pada aturan file: CI4 akan melewati seluruh validasi file.
            // Controller hanya menyertakan aturan ini bila ada file yang benar-benar diunggah.
            'cover'       => ['label' => 'Cover',      'rules' => 'uploaded[cover]|is_image[cover]|mime_in[cover,image/jpg,image/jpeg,image/png,image/webp]|max_size[cover,2048]'],
        ];
    }

    /**
     * Query katalog: join kategori + pencarian + filter. Mengembalikan model
     * agar dapat dilanjutkan dengan ->paginate().
     */
    public function catalog(?string $keyword = null, ?int $categoryId = null): static
    {
        $this->select('books.*, categories.name AS category_name')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->orderBy('books.title', 'ASC');

        if ($keyword !== null && $keyword !== '') {
            $this->groupStart()
                ->like('books.title', $keyword)
                ->orLike('books.author', $keyword)
                ->orLike('books.isbn', $keyword)
                ->groupEnd();
        }

        if ($categoryId !== null && $categoryId > 0) {
            $this->where('books.category_id', $categoryId);
        }

        return $this;
    }

    public function findDetail(int $id): ?array
    {
        return $this->select('books.*, categories.name AS category_name')
            ->join('categories', 'categories.id = books.category_id', 'left')
            ->where('books.id', $id)
            ->first();
    }
}
