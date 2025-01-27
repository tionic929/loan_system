<!-- filepath: /c:/xampp/htdocs/lma/templates/Approver/Loans/pending_loans.php -->
<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Loan[] $loans
 */
?>
<h1><?= h($title) ?></h1>

<div class="container">
    <?php if (!empty($loans)): ?>
        <div class="row">
            <?php foreach ($loans as $loan): ?>
                <div class="col-md-4 col-sm-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h1 class="card-title">Loan #<?= h($loan->id) ?></h1>
                            <p class="card-text">Amount: <?= h($loan->amount) ?></p>
                            <p class="card-text">Type: <?= h($loan->loan_type) ?> loan</p>
                            <div class="d-flex justify-content-between align-items-center" id="loan-status">
                                <p class="card-text">status: <span class="status"><?= h($loan->status) ?></span></p>
                                <div class="float-right">
                                    <?= $this->Html->link(__(''), ['action' => 'approve', $loan->id], ['class' => 'bi bi-check-circle-fill',  'confirm' => __('Approving Loan #{0}?', $loan->id)]) ?>
                                    <?= $this->Form->postLink(__(''), ['action' => 'reject', $loan->id], ['class' => 'bi bi-x-circle-fill', 'confirm' => __('Are you sure you want to delete # {0}?', $loan->id)]) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col">
                <div class="content no-loan">
                    <h4>No current pending loans.</h4>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .card-body .card-text{
        font-size: 1.5rem;
    }
    #loan-status .card-text{
        font-size: 1.5rem;
    }
    .status{
        color: rgba(185, 83, 0, 0.8);
        font-weight: bold;
    }
    h1{
        padding-bottom: 1rem;
        color: white;
    }
    .card-body .card-title{
        background-color: rgb(1, 167, 23);
        padding: 1rem;
        border-radius: 5px 0 0 0;
        font-size: 2rem;
        font-weight: bold;
    }
    .bi{
        padding: 0.3rem;
        font-size: 3rem;
    }
    .bi-check-circle-fill:hover{
        color: green;
    }
    .bi-x-circle-fill:hover{
        color: darkred;
    }
    .card {
        border: 1px solid #ddd;
        border-radius: 8px;
        transition: box-shadow 0.3s ease-in-out;
    }

    .card:hover {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .card-title {
        font-size: 1.25rem;
        font-weight: bold;
    }

    .card-text {
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }

    .btn {
        margin-right: 0.5rem;
    }

    .no-loan {
        text-align: center;
        padding: 2rem;
        background-color: #f8f9fa;
        border-radius: 8px;
    }
</style>