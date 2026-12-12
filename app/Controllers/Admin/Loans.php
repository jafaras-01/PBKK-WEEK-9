<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\LoanModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Loans extends BaseController
{
    public function index(): string
    {
        $model  = new LoanModel();
        $status = (string) $this->request->getGet('status');

        $query = $model->withDetails();
        if (in_array($status, [LoanModel::STATUS_BORROWED, LoanModel::STATUS_RETURNED], true)) {
            $query->where('loans.status', $status);
        }

        return view('admin/loans/index', [
            'title'  => 'Peminjaman',
            'loans'  => $query->paginate(10),
            'pager'  => $model->pager,
            'status' => $status,
        ]);
    }

    public function create(): string
    {
        return view('admin/loans/create', [
            'title'   => 'Peminjaman Baru',
            'members' => (new UserModel())->where('role', 'member')->orderBy('full_name')->findAll(),
            'books'   => (new BookModel())->where('stock >', 0)->orderBy('title')->findAll(),
        ]);
    }

    public function store(): RedirectResponse
    {
        $rules = [
            'user_id' => ['label' => 'Anggota',     'rules' => 'required|is_natural_no_zero|is_not_unique[users.id]'],
            'book_id' => ['label' => 'Buku',        'rules' => 'required|is_natural_no_zero|is_not_unique[books.id]'],
            'days'    => ['label' => 'Lama pinjam', 'rules' => 'required|is_natural_no_zero|less_than_equal_to[30]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $result = (new LoanModel())->borrow(
            (int) $this->request->getPost('user_id'),
            (int) $this->request->getPost('book_id'),
            (int) $this->request->getPost('days'),
        );

        return redirect()->to($result['ok'] ? '/admin/peminjaman' : '/admin/peminjaman/baru')
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function giveBack(int $id): RedirectResponse
    {
        $result = (new LoanModel())->giveBack($id);

        return redirect()->to('/admin/peminjaman')->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
