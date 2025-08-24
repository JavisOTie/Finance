<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\BalanceSheetsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="balance-sheets-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'sheet_id') ?>

    <?= $form->field($model, 'branch_id') ?>

    <?= $form->field($model, 'report_date') ?>

    <?= $form->field($model, 'total_assets') ?>

    <?= $form->field($model, 'total_liabilities') ?>

    <?php // echo $form->field($model, 'total_equity') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
