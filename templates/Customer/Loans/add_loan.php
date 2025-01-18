<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 */
?>
<div class="row">
    <div class="column-responsive column">
        <div class="users form content">
            <?= $this->Form->create($loan) ?>
            <fieldset>
                <legend><?= __('Add User') ?></legend>
                <?php
                    echo $this->Form->control('loan_type', [
                        'type' => 'select',
                        'options' => $loanType,
                        'empty' => 'Select Loan Type'
                    ]);
                    echo $this->Form->control('amount', [
                        'type' => 'number',
                        'label' => 'Amount',
                        'min' => 1,
                        'max' => 100000,
                        'required' => true,
                        'placeholder' => 'Enter amount',
                        'class' => 'form-control'
                    ]);
                    echo $this->Form->control('loan_term', [
                        'type' => 'select',
                        'options' => [
                            10 => '10 Months',
                            12 => '12 Months',
                            24 => '24 Months'
                        ],
                        'required' => true,
                        'label' => 'Select loan term'
                    ]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>