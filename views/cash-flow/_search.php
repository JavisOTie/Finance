<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\CashFlowSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cash-flow-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'cashflow_id') ?>

    <?= $form->field($model, 'branch_id') ?>

    <?= $form->field($model, 'currency_code') ?>

    <?= $form->field($model, 'period_start') ?>

    <?= $form->field($model, 'period_end') ?>

    <?php // echo $form->field($model, 'fiscal_year') ?>

    <?php // echo $form->field($model, 'fiscal_quarter') ?>

    <?php // echo $form->field($model, 'opening_balance') ?>

    <?php // echo $form->field($model, 'cash_in') ?>

    <?php // echo $form->field($model, 'cash_out') ?>

    <?php // echo $form->field($model, 'operating_cash_in') ?>

    <?php // echo $form->field($model, 'operating_cash_out') ?>

    <?php // echo $form->field($model, 'investing_cash_in') ?>

    <?php // echo $form->field($model, 'investing_cash_out') ?>

    <?php // echo $form->field($model, 'financing_cash_in') ?>

    <?php // echo $form->field($model, 'financing_cash_out') ?>

    <?php // echo $form->field($model, 'net_operating_cash') ?>

    <?php // echo $form->field($model, 'net_investing_cash') ?>

    <?php // echo $form->field($model, 'net_financing_cash') ?>

    <?php // echo $form->field($model, 'net_cash') ?>

    <?php // echo $form->field($model, 'closing_balance') ?>

    <?php // echo $form->field($model, 'prepared_by') ?>

    <?php // echo $form->field($model, 'approved_by') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <?php // echo $form->field($model, 'generated_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <?php // echo $form->field($model, 'approved_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
