<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\ExpenseApprovalsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="expense-approvals-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'approval_id') ?>

    <?= $form->field($model, 'expense_id') ?>

    <?= $form->field($model, 'approval_status_id') ?>

    <?= $form->field($model, 'approved_by') ?>

    <?= $form->field($model, 'comments') ?>

    <?php // echo $form->field($model, 'decision_date') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
