<?php 
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Loan[] $loans
 */
?>
<h1><?= h($title) ?></h1>
<h2>Loans</h2>
<?php if (empty($loans)): ?>
    <p>No loans found for the logged-in customer.</p>
<?php else: ?>
    <h4><?= h($loanCount) ?> loans found for the logged-in customer.</h4>
    <div class="row justify-content-center text-center">
        <div class="col-md-2 col-sm-6 mb-4">
            <?= $this->Html->link(
                '<div class="content"><h4>Approved: ' . h($approvedLoans) . '</h4></div>',
                ['controller' => 'Loans', 'action' => 'approved_loans'],
                ['escape' => false]
            ) ?>
        </div>
        <div class="col-md-2 col-sm-6 mb-4">
        <?= $this->Html->link(
                '<div class="content"><h4>Pending: ' . h($pendingLoans) . '</h4></div>',
                ['controller' => 'Loans', 'action' => 'pending_loans'],
                ['escape' => false]
            ) ?>
        </div>
        <div class="col-md-2 col-sm-6 mb-4">
        <?= $this->Html->link(
                '<div class="content"><h4>Rejected: ' . h($rejectedLoans) . '</h4></div>',
                ['controller' => 'Loans', 'action' => 'rejected_loans'],
                ['escape' => false]
            ) ?>
        </div>
    </div>
<?php endif; ?>

<style>
    .content h4:hover{
        color: brown;
        text-decoration: none;
    }
    .content{
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 5vh;
    }
</style>