<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\IncomeStatementsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="income-statements-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'statement_id') ?>

    <?= $form->field($model, 'branch_id') ?>

    <?= $form->field($model, 'period_start') ?>

    <?= $form->field($model, 'period_end') ?>

    <?= $form->field($model, 'total_revenue') ?>

    <?php // echo $form->field($model, 'total_expense') ?>

    <?php // echo $form->field($model, 'net_income') ?>

    <?php // echo $form->field($model, 'generated_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
