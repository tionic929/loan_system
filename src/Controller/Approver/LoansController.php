<?php
declare(strict_types=1);

namespace App\Controller\Approver;

use App\Controller\AppController;

class LoansController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->fetchTable('Loans');
    }

    public function index()
    {
        $title = 'Loans';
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

    public function pendingLoans(){
        $title = 'Pending Loans';
        $loansTable = $this->fetchTable('Loans');

        $loans = $loansTable->find()
        ->where(['status' => 'pending'])
        ->contain(['Customers'])
        ->all();

        $this->set(compact('title', 'loans'));
    }

    public function approve($id = null){
        $loansTable = $this->fetchTable('Loans');
        $loan = $loansTable->get($id);
        $loan->status = 'approved';

        if($loansTable->save($loan)){
            $this->Flash->success('Loan application approved successfully.');
            return $this->redirect(['action' => 'pendingLoans']);
        } else {
            $this->Flash->error('Loan application could not be approved. Please, try again.');
        }
    }

    public function reject($id = null){
        $loansTable = $this->fetchTable('Loans');
        $loan = $loansTable->get($id);
        $loan->status = 'rejected';

        if($loansTable->save($loan)){
            $this->Flash->success('Loan application rejected successfully.');
            return $this->redirect(['action' => 'pendingLoans']);
        } else {
            $this->Flash->error('Loan application could not be rejected. Please, try again.');
        }
    }
}