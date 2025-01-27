<?php
declare(strict_types=1);

namespace App\Controller\Customer;
use App\Controller\AppController;

class DashboardController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->fetchTable('Customers');
    }

    public function index()
    {
        $title = 'Dashboard';
        $userId = $this->Authentication->getIdentity()->get('id');
        $customersTable = $this->fetchTable('Customers');
        $loansTable = $this->fetchTable('Loans');

        $customer = $customersTable->find()
        ->where(['user_id' => $userId])
        ->first();

        $loans = $loansTable->find()
        ->where(['borrower_id' => $customer->id])
        ->contain(['Customers'])
        ->all();

        $loanCount = $loans->count();

        $pendingLoans = $loansTable->find()
        ->where(['borrower_id' => $customer->id, 'status' => 'pending'])
        ->count();

        $approvedLoans = $loansTable->find()
        ->where(['borrower_id' => $customer->id, 'status' => 'approved'])
        ->count();

        $rejectedLoans = $loansTable->find()
        ->where(['borrower_id' => $customer->id, 'status' => 'rejected'])
        ->count();

        $this->set(compact('title','loans', 'customer', 'loanCount', 'pendingLoans', 'approvedLoans', 'rejectedLoans'));		
    }
}