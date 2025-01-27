<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'LoanShark';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>
        <?= $this->fetch('title') ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css">
    <?= $this->Html->css(['https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css']) ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>
    <?php if($isLoggedIn): ?>
    <nav class="top-nav">
        <div class="top-nav-title">
            <a href="<?= $this->Url->build('/') ?>"><span>Loan</span>Shark</a>
        </div>
        <div class="top-nav-links">
            <?php
            // Determine the base path dynamically
            $basePath = $this->request->getParam('prefix') ? '/' : '/';
            ?>
            <?= $this->Html->link('', $basePath . 'users/logout' , ['class' => 'bi bi-box-arrow-right' ]) ?>
        </div>
    </nav>
    <?php else: ?>
        Not Logged In
    <?php endif; ?>
    <main class="main">
        <div class="container">
            <?= $this->Flash->render() ?>
            <?= $this->fetch('content') ?>
        </div>
    </main>
    <?php if($isLoggedIn): ?>
    <footer class="footer-navbar">
    <nav>
        <ul>
            <?php if($loggedInUser['role'] === 'customer'): ?>
                <li><?= $this->Html->link('Dashboard', ['controller' => 'Dashboard', 'action' => 'index']) ?></li>
                <li><?= $this->Html->link('Loans', ['controller' => 'Loans', 'action' => 'index']) ?></li>
                <li><?= $this->Html->link('Payment', ['controller' => 'Transactions', 'action' => 'index']) ?></li>
            <?php elseif($loggedInUser['role'] === 'loan_approver'): ?>
                <li><?= $this->Html->link('Dashboard', ['prefix' => 'Approver', 'controller' => 'Dashboard', 'action' => 'index']) ?></li>
                <li><?= $this->Html->link('Loans', ['prefix' => 'Approver', 'controller' => 'Loans', 'action' => 'index']) ?></li>
            <?php endif; ?>
        </ul>
    </nav>
    </footer>
    <?php endif; ?>

</body>
</html>

<style>
    .bi{
        padding: 0.3rem;
        font-size: 3rem;
    }
    a{
        font-size: 1.5rem;
    }
    a:hover{ 
        text-decoration: none;
    }
</style>