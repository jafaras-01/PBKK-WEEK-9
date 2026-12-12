<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\LoanModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $loans = new LoanModel();
        $today = date('Y-m-d');

        return view('admin/dashboard', [
            'title'   => 'Dashboard',
            'metrics' => [
                'books'   => (new BookModel())->countAllResults(),
                'members' => (new UserModel())->where('role', 'member')->countAllResults(),
                'active'  => $loans->where('status', LoanModel::STATUS_BORROWED)->countAllResults(),
                'overdue' => $loans->where('status', LoanModel::STATUS_BORROWED)->where('due_date <', $today)->countAllResults(),
            ],
            'latest'  => $loans->withDetails()->findAll(5),
        ]);
    }
}
