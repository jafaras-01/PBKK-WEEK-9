<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class LoanModel extends Model
{
    public const STATUS_BORROWED = 'borrowed';
    public const STATUS_RETURNED = 'returned';

    protected $table         = 'loans';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'book_id', 'loan_date', 'due_date', 'return_date', 'status'];
    protected $useTimestamps = true;

    /** Query dasar dengan detail buku & peminjam. */
    public function withDetails(): static
    {
        return $this->select('loans.*, books.title AS book_title, books.cover AS book_cover, users.full_name AS member_name, users.username')
            ->join('books', 'books.id = loans.book_id')
            ->join('users', 'users.id = loans.user_id')
            ->orderBy('loans.id', 'DESC');
    }

    /**
     * Proses peminjaman secara atomik.
     * - UPDATE stok bersyarat (stock > 0) mencegah race condition / stok negatif.
     * - Satu anggota tidak boleh meminjam judul yang sama dua kali selama belum dikembalikan.
     *
     * @return array{ok: bool, message: string}
     */
    public function borrow(int $userId, int $bookId, int $days = 7, ?string $loanDate = null): array
    {
        $days     = max(1, min($days, 30));
        $loanDate ??= date('Y-m-d');
        $dueDate  = date('Y-m-d', strtotime("{$loanDate} +{$days} days"));

        $active = $this->where(['user_id' => $userId, 'book_id' => $bookId, 'status' => self::STATUS_BORROWED])->countAllResults();
        if ($active > 0) {
            return ['ok' => false, 'message' => 'Buku ini masih dalam masa pinjam oleh anggota tersebut.'];
        }

        $this->db->transStart();

        $this->db->table('books')
            ->where('id', $bookId)
            ->where('stock >', 0)
            ->set('stock', 'stock - 1', false)
            ->update();

        if ($this->db->affectedRows() !== 1) {
            $this->db->transComplete();

            return ['ok' => false, 'message' => 'Stok buku habis atau buku tidak ditemukan.'];
        }

        $this->insert([
            'user_id'   => $userId,
            'book_id'   => $bookId,
            'loan_date' => $loanDate,
            'due_date'  => $dueDate,
            'status'    => self::STATUS_BORROWED,
        ]);

        $this->db->transComplete();

        return $this->db->transStatus()
            ? ['ok' => true, 'message' => "Peminjaman berhasil. Jatuh tempo: {$dueDate}."]
            : ['ok' => false, 'message' => 'Terjadi kesalahan saat menyimpan peminjaman.'];
    }

    /**
     * Proses pengembalian: ubah status lalu kembalikan stok dalam satu transaksi.
     *
     * @return array{ok: bool, message: string}
     */
    public function giveBack(int $loanId, ?int $onlyUserId = null): array
    {
        $loan = $this->find($loanId);

        if ($loan === null || ($onlyUserId !== null && (int) $loan['user_id'] !== $onlyUserId)) {
            return ['ok' => false, 'message' => 'Data peminjaman tidak ditemukan.'];
        }

        if ($loan['status'] === self::STATUS_RETURNED) {
            return ['ok' => false, 'message' => 'Buku sudah dikembalikan sebelumnya.'];
        }

        $this->db->transStart();
        $this->update($loanId, ['status' => self::STATUS_RETURNED, 'return_date' => date('Y-m-d')]);
        $this->db->table('books')->where('id', $loan['book_id'])->set('stock', 'stock + 1', false)->update();
        $this->db->transComplete();

        return $this->db->transStatus()
            ? ['ok' => true, 'message' => 'Buku berhasil dikembalikan.']
            : ['ok' => false, 'message' => 'Terjadi kesalahan saat memproses pengembalian.'];
    }
}
