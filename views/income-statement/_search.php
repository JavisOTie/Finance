<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\IncomeStatementSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="income-statement-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'statement_id') ?>

    <?= $form->field($model, 'branch_id') ?>

    <?= $form->field($model, 'period_start') ?>

    <?= $form->field($model, 'period_end') ?>

    <?= $form->field($model, 'total_revenue') ?>

    <?php // echo $form->field($model, 'revenue_services') ?>

    <?php // echo $form->field($model, 'revenue_products') ?>

    <?php // echo $form->field($model, 'other_income') ?>

    <?php // echo $form->field($model, 'total_expense') ?>

    <?php // echo $form->field($model, 'expense_salaries') ?>

    <?php // echo $form->field($model, 'expense_rent') ?>

    <?php // echo $form->field($model, 'expense_utilities') ?>

    <?php // echo $form->field($model, 'expense_marketing') ?>

    <?php // echo $form->field($model, 'expense_misc') ?>

    <?php // echo $form->field($model, 'gross_profit') ?>

    <?php // echo $form->field($model, 'profit_margin') ?>

    <?php // echo $form->field($model, 'net_income') ?>

    <?php // echo $form->field($model, 'prepared_by') ?>

    <?php // echo $form->field($model, 'approved_by') ?>

    <?php // echo $form->field($model, 'approved_at') ?>

    <?php // echo $form->field($model, 'generated_at') ?>

    <?php // echo $form->field($model, 'notes') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
