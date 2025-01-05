<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CustomersFixture
 */
class CustomersFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'user_id' => 1,
                'account_number' => 'Lorem ipsum dolor sit amet',
                'account_age' => 1,
                'created_at' => '2025-01-04 16:37:06',
            ],
        ];
        parent::init();
    }
}
