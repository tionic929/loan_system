<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Loan[] $loans
 */
?>
<h1>
    <?= h($title) ?>
    <?= $this->Html->link(__('Apply for a loan'), ['controller' => 'Loans', 'action' => 'add_loan'], ['class' => 'button float-right']) ?>
</h1>

<div class="container">
    <?php if (!empty($loans)): ?>
        <div class="row">
            <div class="column">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Amount</th>
                            <th>Loan Type</th>
                            <th>Customer Name</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($loans as $loan): ?>
                            <tr>
                                <td><?= h($loan->amount) ?></td>
                                <td><?= h($loan->loan_type) ?></td>
                                <td><?= h($loan->customer->name) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="column">
                <div class="content no-loan">
                    <h4>No loans found for the logged-in customer.</h4>
                    <?= $this->Html->link(__('Apply for a loan'), ['controller' => 'Loans', 'action' => 'add_loan'], ['class' => 'button']) ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>