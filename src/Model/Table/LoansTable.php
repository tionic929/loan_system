<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class LoansTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('loans');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');

        $this->belongsTo('Customers', [
            'foreignKey' => 'borrower_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->decimal('amount')
            ->greaterThanOrEqual('amount', 0, 'The loan amount must be a positive number.')
            ->lessThanOrEqual('amount', 50000, 'The maximum loan amount is PHP 50,000.')
            ->requirePresence('amount', 'create')
            ->notEmptyString('amount', 'Please enter the loan amount.');
            
        $validator
            ->integer('loan_term')
            ->requirePresence('loan_term', 'create')
            ->greaterThan('loan_term', 0, 'Loan term must be a positive number.');

        return $validator;
    }
}
?>