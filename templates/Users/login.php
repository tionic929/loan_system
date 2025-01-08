<?php
/**
 * @var \App\View\AppView $this
 */

use function PHPSTORM_META\type;

?>
<div class="users form">
    <?= $this->Flash->render() ?>
    <h3>Login</h3>
    <?= $this->Form->create() ?>
    <fieldset>
        <legend><?= __('Please enter your username and password') ?></legend>
        <?= $this->Form->control('username', [
            'required' => true,
            'label' => 'username',
            'placeholder' => 'Enter your username'
        ]) ?>
        <?= $this->Form->control('password', [
            'required' => true,
            'label' => 'password',
            'type' => 'password',
            'placeholder' => 'Enter your password'
        ]) ?>
    </fieldset>
    <?= $this->Form->button(__('Login')); ?>
    <?= $this->Form->end() ?>
</div>