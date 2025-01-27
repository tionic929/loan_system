<?php
declare(strict_types=1);
namespace App\Controller\Customer;

use App\Controller\AppController;

class TransactionsController extends AppController{
    public function index(){
        $title = 'Payments';
        $userId = $this->Authentication->getIdentity()->get('id');
        $customersTable = $this->fetchTable('Customers');
        $transactionsTable = $this->fetchTable('Transactions');

        $customer = $customersTable->find()
        ->where(['user_id' => $userId])
        ->first();

        $transactions = $transactionsTable->find()
        ->where(['borrower_id' => $customer->id])
        ->contain(['Loans'])
        ->all();
        $this->set(compact('transactions', 'title', 'customer'));	
    }
}