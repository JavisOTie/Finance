<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\InvestmentsSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="investments-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'investment_id') ?>

    <?= $form->field($model, 'branch_id') ?>

    <?= $form->field($model, 'investment_type') ?>

    <?= $form->field($model, 'amount') ?>

    <?= $form->field($model, 'start_date') ?>

    <?php // echo $form->field($model, 'maturity_date') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
