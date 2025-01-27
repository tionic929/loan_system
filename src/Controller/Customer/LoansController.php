<?php

namespace App\Controller\Customer;

use App\Controller\AppController;

class LoansController extends AppController
{
    public function index()
    {   
        $title = 'Loans';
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
        $this->set(compact('loans', 'title', 'customer'));	
    }

    public function addLoan()
    {
        $title = 'Apply for a Loan';
        $loansTable = $this->fetchTable('Loans');
        $customersTable = $this->fetchTable('Customers');
        $transactionsTable = $this->fetchTable('Transactions');
        $userId = $this->Authentication->getIdentity()->get('id');
        
        $customer = $customersTable->find()
            ->where(['user_id' => $userId])
            ->first();
        
        $loan = $loansTable->newEmptyEntity();
        $transaction = $transactionsTable->newEmptyEntity();
        $loanType = [
            'salary' => 'Salary Loan',
            'business' => 'Business Loan',
            'personal' => 'Personal Loan'
        ];
        
        if ($this->request->is('post')) {
            $loan = $loansTable->patchEntity($loan, $this->request->getData());
            $customer = $customersTable->find()
                ->select(['id'])
                ->where(['user_id' => $userId])
                ->first();
            $transaction = $transactionsTable->patchEntity($transaction, $this->request->getData());
            $borrowerId = $customer->id;
            $loan->borrower_id = $borrowerId;
            $loan->status = 'pending';
            
            if ($loansTable->save($loan)) {
                $transaction->loan_id = $loan->id;
                $transaction_type = 'loan';
                $account_holder_name = 'John Doe';
                $reference_id = 'LOAN-' . $loan->id;
                $proof_of_payment = 'default.png';
                $amount = $loan->amount;
                $status = 'pending';
                $created_at = date('Y-m-d H:i:s');
                if ($transactionsTable->save($transaction)) {
                    $this->Flash->success('Loan application submitted successfully.');
                    return $this->redirect(['action' => 'index']);
                } else {
                    $this->Flash->error('Transaction could not be saved. Please, try again.');
                }
            } else {
                $this->Flash->error('Loan application could not be submitted. Please, try again.');
            }
        }
        
        $this->set(compact('loan', 'title', 'loanType'));
    }

}