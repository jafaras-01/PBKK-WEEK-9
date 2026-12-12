<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\LoanModel;
use CodeIgniter\HTTP\RedirectResponse;

class Member extends BaseController
{
    public function loans(): string
    {
        $model = new LoanModel();

        return view('member/loans', [
            'title' => 'Pinjaman Saya',
            'loans' => $model->withDetails()->where('loans.user_id', (int) session()->get('userId'))->findAll(),
        ]);
    }

    public function borrow(int $bookId): RedirectResponse
    {
        $result = (new LoanModel())->borrow((int) session()->get('userId'), $bookId);

        return redirect()->back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function giveBack(int $loanId): RedirectResponse
    {
        $result = (new LoanModel())->giveBack($loanId, (int) session()->get('userId'));

        return redirect()->to('/saya')->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
