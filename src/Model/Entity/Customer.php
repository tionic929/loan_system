<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Customer Entity
 *
 * @property int $id
 * @property int $user_id
 * @property int $name
 * @property int $email
 * @property int $password
 * @property string $account_number
 * @property \Cake\I18n\FrozenTime|null $created_at
 *
 * @property \App\Model\Entity\User $user
 */
class Customer extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected $_accessible = [
        'user_id' => true,
        'account_number' => true,
        'name' => true,
        'email' => true,
        'password' => true,
        'created_at' => true,
        'user' => true,
    ];
}
