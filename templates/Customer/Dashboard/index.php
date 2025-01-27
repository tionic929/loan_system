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
    <h4>Approved: <?= h($approvedLoans) ?></h4>
    <h4>Pending: <?= h($pendingLoans) ?></h4>
    <h4>Rejected: <?= h($rejectedLoans) ?></h4>
<?php endif; ?>