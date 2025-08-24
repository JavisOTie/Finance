<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\IncomeStatements $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="income-statements-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'branch_id')->textInput() ?>

    <?= $form->field($model, 'period_start')->textInput() ?>

    <?= $form->field($model, 'period_end')->textInput() ?>

    <?= $form->field($model, 'total_revenue')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'total_expense')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'net_income')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'generated_at')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
