<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Loan extends Entity
{
    protected $_accessible = [
        'borrower_id' => true,
        'loan_type' => true,
        'amount' => true,
        'loan_term' => true,
        'status' => true,
        'created_at' => true,
        'updated_at' => true,
        'Customers' => true,
    ];
}
