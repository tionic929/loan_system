<?php
declare(strict_types=1);

namespace App\Controller\Approver;

use App\Controller\AppController;

class DashboardController extends AppController{
    public function initialize(): void
    {
        parent::initialize();
        $this->fetchTable('Loans');
    }

    public function index()
    {
        $title = 'Dashboard';
        $loansTable = $this->fetchTable('Loans');

        $loans = $loansTable->find()
        ->contain(['Customers'])
        ->all();

        $loanCount = $loans->count();

        $pendingLoans = $loansTable->find()
        ->where(['status' => 'pending'])
        ->count();

        $approvedLoans = $loansTable->find()
        ->where(['status' => 'approved'])
        ->count();

        $rejectedLoans = $loansTable->find()
        ->where(['status' => 'rejected'])
        ->count();

        $this->set(compact('title','loans', 'loanCount', 'pendingLoans', 'approvedLoans', 'rejectedLoans'));		
    }
}